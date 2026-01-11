<?php

namespace BS\DL\Modules\Client\Dp\AccrualsPeriod\App\Http\Controllers;

use BS\DL\Modules\Client\App\Http\Controllers\Dp\ClientDpBase;
use BS\DL\Modules\Client\app\Services\ClientAccrualService;
use BS\DL\Modules\Client\DP\AccrualsPeriod\app\Operation\ClientAccrualsPeriodOperation;
use Inertia\Response;

class ClientAccrualsPeriod extends ClientDpBase
{
    public function index(): Response
    {
        $clients = $this->getClients();
        $filterData = $this->getFilterData();

        return $this->inertiaRender('ClientDpAccrualsPeriod', [
            'period' => ClientAccrualService::getCurrentPeriodDate('month'),
            'totalSum' => ClientAccrualService::getSumPeriodAmount($clients),
            'countClients' => $clients->count(),
            'filterData' => $filterData,
            'openPanel' => [
                'label' => 'Начисления абонплаты'
            ]
        ]);
    }

    public function process(): void
    {
        (new ClientAccrualsPeriodOperation($this->getClients()))->run();
    }
}
