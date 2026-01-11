<?php

namespace BS\Modules\Core\App\Contracts;

interface EventHandlerInterface
{
    public function handle(array $payload): void;
}
