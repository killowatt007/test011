<?php

namespace BS\DL\Modules\Client\App\Filters;

use BS\DL\Modules\Core\App\Enums\StatusEnum;
use BS\Modules\Core\app\Contracts\FilterInterface;
use Illuminate\Support\Collection;

class ClientFilter implements FilterInterface
{
    private array $filter_statuses = [
        StatusEnum::Enabled->value,
        StatusEnum::Disabled->value,
        StatusEnum::Draft->value
    ];

    public function get(): Collection
    {
        return collect([
            'options' => [
                'status' => $this->filter_statuses
            ]
        ]);
    }
}
