<?php

namespace App\Http\Controllers\Client\Report;

use App\Filters\PaymentAnalysisFilter;
use App\Http\Controllers\Client\ClientActionBaseController;
use App\Lists\Payment\PaymentAnalysisList;
use Illuminate\Http\JsonResponse;
use Inertia\Inertia;
use Inertia\Response;

class ClientReportPaymentAnalysis extends ClientActionBaseController
{
    public function index(): Response
    {
        [$pager, $amountSum] = $this->getData();
        $filterData = $this->getFilterData();

        return Inertia::render('Client/Report/PaymentAnalysis/ClientReportPaymentAnalysis', [
            'data' => [
                'items' => $pager->items(),
                'total' => $pager->total(),
                'amountSum' => $amountSum
            ],
            'filter' => (new PaymentAnalysisFilter())->get(),
            'filterData' => $filterData,
            'openPanel' => [
                'label' => 'Анализ платежей'
            ]
        ]);
    }

    public function search(): JsonResponse
    {
        [$pager, $amountSum] = $this->getData();

        return response()->json([
            'data' => [
                'items' => $pager->items(),
                'total' => $pager->total(),
                'amountSum' => $amountSum
            ],
        ]);
    }

    private function getData(): array
    {
        $filter = $this->openPanelRequest('index:filter', []);
        $sorter = $this->openPanelRequest('index:sorter', []);
        $idsSelection = $this->openPanelRequest('index:idsSelection', []);

        $sFilter = $this->openPanelRequest('search:filter', []);
        $sSorter = $this->openPanelRequest('search:sorter', []);
        $sPage = $this->openPanelRequest('search:page', []);

        $list = new PaymentAnalysisList($sFilter, $sSorter, $sPage, $idsSelection, $sorter, $filter);

        return [
            $list->get(),
            $list->getAmountSum()
        ];
    }
}
