<?php

namespace BS\Modules\Core\app\Forms;

use Illuminate\Support\Collection;

class BaseForm
{
    protected Collection $extra;
    private array $data = [];
    protected string $model;
    protected $item;

    protected function default() {}

    public function __construct($id = null)
    {
        if ($id) {
             $this->item = $this->model::query()->find($id);
        }
    }

    protected function add($key, $value): self
    {
        $this->data[$key] = $value;
        return $this;
    }

    protected function merge($key, $value): self
    {
        $this->data[$key] = array_merge($this->data[$key] ?? [], $value);
        return $this;
    }

    public function get($extra = []): Collection
    {
        $this->extra = collect($extra);
        $this->default();

        if ($this->item) {
            $this->data($this->item);
        }

        return collect($this->data);
    }
}
