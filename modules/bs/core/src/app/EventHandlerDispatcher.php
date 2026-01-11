<?php

namespace BS\Modules\Core\app;

use BS\Modules\Core\App\Contracts\EventHandlerInterface;
use BS\Modules\Core\App\Facades\Modules;
use Illuminate\Support\Str;

class EventHandlerDispatcher
{
    /** @var array<string, EventHandlerInterface> */
    protected array $handlers = [];

    public function register(Module $module, string $pattern, EventHandlerInterface $handler): void
    {
        $this->handlers[$module->key()][$pattern] = $handler;
    }

    public function dispatch(string $fullEvent, array $payload = []): void
    {
        $arr = explode(':', $fullEvent);
        [$_, $category, $module, $event] = count($arr) === 4 ? $arr : array_merge(['bs'], $arr);

        foreach ($this->handlers as $group) {
            foreach ($group as $pattern => $handler) {
                if (Str::is($pattern, "$category:$module:$event")) {
                    $handler->setEvent($event);
                    $handler->setRefModule(Modules::get("$category:$module"));
                    $handler->handle($payload);
                }
            }
        }
    }
}
