<?php

namespace BS\DL\Modules\Client\app\Listeners;

use BS\DL\Modules\Client\App\Models\Client;
use BS\Modules\Core\app\Events\ModelChanged;

class UpdateClientBalance
{
    public function handle(ModelChanged $event): void
    {
        $model = $event->model;
        $modelName = class_basename($model);

        if ($modelName == 'Accrual' || $modelName == 'Payment')
        {
            if (in_array($event->event, ['saved', 'deleted']))
            {
                $client = Client::query()->find($event->model->client_id);

                if ($client) {
                    if ($event->event == 'saved') {
                        if (!$event->exists) {
                            $sum = -$event->model->amount;
                        } else {
                            $originalAmount = $event->model->getOriginal('amount');
                            $sum = $originalAmount - $event->model->amount;
                        }
                    } elseif ($event->event == 'deleted') {
                        $sum = $event->model->amount;
                    }

                    if ($modelName == 'Payment') {
                        $sum = -$sum;
                    }

                    $client->update([
                        'balance' => $client->balance + $sum
                    ]);
                }
            }
        }
    }
}
