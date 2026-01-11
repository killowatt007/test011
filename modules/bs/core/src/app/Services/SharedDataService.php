<?php

namespace BS\Modules\Core\App\Services;

class SharedDataService
{
    private array $data = [];

    public function merge(string $key, $data): void
    {
        $this->data[$key] = array_merge_recursive($this->data[$key] ?? [], $data);
    }

    public function get(): array
    {
        return $this->data;
    }
}
