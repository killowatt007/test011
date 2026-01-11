<?php

namespace App\Http\Middleware;

use BS\Modules\Core\app\Services\OpenPanelService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OpenPanelMiddleware // @@@ нужен?
{
    protected OpenPanelService $openPanelService;

    public function __construct(OpenPanelService $openPanelService)
    {
        $this->openPanelService = $openPanelService;
    }

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        return $response;
    }
}
