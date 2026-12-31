# Phalcon Rector

[Rector](https://getrector.com) rules that upgrade a project to a new version of the Phalcon Framework.

Each upgrade is a constant of `Phalcon\Rector\Set\PhalconSetList`:

| From | To v7      | To v8      |
|------|------------|------------|
| v5   | `V5_TO_V7` | `V5_TO_V8` |
| v6   | `V6_TO_V7` | `V6_TO_V8` |

The [changelog](CHANGELOG.md) lists the rules. Rector does not do the full upgrade. See [What you must change yourself](#what-you-must-change-yourself).

## Upgrade a project

Run Rector while the old version of Phalcon is still installed. Rector reads the old classes to find the code that it must change.

### 1. Install the package

The package needs PHP 8.1 or later.

```bash
composer require --dev phalcon/rector
```

### 2. Make sure that Rector knows Phalcon

If Rector does not know the classes of Phalcon, it ignores some rules and **gives no message**.

- **v6:** Composer has the classes. Continue with step 3.
- **v5 with the extension:** run `php --ri phalcon`. If PHP shows the extension, continue with step 3. If not, load the extension in an `.ini` file of PHP. The option `php -d extension=phalcon.so` is not sufficient, because Rector starts more PHP processes and they do not get the option.
- **v5 without the extension:** install the stubs with `composer require --dev phalcon/ide-stubs:^5.0`. In step 3, also add this line to the configuration:

  ```php
  ->withAutoloadPaths([__DIR__ . '/vendor/phalcon/ide-stubs/src'])
  ```

### 3. Write the configuration

Create `rector.php` in the root folder of your project. Change the paths and the upgrade to yours.

```php
<?php

declare(strict_types=1);

use Phalcon\Rector\Set\PhalconSetList;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withPaths([__DIR__ . '/app', __DIR__ . '/tests'])
    ->withImportNames()
    ->withSets([PhalconSetList::V6_TO_V8]);
```

With `withImportNames()`, Rector writes `use` lines and short class names, and removes the old `use` lines. Docblocks can still get the full name. Rector does this for all full class names in your paths, also in files that no Phalcon rule changes.

If you want only the changes for Phalcon, remove `withImportNames()`. Rector then writes full class names and keeps the old `use` lines. These lines cause no error.

### 4. Look at the changes

Commit your project first, so that you can go back. Then show the changes without writing them:

```bash
vendor/bin/rector process --dry-run
```

### 5. Change the code

```bash
vendor/bin/rector process
```

Rector does not sort the new `use` lines. If you have a code style tool, run it now.

### 6. Install the new version

Install v7 or v8. Between step 5 and this step the project does not run, because the changed code uses classes of the new version. v7 and v8 need PHP 8.3 or later.

### 7. Finish the upgrade

1. Read the upgrade notes of [v7](https://github.com/phalcon/cphalcon/blob/7.0.x/CHANGELOG-7.0.md) or [v8](https://github.com/phalcon/phalcon/blob/v8.0.x/CHANGELOG-8.0.md).
2. Make the changes of the next section.
3. Run PHPStan, if you use it. It finds a part of the code that Rector could not change.
4. Run your tests.
5. Remove `phalcon/rector` and `rector.php`.

## What you must change yourself

Rector does not change:

- **Class names in strings**, for example `$container->get('Phalcon\Time\Clock\ClockInterface')`. Search your project for the old names.
- **Volt templates**, `composer.json` and the settings of PHP.
- **Method calls on objects without a known type**, for example `$this->tag` in a controller, or `$this->translate`.
- **Behavior** that is different in the new version.

### Children of `HelperFactory` and `TagFactory`

If your class extends `Phalcon\Html\TagFactory` or `Phalcon\Support\HelperFactory` and replaces `newInstance()`, Rector changes the name of the method to `getInstance()` and adds the return type `object`. It does not change a call to the parent. Change `parent::newInstance($name)` to `parent::getInstance($name)`.

### Children of `LoggerFactory`

If your class extends `Phalcon\Logger\LoggerFactory` and replaces `newInstance()`, Rector adds the new parameter `$clock`. It does not use the parameter. Give it to the parent, or your logger ignores the clock:

```php
return parent::newInstance($name, $adapters, $timezone, $clock);
```

Two forms of `newInstance()` need your attention:

- **Your method has its own fourth parameter.** Rector does not change it, and the new version stops with an error. Move your parameter after `$clock`.
- **Your method has a variadic parameter**, for example `...$options`. The method is already correct, but Rector writes incorrect PHP for it. Exclude the file in `rector.php`:

  ```php
  ->withSkip([
      \Rector\Arguments\Rector\ClassMethod\ArgumentAdderRector::class => [
          __DIR__ . '/app/Logger/AppLoggerFactory.php',
      ],
  ])
  ```

### Children of `AbstractLogger` and `Logger`

The protected property `$timezone` is removed. If your class reads `$this->timezone`, keep the time zone in your own property.

### Children of `Assets\Manager`, `Forms\Form` and the form elements

In the new version, these classes use the contract `Phalcon\Contracts\Html\TagLocator`. Rector writes `Phalcon\Html\TagLocator` in your class:

- If your class replaces `setTagFactory()` or declares the property `$tagFactory`, change the type to the contract. If not, the new version stops with an error.
- The contract has only `getInstance()` and `has()`. Change a call such as `$this->tagFactory->label($name)` to `$this->tagFactory->getInstance('label')($name)`.

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md).

## License

Phalcon Rector is open source software under the [BSD-3-Clause license](LICENSE).
