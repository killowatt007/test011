<?php

namespace BS\DL\Modules\Client\App\Handlers;

use BS\DL\Modules\Client\app\Enums\ClientNotificationEnum;
use BS\DL\Modules\Client\app\Enums\ClientTagEnum;
use BS\DL\Modules\Client\App\Models\Client;
use BS\DL\Modules\Notification\App\Contracts\NotificationEnum;
use BS\Modules\Core\App\Contracts\EventHandlerInterface;
use BS\Modules\Core\App\EventHandler;
use BS\Modules\Core\app\Models\Taggable;

class ClientReviewedNotificationHandler extends EventHandler implements EventHandlerInterface
{
    /**
     * Обрабатывает событие dl:notification:reviewed
     * @param array{0: Taggable, 1: callable(NotificationEnum $notificationType, string $modelKey): void} $payload
     */
    public function handle(array $payload): void
    {
        [$model, $onReviewed] = $payload;

        if ($model->taggable_type == Client::getModelKey() && $model->tag == ClientTagEnum::DebtPay->value) {
            $onReviewed(
                notificationType: ClientNotificationEnum::DebtPay,
                modelKey: Client::getModelKey()
            );
        }
    }
}
