<?php

namespace App\Exceptions;

use BS\Modules\Core\app\Contracts\Enum\ErrorEnum;

class BaseException extends \Exception
{
    private ErrorEnum $enum;

    public function __construct(ErrorEnum | array $data, \Throwable $previous = null)
    {
        $enum = is_array($data) ? $data[0] : $data;
        $label = is_array($data) ? vsprintf($enum->label(), is_array($data[1]) ? $data[1] : [$data[1]]) : $enum->label();

        parent::__construct($label, $enum->value, $previous);
        $this->enum = $enum;
    }

    public function getEnum(): ErrorEnum
    {
        return $this->enum;
    }
}
