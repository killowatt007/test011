<?php

namespace App\Http\Controllers;

use BS\Modules\Core\App\Controllers\Controller;
use BS\Modules\Core\app\Services\OpenPanelService;
use Illuminate\Http\Request;

class OpenPanelController extends Controller
{
    protected OpenPanelService $openPanelService;

    public function __construct(OpenPanelService $openPanelService)
    {
        $this->openPanelService = $openPanelService;
    }

    public function closeTab(Request $request)
    {
        $tabId = $request->get('tabId');

        $this->openPanelService->closeTab($tabId);

        return response()->json([
            'test' => 'test'
        ]);
    }
}
