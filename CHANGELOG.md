# Changelog

All notable changes to `larapack/newrelic-service-provider` are documented in this file.

## [1.1.0] - Unreleased

### Added
- Support for Laravel 6 – 13 and PHP 7.2 – 8.5.
- Package auto-discovery, so there is nothing to register by hand.
- Laravel Octane support: the name is set again for every routed request.
- Config file (`newrelic-app-name`) with an on/off switch, a name pattern with `{host}`, `{app}` and `{env}`, several apps per request (`;`), a console switch, and license/xmit options.
- `ServiceProvider::resolveAppNameUsing()` to build the name in code.
- Test suite and GitHub Actions CI for every supported Laravel version.
- README badges, compatibility table, CHANGELOG and CONTRIBUTING guide.

### Fixed
- Autoloading. The PSR-0 mapping pointed at a path that didn't exist; it is now PSR-4.

### Changed
- Checks for the `newrelic_set_appname()` function instead of the extension name, and sets the name only once per request.

## [1.0.1] - 2017-08-07

- Support for newer Laravel versions.

## [1.0.0]

- Initial release.
