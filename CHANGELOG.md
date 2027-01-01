# Changelog

All notable changes are documented here. The format is based on [Keep a Changelog][keep_a_changelog] and this project adheres to [Semantic Versioning][semantic_versioning].

## [Unreleased]

### Added

- The upgrade sets of `Phalcon\Rector\Set\PhalconSetList`: from v5 or v6 to v7 or v8.
- The rule that changes `Phalcon\Time\Clock\ClockInterface` to `Phalcon\Contracts\Time\Clock`. [phalcon/cphalcon#17879](https://github.com/phalcon/cphalcon/issues/17879)
- The rule that adds the return type to the classes that replace `Phalcon\Annotations\AnnotationsFactory::load()`. [phalcon/cphalcon#17896](https://github.com/phalcon/cphalcon/issues/17896)
- The rule that changes the old names of `Phalcon\Factory\Traits\ConfigTrait`. [phalcon/cphalcon#17895](https://github.com/phalcon/cphalcon/issues/17895)
- The rule that adds the parameter `$clock` to the classes that replace `Phalcon\Logger\LoggerFactory::newInstance()`. [phalcon/cphalcon#17881](https://github.com/phalcon/cphalcon/issues/17881)
- The rule that changes the type of `$localeArray` in the classes that replace `Phalcon\Translate\Adapter\Gettext::setLocale()`. [phalcon/cphalcon#17912](https://github.com/phalcon/cphalcon/issues/17912)
- The rule that changes the return type to `string` in the classes that replace `Phalcon\Translate\Adapter\Gettext::getLocale()` or `setLocale()`. [phalcon/cphalcon#17916](https://github.com/phalcon/cphalcon/issues/17916)
- The rules that change `exists()` of the translation adapters to `has()`, and `Phalcon\Translate\Exceptions\MissingContent` to `Phalcon\Translate\Exceptions\MissingRequiredParameter`. [phalcon/cphalcon#17914](https://github.com/phalcon/cphalcon/issues/17914)
- The rules that change `Phalcon\Translate\Adapter\AdapterInterface` to `Phalcon\Contracts\Translate\Translator`, and `Phalcon\Translate\Interpolator\InterpolatorInterface` to `Phalcon\Contracts\Translate\Interpolator`. [phalcon/cphalcon#17918](https://github.com/phalcon/cphalcon/issues/17918)
- The rules that change `Phalcon\Html\TagFactory` to `Phalcon\Html\TagLocator`, and its method `newInstance()` to `getInstance()`. [phalcon/cphalcon#17893](https://github.com/phalcon/cphalcon/issues/17893)
- The rules that change `Phalcon\Support\HelperFactory` to `Phalcon\Support\HelperLocator`, and its method `newInstance()` to `getInstance()`. [phalcon/cphalcon#17892](https://github.com/phalcon/cphalcon/issues/17892)

[keep_a_changelog]: https://keepachangelog.com/en/1.1.0/
[semantic_versioning]: https://semver.org/spec/v2.0.0.html
