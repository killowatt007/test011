<?php

namespace BS\DL\Modules\Client\App\Http\Controllers\Dp;

use BS\DL\Modules\Client\App\Lists\Filter\ClientActionFilter;
use BS\DL\Modules\Client\App\Models\Client;
use BS\Modules\Core\App\Controllers\Controller;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;

class ClientDpBase extends Controller
{
    protected function getClients(): EloquentCollection
    {
        $idsSelection = $this->openPanelRequest('idsSelection', []);
        $filter = $this->openPanelRequest('filter', []);
        $grouping = $this->openPanelRequest('grouping');

        return Client::query()
            ->with('rate')
            ->applyQueryModifier(ClientActionFilter::class, [$filter, $idsSelection, $grouping])
            ->get();
    }

    protected function getFilterData(): array
    {
        $idsSelection = $this->openPanelRequest('idsSelection', []);

        if (!empty($idsSelection)) {
            $result = ['type' => 'selection'];
        }
        else {
            $result = [
                'type' => 'filter',
                'data' => $this->openPanelRequest('filter', [])
            ];
        }

        return $result;
    }
}
