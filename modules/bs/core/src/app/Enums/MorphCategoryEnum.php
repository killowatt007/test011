<?php

namespace BS\Modules\Core\app\Enums;

use BS\Modules\Core\app\Contracts\Enum\HasLabelEnum;

enum MorphCategoryEnum: string implements HasLabelEnum
{
    case App     = 'app';
    case Model   = 'model';

    public function label(): string
    {
        return match ($this) {
            self::App     => 'Приложение',
            self::Model   => 'Модель'
        };
    }
}
