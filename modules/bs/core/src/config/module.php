<?php

use BS\Modules\Core\app\Events\Share;
use BS\Modules\Core\App\Listeners\CoreShare;

return [
    'listeners' => [
        Share::class => [
            CoreShare::class
        ]
    ]
];
