<?php

namespace App\Helpers\Extended;

class StrHelper
{
    public static function repeatWithSep(string $value, int $times, string $separator = ','): string
    {
        return implode($separator, array_fill(0, $times, $value));
    }
}
