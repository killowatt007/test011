<?php

namespace BS\Modules\Core\app\Contracts\Enum;

interface HasLabelEnum extends BaseEnum
{
    public function label(): string;
}
