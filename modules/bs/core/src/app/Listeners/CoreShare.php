<?php

namespace BS\Modules\Core\App\Listeners;

use BS\Modules\Core\app\Events\Share;
use BS\Modules\Core\App\Facades\Modules;
use BS\Modules\Core\App\Facades\OpenPanel;

class CoreShare
{
    public function handle(Share $event): void
    {
        $request = request();
        $checkAgent = OpenPanel::checkAgent($request->userAgent());

        $prevIsLogin = url()->previous() === url('/login');

        $closeTabId = $request->header('Close-Tab-Id');
        $activeTab = !$prevIsLogin ? $request->header('Active-Tab-Id') : null;
        $result = OpenPanel::setActiveTab($activeTab);

        if ($closeTabId) {
            foreach (explode(',', $closeTabId) as $id)
                OpenPanel::closeTab($id);
        }

        $event->context
            ->registerModule(Modules::getByClass(self::class))
                ->add('openPanel', [
                    'tab' => $result,
                    'checkAgent' => $checkAgent
                ])
                ->add('key', now()->timestamp);
    }
}
