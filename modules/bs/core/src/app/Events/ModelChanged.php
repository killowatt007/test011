<?php

namespace BS\Modules\Core\app\Events;

use BS\Modules\Core\app\BaseModel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ModelChanged
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public string $event;
    public BaseModel $model;
    public bool | null $exists;

    public function __construct(string $event, BaseModel $model, bool | null $exists = null)
    {
        $this->event = $event;
        $this->model = $model;
        $this->exists = $exists;
    }
}
