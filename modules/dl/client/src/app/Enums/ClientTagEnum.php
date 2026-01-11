<?php

namespace BS\DL\Modules\Client\app\Enums;

use BS\Modules\Core\app\Contracts\Enum\HasLabelEnum;
use BS\Modules\Core\app\Contracts\Enum\TagEnum;

enum ClientTagEnum: string implements TagEnum, HasLabelEnum
{
    case DebtPay = 'client_debt_pay';

    public function label(): string
    {
        return match ($this) {
            self::DebtPay => 'Оплата задолженности',
        };
    }
}
