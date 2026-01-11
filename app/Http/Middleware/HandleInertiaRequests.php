<?php

namespace App\Http\Middleware;

use BS\Modules\Core\App\Context\ShareContext;
use BS\Modules\Core\app\Events\Share;
use Illuminate\Support\Facades\Event;
use Illuminate\Http\Request;
use Inertia\Middleware;

// @@@ переместить в core

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        $context = new ShareContext();
        Event::dispatch(new Share($request, $context));

        return [
            '__global' => [
                ...parent::share($request),
                'module' => $context->all()
            ]
        ];
    }
}
