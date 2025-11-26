<?php

if (! function_exists('env')) {
    function env($key, $default = null): mixed
    {
        return $_ENV[$key] ?? $default;
    }
}
