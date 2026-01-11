<?php

namespace BS\DL\Modules\Client\app\Listeners;

use BS\DL\Modules\Client\app\Enums\ClientEnum;
use BS\DL\Modules\Client\app\Enums\ClientTagEnum;
use BS\DL\Modules\Client\App\Models\Client;
use BS\DL\Modules\Core\App\Enums\StatusEnum;
use BS\Modules\Core\app\Events\ModelChanged;

class ClientRemoveTagDebtPay
{
    public function handle(ModelChanged $event): void
    {
        /** @var Client $model */
        $model = $event->model;
        $modelName = class_basename($model);

        if (
            $modelName == 'Client' &&
            $event->event === 'saved' &&
            $event->exists &&
            $model->isDirty('status_id') &&
            in_array(StatusEnum::from($model->status_id), Client::$statusesForRemoveTagDebtPay) &&
            $model->hasTag(ClientTagEnum::DebtPay)
        )
        {
            $model->removeTag(ClientTagEnum::DebtPay);
        }
    }
}
