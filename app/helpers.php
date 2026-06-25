<?php

use Illuminate\Support\Collection;
use Takshak\Adash\Models\Setting;

if (! function_exists('setting')) {
    function setting(string|array $key, mixed $default = null, bool $onlyValue = true)
    {
        $settings = cache()->rememberForever('settings', function () {
            return Setting::get()->toArray();
        });

        $settings = Collection::make($settings);

        if (is_string($key)) {
            $setting = $settings->where('setting_key', $key)->first();
            $returningValue = $onlyValue ? ($setting['setting_value'] ?? null) : $setting;
            if ($returningValue) {
                $returningValue = json_decode($returningValue)
                    ? json_decode($returningValue, true)
                    : $returningValue;
            }
        } else {
            $settings = $settings->whereIn('setting_key', $key);
            $returningValue = $onlyValue ? $settings->pluck('setting_value') : $settings;
        }

        return $returningValue ? $returningValue : $default;
    }
}
