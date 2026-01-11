<?php

namespace BS\Modules\Core\app\Contracts;

use Illuminate\Support\Collection;

interface FilterInterface
{
    public function get(): Collection;
}
