<?php

namespace App\Helpers;

use BS\Modules\Core\app\Contracts\Enum\HasLabelEnum;

class EnumHelper
{
    public static function options(array $cases): array
    {
        return array_map(fn(HasLabelEnum $case) => [
            'value' => $case->value,
            'label' => $case->label(),
        ], $cases);
    }

    public static function tag(HasLabelEnum $case): array
    {
        return [
            'id' => $case->value,
            'label' => $case->label()
        ];
    }
}
