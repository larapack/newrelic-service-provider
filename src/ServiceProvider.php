<?php

namespace Larapack\NewRelicServiceProvider;

use Illuminate\Http\Request;
use Illuminate\Routing\Events\RouteMatched;
use Illuminate\Support\ServiceProvider as BaseServiceProvider;

class ServiceProvider extends BaseServiceProvider
{
    /**
     * The request attribute that remembers the name already set for a request.
     */
    const ATTRIBUTE = 'newrelic_app_name';

    /**
     * A custom callback that builds the application name.
     *
     * @var callable|null
     */
    protected static $resolver;

    /**
     * Register the package configuration.
     *
     * @return void
     */
    public function register()
    {
        $this->mergeConfigFrom(__DIR__.'/../config/newrelic-app-name.php', 'newrelic-app-name');
    }

    /**
     * Set the application name for the current request, and for every request
     * that gets routed later on (which covers Laravel Octane).
     *
     * @return void
     */
    public function boot()
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/newrelic-app-name.php' => $this->app->configPath('newrelic-app-name.php'),
            ], 'newrelic-app-name-config');
        }

        if (! $this->app->runningInConsole() || $this->app['config']->get('newrelic-app-name.console')) {
            $this->apply($this->app['request']);
        }

        $this->app['events']->listen(RouteMatched::class, function (RouteMatched $event) {
            $this->apply($event->request);
        });
    }

    /**
     * Build the application name yourself.
     *
     * The callback receives the request and returns a name, or null to leave
     * the name set in newrelic.ini alone. Pass null to go back to the config.
     *
     * @param  callable|null  $resolver
     * @return void
     */
    public static function resolveAppNameUsing(?callable $resolver = null)
    {
        static::$resolver = $resolver;
    }

    /**
     * The application name for the given request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    public function appName(Request $request)
    {
        if (static::$resolver) {
            return call_user_func(static::$resolver, $request);
        }

        $config = $this->app['config'];

        return strtr((string) $config->get('newrelic-app-name.app_name', '{host}'), [
            '{host}' => $request->getHost(),
            '{app}' => (string) $config->get('app.name'),
            '{env}' => (string) $this->app->environment(),
        ]);
    }

    /**
     * Tell New Relic the application name, once per request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     */
    protected function apply(Request $request)
    {
        $config = $this->app['config']->get('newrelic-app-name');

        if (empty($config['enabled']) || ! function_exists('newrelic_set_appname')) {
            return;
        }

        $name = trim((string) $this->appName($request));

        if ($name === '' || $request->attributes->get(static::ATTRIBUTE) === $name) {
            return;
        }

        $request->attributes->set(static::ATTRIBUTE, $name);

        newrelic_set_appname(
            $name,
            (string) (! empty($config['license']) ? $config['license'] : ini_get('newrelic.license')),
            (bool) ($config['xmit'] ?? false)
        );
    }
}
