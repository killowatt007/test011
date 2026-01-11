<?php

namespace BS\Modules\Core\app\Events;

use BS\Modules\Core\App\Context\ShareContext;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Http\Request;
use Illuminate\Queue\SerializesModels;

class Share
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Request $request;
    public ShareContext $context;

    public function __construct(Request $request, ShareContext $context)
    {
        $this->request = $request;
        $this->context = $context;
    }
}
