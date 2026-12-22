# NewRelic Service Provider

[![Latest Version on Packagist](https://img.shields.io/packagist/v/larapack/newrelic-service-provider.svg?style=flat-square)](https://packagist.org/packages/larapack/newrelic-service-provider)
[![Total Downloads](https://img.shields.io/packagist/dt/larapack/newrelic-service-provider.svg?style=flat-square)](https://packagist.org/packages/larapack/newrelic-service-provider)
[![PHP Version](https://img.shields.io/packagist/dependency-v/larapack/newrelic-service-provider/php.svg?style=flat-square)](https://packagist.org/packages/larapack/newrelic-service-provider)
[![Laravel](https://img.shields.io/badge/laravel-6%20%E2%80%93%2013-FF2D20.svg?style=flat-square&logo=laravel&logoColor=white)](#compatibility)
[![Tests](https://img.shields.io/github/actions/workflow/status/larapack/newrelic-service-provider/tests.yml?branch=master&label=tests&style=flat-square)](https://github.com/larapack/newrelic-service-provider/actions/workflows/tests.yml)
[![License](https://img.shields.io/packagist/l/larapack/newrelic-service-provider.svg?style=flat-square)](LICENSE)

Report each domain your Laravel app serves as **its own application in New Relic**. One codebase behind `shop.example.com` and `admin.example.com` then shows up as two apps, each with its own response times, errors and alerts.

## Installation

```bash
composer require larapack/newrelic-service-provider
```

That's it: Laravel discovers the service provider for you. The [New Relic PHP agent](https://docs.newrelic.com/docs/apm/agents/php-agent/) must be installed on the server. Without it the package does nothing, so it is safe in local development and CI.

## How it works

For every request, the package calls [`newrelic_set_appname()`](https://docs.newrelic.com/docs/apm/agents/php-agent/php-agent-api/newrelic_set_appname/) with the request's domain:

- on PHP-FPM, as soon as the app boots;
- on [Laravel Octane](https://laravel.com/docs/octane), each time a route is matched, so long-running workers report every request under the right name;
- for Artisan commands and queue workers, with the domain from `config('app.url')`.

The name is set once per request.

## Configuration

Publish the config file to change the defaults:

```bash
php artisan vendor:publish --tag=newrelic-app-name-config
```

```php
// config/newrelic-app-name.php
return [
    'enabled'  => env('NEWRELIC_APP_NAME_ENABLED', true),
    'app_name' => '{host}',   // {host}, {app} and {env} are replaced
    'console'  => true,       // also name Artisan commands and queue workers
    'license'  => env('NEWRELIC_APP_NAME_LICENSE'), // null uses newrelic.license from php.ini
    'xmit'     => false,
];
```

Some examples for `app_name`:

| Value | Reported as |
|---|---|
| `'{host}'` | `shop.example.com` |
| `'{host} ({env})'` | `shop.example.com (production)` |
| `'{host};{app}'` | `shop.example.com`, and also rolled up into `My App` |

Separate up to three names with `;` to report to several apps at once. New Relic uses the first as the main app.

### Custom names

To build the name in code, register a callback, for example in `AppServiceProvider::boot()`. It receives the request. Return `null` to keep the name from `newrelic.ini`.

```php
use Illuminate\Http\Request;
use Larapack\NewRelicServiceProvider\ServiceProvider as NewRelic;

NewRelic::resolveAppNameUsing(function (Request $request) {
    return $request->is('api/*') ? 'API' : $request->getHost();
});
```

## Upgrading from 1.0

- You can remove `Larapack\NewRelicServiceProvider\ServiceProvider::class` from `config/app.php` (or `bootstrap/providers.php`). Auto-discovery registers it now. Leaving it in is harmless.
- Everything else works as before: by default the app is still named after the domain.

## Compatibility

| larapack/newrelic-service-provider | Laravel | PHP |
|---|---|---|
| 1.1.x | 6 – 13 | 7.2 – 8.5 |
| 1.0.x | 5.1+ | 5.5.9+ |

## Testing

```bash
composer test
```

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for what changed between releases.

## Contributing

Contributions are welcome. See [CONTRIBUTING.md](CONTRIBUTING.md).

## License

The MIT License (MIT). See [LICENSE](LICENSE) for details.
