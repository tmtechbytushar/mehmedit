<?php

declare(strict_types=1);

use App\Models\Setting;

if (! function_exists('lroute')) {
    /**
     * URL of a public page in the current (or given) language.
     *
     * @param  array<string, mixed>|string|object  $parameters
     */
    function lroute(string $name, mixed $parameters = [], ?string $locale = null): string
    {
        return route(($locale ?? app()->getLocale()).'.'.$name, $parameters);
    }
}

if (! function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        return Setting::value($key, $default);
    }
}
