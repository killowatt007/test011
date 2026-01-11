<?php

namespace App\Http\Controllers\Client;

use BS\Modules\Core\App\Controllers\Controller;

class ClientActionBaseController extends Controller
{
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
