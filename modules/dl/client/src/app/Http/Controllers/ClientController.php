<?php

namespace BS\DL\Modules\Client\App\Http\Controllers;

use BS\DL\Modules\Client\app\Enums\ClientTagEnum;
use BS\DL\Modules\Client\App\Filters\ClientFilter;
use BS\DL\Modules\Client\App\Forms\ClientForm;
use BS\DL\Modules\Client\App\Http\Requests\ClientFromRequest;
use BS\DL\Modules\Client\App\Lists\ClientGroupList;
use BS\DL\Modules\Client\App\Lists\ClientList;
use BS\DL\Modules\Client\App\Models\Client;
use BS\DL\Modules\Core\App\Enums\StatusEnum;
use BS\Modules\Core\App\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Inertia\Response;

class ClientController extends Controller
{
    private array $mapStatuses = [
        'enabled' => StatusEnum::Enabled,
        'draft' => StatusEnum::Draft
    ];

    public function index(): Response
    {
        $pager = $this->getData();
        $filter = (new ClientFilter())->get();

        return $this->inertiaRender('ClientIndex', [
            'data' => [
                'items' => $pager->items(),
                'total' => $pager->total(),
                'grouping' => $this->openPanelRequest('grouping')
            ],
            'filter' => $filter,
            'grouping_labels' => ClientGroupList::$mapGroupingLabels,
            'openPanel' => [
                'label' => 'Абоненты'
            ]
        ]);
    }

    public function search(): JsonResponse
    {
        $pager = $this->getData();
        return response()->json([
            'data' => [
                'items' => $pager->items(),
                'total' => $pager->total(),
                'grouping' => $this->openPanelRequest('grouping')
            ]
        ]);
    }

    public function create(): Response
    {
        $data = (new ClientForm())->get();

        return $this->inertiaRender('ClientCreate', [
            'data' => $data,
            'openPanel' => [
                'label' => 'Абонент',
                'sub' => '- Нов. запись -'
            ]
        ]);
    }

    public function edit(int $client_id): Response
    {
        $data = (new ClientForm($client_id))->get();
        $values = $data->get('values');

        return $this->inertiaRender('ClientEdit', [
            'data' => $data,
            'openPanel' => [
                'label' => implode(' ', [$values['surname'], $values['name']])
            ]
        ]);
    }

    public function store(ClientFromRequest $request): void
    {
        (new Client($this->getStoreData($request)))->save();
    }

    public function update(ClientFromRequest $request, int $client_id): void
    {
        Client::query()
            ->find($client_id)
            ->update($this->getStoreData($request));
    }

    public function updateStatus(int $client_id, Request $request): void
    {
        Client::query()->find($client_id)
            ->update(['status_id' => $request->get('statusId')]);
    }

    public function leaveDisabled(int $client_id): void
    {
        Client::query()->find($client_id)
            ->removeTag(ClientTagEnum::DebtPay);
    }

    private function getData(): LengthAwarePaginator
    {
        $filter = $this->openPanelRequest('filter', []);
        $sorter = $this->openPanelRequest('sorter', []);
        $page = $this->openPanelRequest('page', []);
        $grouping = $this->openPanelRequest('grouping');

        if (!$grouping) {
            $pager = (new ClientList($page, $sorter, $filter))->get();
        } else {
            $pager = (new ClientGroupList($page, $sorter, $filter, $grouping))->get();
        }

        return $pager;
    }

    private function getStoreData(Request $request): array
    {
        $data = $request->except('submit');
        $submit = $request->get('submit');

        if ($submit) {
            $data['status_id'] = $this->mapStatuses[$request->get('submit')]->value;
        }

        return $data;
    }
}
