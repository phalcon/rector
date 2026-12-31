## Contributing

Phalcon Rector is an open source project and a volunteer effort.
Contributions made by the community are welcome.

*We only accept bug reports, new feature requests and pull requests in GitHub*.

Phalcon Rector doesn't have human resources fully dedicated to the maintenance of this software.
If you want something to be improved or you want a new feature please submit a Pull Request.

Thanks! <br />
Phalcon Team

## Start the environment

The tools run in Docker containers with PHP 8.1, 8.4, and 8.5.

```bash
docker compose up -d --build
docker exec rector-8.1 composer install
```

## Check a change

Run the tests on the lowest and the highest version of PHP, and the tools on the lowest version:

```bash
docker exec rector-8.1 composer test-coverage
docker exec rector-8.5 composer test
docker exec rector-8.5 composer test-app
docker exec rector-8.1 composer analyze
docker exec rector-8.1 composer cs
docker exec rector-8.1 composer cs-fixer
docker exec rector-8.1 composer mago-guard
docker exec rector-8.1 composer mago-analyze
```

The CI accepts only 100% code coverage, and no skipped tests, warnings, notices, or deprecations.

## How the rules are organized

- A **step** is one change of the API. The step `config/steps/v5-to-v7` has one file for each namespace. v5 and v6 have the same API, and v7 and v8 have the same API. Thus this step is correct for all upgrades between them.
- A **set** is one upgrade that a user can select, for example `config/sets/v6-to-v8.php`. It loads one or more steps.

## Add the rules of a namespace

If a rule can change correct code into incorrect code, do not add it. Write the change in the upgrade notes of v7 and v8, with the word "manual".

1. Create `config/steps/v5-to-v7/<namespace>.php`. Use the rules of Rector if possible, and write a comment with the link of the issue. A new rule of our own goes in `src/Rector`.
2. Add the file to `config/steps/v5-to-v7.php`. If you forget it, `PhalconSetListTest` fails.
3. Write the fixtures in `tests/unit/Steps/V5ToV7/Fixture/<Namespace>`. A fixture has the code before, a line with `-----`, and the code after. A fixture with the name `skip_*.php.inc` has only the code that must not change. Each rule needs both types.
4. Copy `tests/unit/Steps/V5ToV7/TimeTest.php` for the new namespace, and change the two paths.
5. Add one fixture for the namespace to `tests/unit/Set/Fixture`. The tests of all sets use it.
6. Add a page to the test application, as in the next section.
7. Add the rules to `CHANGELOG.md`. If the user must do more after the rule, write it in `README.md`.

## Add a page to the test application

A fixture shows the text that Rector writes. The application in `tests/app/v5` shows that this text runs on the new version. The folder name is the source version. This application always keeps the old style of v5 and v6.

1. Create the controller in `tests/app/v5/src/Controllers` and the view in `tests/app/v5/views`. Use all old forms of the namespace that have a rule.
2. Add the link to `tests/app/v5/views/index.volt`.
3. Add the address and the expected text to `V5AppTest::pages()`.
4. Run `composer test-app`. It installs the newest v8 and opens each page three times:

| Code         | Phalcon | The page must              |
|--------------|---------|----------------------------|
| Old          | v6      | show the expected text     |
| Old          | v8      | stop with an error         |
| After Rector | v8      | have the same output as v6 |

To see the upgraded application in a browser, run this command after `composer test-app`, and open <http://localhost:8080>:

```bash
docker compose run --rm -p 8080:8080 -e PHALCON_AUTOLOAD=/srv/resources/targets/v8/vendor/autoload.php rector-8.5 php -S 0.0.0.0:8080 tests/_output/app/upgraded-on-v8/public/index.php
```

## Add an upgrade

These steps use v7 to v9 as the example.

1. Create the step `config/steps/v7-to-v9.php` and its folder `config/steps/v7-to-v9`.
2. Create `config/sets/v7-to-v9.php`, which loads the step. A set for v5 to v9 loads both steps.
3. Add the constant to `Phalcon\Rector\Set\PhalconSetList` and to `PhalconSetListTest`.
4. Add a class such as `tests/unit/Set/V6ToV8Test.php` for the new set.
5. Create `resources/targets/v9/composer.json`.
6. Create the application `tests/app/v7`. Start with the result of Rector in `tests/_output/app/upgraded-on-v8`.
7. Copy `tests/functional/V5AppTest.php` for the new application.
8. Add the upgrade to the table in `README.md`.

## Run infection

[Infection](https://infection.github.io) changes only code in functions. Thus it cannot test the files in `config`, and the fixtures do this. Run it when you add or change a rule in `src/Rector`. The result must be 100% MSI.

Infection is not in `composer.json`, because it needs PHP 8.3. Install it for one run, and remove it after the run:

```bash
git add composer.json composer.lock
docker exec rector-8.4 composer require --dev infection/infection:^0.35 --ignore-platform-req=php
docker exec rector-8.4 composer infection
git restore composer.json composer.lock
docker exec rector-8.1 composer install
```
