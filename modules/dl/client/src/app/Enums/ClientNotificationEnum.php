<?php

namespace BS\DL\Modules\Client\app\Enums;

use BS\DL\Modules\Notification\App\Contracts\NotificationEnum;
use BS\Modules\Core\app\Contracts\Enum\HasLabelEnum;

enum ClientNotificationEnum: string implements
    NotificationEnum,
    HasLabelEnum
{
    case DebtPay = 'client_debt_pay';

    public function label(): string
    {
        return match ($this) {
            self::DebtPay => 'Абонент оплатил задолженность'
        };
    }

    public function alert(): string
    {
        return match ($this) {
            self::DebtPay => 'Уведомление будет рассмотрено автоматически после смены статуса абонента',
        };
    }
}
