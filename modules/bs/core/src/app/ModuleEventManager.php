<?php
namespace BS\Modules\Core\App;

use Illuminate\Support\Facades\Event;

class ModuleEventManager
{
    public function __construct(
        protected Module $module
    ) {}

    public function dispatch(string $event, mixed $payload = [], bool $halt = false): array|null
    {
        return Event::dispatch("bs:{$this->module->key()}:$event", $payload, $halt);
    }
}
