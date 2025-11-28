<?php

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

if (!function_exists('setting')) {
    function setting($key, $default = null)
    {
        static $settings;

        if (is_null($settings)) {
            $settings = Cache::remember('settings', 24*60, function () {
                return DB::table('settings')->pluck('value', 'key');
            });
        }

        return $settings[$key] ?? $default;
    }
}