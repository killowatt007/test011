<?php

namespace BS\DL\Modules\Client\Receipt\App\Http\Controllers;

use Barryvdh\DomPDF\PDF;
use BS\DL\Modules\Client\app\Services\ClientAccrualService;
use BS\DL\Modules\Client\Receipt\App\Lists\Filter\ClientReceiptList;
use BS\Modules\Core\App\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Collection;
use Inertia\Response;

class ClientReceiptController extends Controller
{
    public function __construct(
        protected PDF $pdfService
    ) {}

    public function index(): Response
    {
        $styles = view('client.receipt2.style', [])->render();
        [$viewsGroup, $total] = $this->getReceiptsData();

        return $this->inertiaRender('ClientReceiptIndex', [
            'style' => $styles,
            'receipt' => [
                'viewsGroup' => $viewsGroup,
                'total' => $total
            ],
            'openPanel' => [
                'label' => 'Квитанции, '. $total .' шт'
            ]
        ]);
    }

    public function search(): JsonResponse
    {
        [$viewsGroup, $total] = $this->getReceiptsData();
        return response()->json([
            'receipt' => [
                'viewsGroup' => $viewsGroup,
                'total' => $total
            ],
        ]);
    }

    private function getReceiptsData($fieldsGroupData = new Collection()): array
    {
        $idsSelection = $this->openPanelRequest('generate:idsSelection', []);
        $filter = $this->openPanelRequest('generate:filter', []);
        $sorter = $this->openPanelRequest('generate:sorter', []);
        $page = $this->openPanelRequest('search:page', []);
        $grouping = $this->openPanelRequest('generate:grouping');

        $receiptPager = (new ClientReceiptList($idsSelection, $page, $sorter, $filter, $grouping))->get();
        $viewsGroup = [];

        foreach ($receiptPager->items() as $item) {
            $group_label = $item['group_label'];
            $fieldsData = collect($fieldsGroupData->get($item['id']));

            if (!isset($viewsGroup[$group_label])) {
                $viewsGroup[$group_label] = [
                    'group_label' => $group_label,
                    'views' => []
                ];
            }

            $viewsGroup[$group_label]['views'][] = view('client.receipt2.template', [
                'item' => $item,
                'fieldsGroupData' => $fieldsData,
                'dates' => [
                    'full' => now()->format('d.m.Y'),
                    'year' => now()->format('Y'),
                    'period' => ClientAccrualService::getCurrentPeriodDate('month')
                ]
            ])->render();
        }

        return [array_values($viewsGroup), $receiptPager->total()];
    }

    public function print(Request $request): HttpResponse
    {
        $fieldsGroupData = $request->collect('fieldsGroupData');
        [$viewsGroup] = $this->getReceiptsData($fieldsGroupData);
        $style = view('client.receipt2.style')->render();
        $style_pdf = view('client.receipt2.style_pdf')->render();
        $pdf = $this->pdfService;

        $allViews = [];
        foreach ($viewsGroup as $group)
            $allViews = array_merge($allViews, $group['views']);

        $pagedViews = array_chunk($allViews, 5);

        $allViewsPaged = [];
        foreach ($pagedViews as $pair) {
            $html = '';
            $lastIndex = count($pair) - 1;
            foreach ($pair as $i => $view) {
                $class = $i === $lastIndex ? 'last' : '';
                $html .= '<div class="page-receipt '.$class.'">' . $view . '</div>';
            }

            $allViewsPaged[] = $html;
        }

        $pdf->setPaper('A4', 'portrait'); // landscape
        $pdf->loadHTML("<div class='page1'>".$style_pdf."\n".$style."\n".implode("<div class='page-break'></div>", $allViewsPaged)."</div>");

        return $pdf->stream('document.pdf');
    }
}
