<?php

namespace BS\DL\Modules\Client\App\Handlers;

use BS\DL\Modules\Client\app\Enums\ClientNotificationEnum;
use BS\DL\Modules\Client\App\Models\Client;
use BS\DL\Modules\Notification\App\Contracts\NotificationEnum;
use BS\DL\Modules\Notification\App\Query\NotificationQuery;
use BS\Modules\Core\App\Contracts\EventHandlerInterface;
use BS\Modules\Core\app\Enums\MorphCategoryEnum;
use BS\Modules\Core\App\EventHandler;

class ClientListNotificationHandler extends EventHandler implements EventHandlerInterface
{
    /**
     * Обрабатывает событие dl:notification:list.beforeQuery
     * @param array{0: NotificationQuery, 1: callable(NotificationEnum $type, array $data): void} $payload
     */
    public function handle(array $payload): void
    {
        [$query, $addTypeMeta] = $payload;

        $query
            ->leftJoin('clients', function ($join) {
                $join->on('notifications.model_id', '=', 'clients.id')
                    ->where('notifications.model', '=', Client::getModelKey());
            })
            ->addCaseModelData('
                WHEN notifications.category = "' . MorphCategoryEnum::Model->value . '"
                     AND notifications.model = "' . Client::getModelKey() . '"
                THEN JSON_OBJECT(
                    "fio", CONCAT_WS(" ", clients.surname, clients.name, clients.patronymic),
                    "balance", clients.balance
                )
            ');

        $addTypeMeta(
            type: ClientNotificationEnum::DebtPay,
            data: [
                'label' => ClientNotificationEnum::DebtPay->label(),
                'alert' => ClientNotificationEnum::DebtPay->alert()
            ]
        );
    }
}
