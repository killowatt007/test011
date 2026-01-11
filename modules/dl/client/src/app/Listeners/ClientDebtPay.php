<?php

namespace BS\DL\Modules\Client\app\Listeners;

use App\Enums\ModelEnum;
use BS\DL\Modules\Client\app\Enums\ClientNotificationEnum;
use BS\DL\Modules\Client\app\Enums\ClientTagEnum;
use BS\DL\Modules\Client\App\Models\Client;
use BS\DL\Modules\Core\App\Enums\StatusEnum;
use BS\DL\Modules\JournalEvent\App\Enums\JournalEventEnum;
use BS\DL\Modules\JournalEvent\App\Enums\JournalTypeEnum;
use BS\DL\Modules\JournalEvent\App\Services\JournalEventServices;
use BS\DL\Modules\Notification\App\Models\Notification;
use BS\DL\Modules\Payment\App\Enums\PaymentTypeEnum;
use BS\Modules\Core\app\Enums\MorphCategoryEnum;
use BS\Modules\Core\app\Events\ModelChanged;

class ClientDebtPay
{
    /**
     * Обрабатывает событие сохранения модели Payment.
     *
     * Если создаётся новый платёж клиента и клиент находится в статусе `Disabled` (имеет задолженность), то:
     * - добавляется тег `ClientDebtPay` к клиенту
     * - регистрируется событие в журнале
     * - создаётся уведомление
     *
     * @param ModelChanged $event
     */
    public function handle(ModelChanged $event): void
    {
        $model = $event->model;
        $modelName = class_basename($model);

        if ($modelName == 'Payment' && $event->event == 'saved' && !$event->exists)
        {
            if (PaymentTypeEnum::from($model->type) == PaymentTypeEnum::Client)
            {
                $client = Client::query()->find($event->model->client_id);

                if ($client) {
                    if ($client->status_id === StatusEnum::Disabled->value) {
                        $client->addTag(ClientTagEnum::DebtPay);

                        JournalEventServices::add(
                            JournalEventEnum::ClientDebtPay,
                            MorphCategoryEnum::Model,
                            ModelEnum::Client,
                            $client->id
                        )->row([
                            'type' => JournalTypeEnum::Default->value,
                            'data' => ['info' => "Сумма платежа: {$model->amount}"]
                        ])->save();

                        (new Notification([
                            'type' => ClientNotificationEnum::DebtPay->value,
                            'category' => MorphCategoryEnum::Model->value,
                            'model' => Client::getModelKey(),
                            'model_id' => $client->id,
                            'extra' => ['amount' => $model->amount]
                        ]))->save();
                    }
                }
            }
        }
    }
}
