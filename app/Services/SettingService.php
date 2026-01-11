<?php

namespace App\Services;

use BS\DL\Modules\Settings\System\App\Models\Setting;

class SettingService
{
    private Setting $setting;

    public function __construct(Setting $setting)
    {
        $this->setting = $setting;
    }

    public function get(string $key)
    {
        return $this->setting->getAttribute($key);
    }
}
