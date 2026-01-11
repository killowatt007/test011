<?php
namespace BS\Modules\Core\App\Facades;

use BS\Modules\Core\App\Services\SharedDataService;
use Illuminate\Support\Facades\Facade;

/**
 * @method static void merge(string $key, $data)
 * @method static array get()
 */
class SharedData extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return SharedDataService::class;
    }
}
