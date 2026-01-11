<?php

namespace App\Services;

use BS\Modules\Core\App\Facades\Modules;
use BS\Modules\Core\App\Module;

class FrontendConfigService
{
    public function getInitialData(): array
    {
        return [
            'lang' => [
                'model' => __('model')
            ],
            'config' => [
                'app' => [
                    'debug' => config('app.debug')
                ]
            ],
            'auth' => [
                'user' => auth()->user()
            ]
        ];
    }
}
