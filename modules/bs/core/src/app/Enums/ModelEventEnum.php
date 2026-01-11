<?php

namespace BS\Modules\Core\app\Enums;

enum ModelEventEnum: string
{
    case Saving      = 'saving';
    case Saved       = 'saved';
    case Deleting    = 'deleting';
    case Deleted     = 'deleted';
}
