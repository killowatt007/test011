<?php

namespace BS\DL\Modules\Client\Dp\ChangeStatus\App\Http\Controllers;

use BS\DL\Modules\Client\App\Http\Controllers\Dp\ClientDpBase;
use BS\DL\Modules\Core\App\Enums\StatusEnum;
use BS\DL\Modules\JournalEvent\App\Enums\JournalEventEnum;
use BS\DL\Modules\JournalEvent\App\Enums\JournalTypeEnum;
use BS\DL\Modules\JournalEvent\App\Services\JournalEventServices;
use BS\Modules\Core\app\Enums\MorphCategoryEnum;
use Illuminate\Http\Request;
use Inertia\Response;

class ClientChangeStatus extends ClientDpBase
{
    public function disabled(): Response
    {
        return $this->render(StatusEnum::Disabled);
    }

    public function enabled(): Response
    {
        return $this->render(StatusEnum::Enabled);
    }

    public function process(Request $request): void
    {
        $status = StatusEnum::from($request->get('statusId'));
        $clients = $this->getClients();
        $clients->each(function ($client) use ($status) {
            $client->update(['status_id' => $status->value]);
        });

        JournalEventServices::add(
            $status == StatusEnum::Disabled ? JournalEventEnum::ClientStatusDisabled : JournalEventEnum::ClientStatusEnabled,
            MorphCategoryEnum::App
        )
            ->row([
                'type' => JournalTypeEnum::Default->value,
                'data' => ['info' => "Кол-во абонентов: {$clients->count()}"]
            ])
            ->save();
    }

    private function render(StatusEnum $status): Response
    {
        $clients = $this->getClients();
        $filterData = $this->getFilterData();

        $countClients = 0;
        $clients->each(function ($client) use (&$countClients, $status) {
            if ($client->status_id != $status->value) {
                $countClients++;
            }
        });

        return $this->inertiaRender('ClientChangeStatus', [
            'statusId' => $status->value,
            'countClients' => $countClients,
            'filterData' => $filterData,
            'openPanel' => [
                'label' => $status == StatusEnum::Disabled ? 'Отключение абонентов' : 'Включение абонентов'
            ]
        ]);
    }
}
