<?php

namespace BS\Modules\Core\App;

use App\Helpers\Extended\StrHelper;
use App\Services\SettingService;
use BS\DL\Modules\Settings\System\App\Models\Setting;
use BS\Modules\Core\App\Facades\Modules;
use BS\Modules\Core\App\Services\ModuleManager;
use BS\Modules\Core\app\Services\OpenPanelService;
use BS\Modules\Core\App\Services\SharedDataService;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class ModulesServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->helpers();

        $this->app->singleton(ModuleManager::class);
        $this->app->singleton(SharedDataService::class);
        $this->app->singleton(OpenPanelService::class);

        $this->app->singleton('settings', function () {
            $setting = Setting::query()
                ->where('id', 1)
                ->first();

            return new SettingService($setting);
        });

        $modulesPath = base_path('modules');
        foreach (scandir($modulesPath) as $category) {
            if ($category === '.' || $category === '..') continue;
            $categoryPath = $modulesPath . '/' . $category;

            if (!is_dir($categoryPath)) continue;

            foreach (scandir($categoryPath) as $name) {
                if ($name === '.' || $name === '..') continue;
                $modulePath = $categoryPath . '/' . $name;

                if (!is_dir($modulePath)) continue;

                Modules::register(new Module($category, $name));

                $this->registerModuleConfigs($name, $modulePath, $category);
                $this->registerModuleProviders($name, $modulePath, $category);
                $this->registerModuleRoutes($name, $modulePath, $category);
            }
        }
    }

    public function boot(): void
    {
        $this->relationMorphMap();
        $this->registerListeners();
        $this->registerEventHandlers();
    }

    private function registerModuleConfigs($name, $modulePath, $category): void
    {
        $path = $modulePath . '/src/config';
        if (!is_dir($path)) return;

        foreach (scandir($path) as $fileName) {
            if (!str_ends_with($fileName, '.php')) continue;
            $file = $path.'/'.$fileName;
            $key = "$category:$name";

            $this->mergeConfigFrom($file, $key);
        }
    }

    protected function registerModuleRoutes($name, $modulePath, $category): void
    {
        $path = $modulePath . '/src/routes';
        if (!is_dir($path)) return;

        foreach (scandir($path) as $fileName) {
            if (!str_ends_with($fileName, '.php')) continue;
            $file = $path.'/'.$fileName;
            $module = Modules::get("$category:$name");

            $as = $module->getRouteAs();

            if ($as) {
                $prefix = Str::kebab(str_replace('.', '/', $as));
            }
            else {
                $as = str_replace('-', '.', $name);
                $prefix = str_replace('-', '/', $name);
            }

            Route::middleware('web')
                ->prefix($prefix)
                ->as($as)
                ->group($file);
        }
    }

    protected function registerModuleProviders($name, $modulePath, $category): void
    {
        $path = $modulePath . '/src/app/Providers';
        if (!is_dir($path)) return;

        foreach (scandir($path) as $fileName) {
            if (!str_ends_with($fileName, '.php')) continue;
            $module = Modules::get("$category:$name");
            $name = pathinfo($fileName, PATHINFO_FILENAME);

            $class = "{$module->getSpace()}\\Providers\\$name";

            if (class_exists($class)) {
                $this->app->register($class);
            }
        }
    }

    private function relationMorphMap(): void
    {
        $modulesPath = base_path('modules');
        $map = [];

        /** @var Module $module */
        foreach (Modules::all() as $module) {
            $path = "$modulesPath/{$module->getRoot()}/app/Models";
            if (!is_dir($path)) continue;

            foreach (scandir($path) as $fileName) {
                if (!str_ends_with($fileName, '.php')) continue;
                $name = pathinfo($fileName, PATHINFO_FILENAME);

                /** @var BaseModel $class */
                $class = "{$module->getSpace()}\\Models\\$name";

                $map[$class::getModelKey()] = $class;
            }
        }

        if (!empty($map)) {
            Relation::morphMap($map);
        }
    }

    private function registerListeners(): void
    {
        /** @var Module $module */
        foreach (Modules::all() as $module) {
            $listeners = $module->config('listeners');

            if ($listeners) {
                foreach ($listeners as $event => $group) {
                    foreach ($group as $listener) {
                        Event::listen($event, $listener);
                    }
                }
            }
        }
    }

    private function registerEventHandlers(): void
    {
        $dispatcher = app(EventHandlerDispatcher::class);

        foreach (Modules::all() as $module) {
            $eventHandlers = $module->config('event_handlers');

            if ($eventHandlers) {
                foreach ($eventHandlers as $pattern => $handlerClass) {
                    $dispatcher->register($module, $pattern, app($handlerClass));
                }
            }
        }

        Event::listen('bs:*', fn (string $eventName, array $payload = []) =>
            $dispatcher->dispatch($eventName, $payload)
        );
    }

    private function helpers(): void
    {
        $reflection = new \ReflectionClass(StrHelper::class);
        $methods = $reflection->getMethods(\ReflectionMethod::IS_PUBLIC);

        foreach ($methods as $method) {
            Str::macro($method->name, [StrHelper::class, $method->name]);
        }
    }
}
