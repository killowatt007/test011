<?php
namespace BS\Modules\Core\app;

use Illuminate\Support\Collection;

class DataBucket
{
    private Collection $data;

    public function __construct()
    {
        $this->data = collect();
    }

    public function add(string $key, mixed $data): static
    {
        $this->data->put($key, $data);
        return $this;
    }

    public function all(): array
    {
        return $this->data->toArray();
    }
}
