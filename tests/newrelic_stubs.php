<?php

// Stands in for the New Relic PHP extension during the tests and records each call.
if (! function_exists('newrelic_set_appname')) {
    function newrelic_set_appname($name, $license = '', $xmit = false)
    {
        $GLOBALS['newrelic_set_appname_calls'][] = [$name, $license, $xmit];

        return true;
    }
}
