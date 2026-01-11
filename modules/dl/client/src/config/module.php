<?php

use BS\DL\Modules\Client\App\Handlers\ClientListNotificationHandler;
use BS\DL\Modules\Client\App\Handlers\ClientReviewedNotificationHandler;
use BS\DL\Modules\Client\app\Listeners\ClientDebtPay;
use BS\DL\Modules\Client\app\Listeners\ClientRemoveTagDebtPay;
use BS\DL\Modules\Client\app\Listeners\UpdateClientBalance;
use BS\Modules\Core\app\Events\ModelChanged;

return [
    'event_handlers' => [
        'dl:notification:reviewed' => ClientReviewedNotificationHandler::class,
        'dl:notification:list.beforeQuery' => ClientListNotificationHandler::class
    ],
    'listeners' => [
        ModelChanged::class => [
            UpdateClientBalance::class,
            ClientDebtPay::class,
            ClientRemoveTagDebtPay::class
        ]
    ]
];
