<?php

namespace Larapack\NewRelicServiceProvider\Tests;

use Illuminate\Http\Request;
use Illuminate\Routing\Events\RouteMatched;
use Illuminate\Support\Facades\Route;
use Larapack\NewRelicServiceProvider\ServiceProvider;

class ServiceProviderTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Route::get('/page', function () {
            return 'ok';
        });

        $this->resetCalls();
    }

    protected function tearDown(): void
    {
        ServiceProvider::resolveAppNameUsing(null);

        parent::tearDown();
    }

    protected function resetCalls()
    {
        $GLOBALS['newrelic_set_appname_calls'] = [];
    }

    protected function calls()
    {
        return $GLOBALS['newrelic_set_appname_calls'];
    }

    protected function names()
    {
        return array_column($this->calls(), 0);
    }

    protected function bootAgain()
    {
        $this->resetCalls();
        $this->app->instance('request', Request::create($this->app['config']->get('app.url')));
        $this->app->register(ServiceProvider::class, true);
    }

    public function test_it_names_the_app_after_the_requested_domain()
    {
        $this->get('http://shop.example.com/page')->assertOk();

        $this->assertSame(['shop.example.com'], $this->names());
    }

    public function test_each_domain_gets_its_own_name()
    {
        $this->get('http://one.example.com/page');
        $this->get('http://two.example.com/page');

        $this->assertSame(['one.example.com', 'two.example.com'], $this->names());
    }

    public function test_it_sets_the_name_only_once_per_request()
    {
        $request = Request::create('http://shop.example.com/page');
        $route = $this->app['router']->getRoutes()->match($request);

        $this->app['events']->dispatch(new RouteMatched($route, $request));
        $this->app['events']->dispatch(new RouteMatched($route, $request));

        $this->assertSame(['shop.example.com'], $this->names());
    }

    public function test_it_names_console_runs_after_the_app_url()
    {
        $this->app['config']->set('app.url', 'https://cron.example.com');
        $this->bootAgain();

        $this->assertSame(['cron.example.com'], $this->names());
    }

    public function test_console_naming_can_be_turned_off()
    {
        $this->app['config']->set('app.url', 'https://cron.example.com');
        $this->app['config']->set('newrelic-app-name.console', false);
        $this->bootAgain();

        $this->assertSame([], $this->names());

        $this->get('http://shop.example.com/page');

        $this->assertSame(['shop.example.com'], $this->names());
    }

    public function test_the_name_supports_placeholders_and_several_apps()
    {
        $this->app['config']->set('app.name', 'Shop');
        $this->app['config']->set('newrelic-app-name.app_name', '{host} ({env});{app}');

        $this->get('http://shop.example.com/page');

        $this->assertSame(['shop.example.com (testing);Shop'], $this->names());
    }

    public function test_it_can_be_disabled()
    {
        $this->app['config']->set('newrelic-app-name.enabled', false);

        $this->get('http://shop.example.com/page');

        $this->assertSame([], $this->names());
    }

    public function test_it_passes_license_and_xmit()
    {
        $this->app['config']->set('newrelic-app-name.license', 'other-account-key');
        $this->app['config']->set('newrelic-app-name.xmit', true);

        $this->get('http://shop.example.com/page');

        $this->assertSame([['shop.example.com', 'other-account-key', true]], $this->calls());
    }

    public function test_the_name_can_come_from_a_callback()
    {
        ServiceProvider::resolveAppNameUsing(function (Request $request) {
            return $request->getHost() === 'admin.example.com' ? 'Admin' : null;
        });

        $this->get('http://admin.example.com/page');
        $this->get('http://shop.example.com/page');

        $this->assertSame(['Admin'], $this->names());
    }

    public function test_the_config_can_be_published()
    {
        $this->artisan('vendor:publish', ['--tag' => 'newrelic-app-name-config']);

        $this->assertFileExists(config_path('newrelic-app-name.php'));

        @unlink(config_path('newrelic-app-name.php'));
    }
}
