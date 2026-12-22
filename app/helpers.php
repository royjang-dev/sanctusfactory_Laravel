<?php

use App\Models\Setting;

if (! function_exists('upload_url')) {
    /** URL for a file stored on the uploads disk (public/data). External URLs and absolute paths pass through. */
    function upload_url(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }
        if (preg_match('#^(https?:)?//#', $path) || str_starts_with($path, '/')) {
            return $path;
        }

        return '/data/'.ltrim($path, '/');
    }
}

if (! function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        return Setting::get($key, $default);
    }
}
