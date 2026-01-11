<?php
namespace BS\Modules\Core\App\Facades;

use BS\Modules\Core\app\Services\OpenPanelService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Facade;

/**
 * @method static array|null setActiveTab(?string $requestTabId)
 * @method static bool checkAgent(string $userAgent)
 * @method static string getActiveTabId()
 * @method static mixed put(string $key, mixed $value)
 * @method static mixed get(?string $key, mixed $default)
 * @method static Collection collect(?string $key, mixed $default)
 * @method static void closeTab(string $key)
 * @method static mixed request(string $controller, string $key, mixed $default)
 */
class OpenPanel extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return OpenPanelService::class;
    }
}
