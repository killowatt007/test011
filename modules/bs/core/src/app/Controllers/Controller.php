<?php

namespace BS\Modules\Core\App\Controllers;

use BS\Modules\Core\App\Facades\Modules;
use BS\Modules\Core\App\Facades\OpenPanel;
use Inertia\Inertia;

class Controller
{
    protected function openPanelRequest(string $key = null, $default = null, string $controller = null)
    {
        return OpenPanel::request($controller ?: static::class, $key, $default);
    }

    protected function inertiaRender($componentName, $props = []): \Inertia\Response
    {
        $module = Modules::getByClass(static::class);
        $componentName = strtolower("{$module->getRoot()}/resources/js/pages/") . $componentName;

        return Inertia::render($componentName, $props);
    }
}
