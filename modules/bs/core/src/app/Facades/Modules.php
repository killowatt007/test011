<?php
namespace BS\Modules\Core\App\Facades;

use BS\Modules\Core\App\Module;
use BS\Modules\Core\App\Services\ModuleManager;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Facade;

/**
 * @method static void register(Module $module)
 * @method static bool isEnabled(string $module, $return = null)
 * @method static array keys()
 * @method static array all()
 * @method static Module|null get(string $name)
 * @method static Module|null getByRoute(Route $route)
 * @method static Module|null getByClass(string $class)
 */
class Modules extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return ModuleManager::class;
    }
}
