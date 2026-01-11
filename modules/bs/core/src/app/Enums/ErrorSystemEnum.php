<?php

namespace BS\Modules\Core\app\Enums;

use BS\Modules\Core\app\Contracts\Enum\ErrorEnum;
use BS\Modules\Core\app\Contracts\Enum\HasLabelEnum;

enum ErrorSystemEnum: int implements ErrorEnum, HasLabelEnum
{
    case ParseFileTabular = 1001;

    public function label(): string
    {
        return match ($this) {
            self::ParseFileTabular => 'parse tabular file (%s)'
        };
    }

    public function labelRu(): string
    {
        return match ($this) {
            self::ParseFileTabular => 'Чтение данных из табличного файла'
        };
    }
}
