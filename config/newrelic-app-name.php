<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Enabled
    |--------------------------------------------------------------------------
    |
    | Turn naming off without removing the package. Nothing happens either way
    | when the New Relic PHP extension is not loaded.
    |
    */

    'enabled' => env('NEWRELIC_APP_NAME_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Application name
    |--------------------------------------------------------------------------
    |
    | The name to report under. Placeholders: {host} (the request's domain),
    | {app} (config app.name) and {env} (the app environment). Separate up to
    | three names with a semicolon to report to several apps at once, for
    | example '{host};{app} (all sites)'.
    |
    */

    'app_name' => '{host}',

    /*
    |--------------------------------------------------------------------------
    | Console
    |--------------------------------------------------------------------------
    |
    | Also set the name for Artisan commands and queue workers. The host then
    | comes from config app.url.
    |
    */

    'console' => true,

    /*
    |--------------------------------------------------------------------------
    | License and xmit
    |--------------------------------------------------------------------------
    |
    | Passed on to newrelic_set_appname(). Leave the license null to use the
    | newrelic.license ini setting. See the New Relic PHP agent docs for xmit.
    |
    */

    'license' => env('NEWRELIC_APP_NAME_LICENSE'),

    'xmit' => false,

];
