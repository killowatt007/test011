<?php

namespace BS\Modules\Core\App;

class EventHandler
{
    protected string $event;
    protected Module $refModule;

    public function setEvent(string $event): void
    {
        $this->event = $event;
    }

    public function setRefModule(Module $module): void
    {
        $this->refModule = $module;
    }
}
