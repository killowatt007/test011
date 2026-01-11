<?php

namespace BS\DL\Modules\Client\App\Forms;

use BS\DL\Modules\Building\App\Services\BuildingService;
use BS\DL\Modules\Client\App\Models\Client;
use BS\DL\Modules\Settings\Catalog\Rate\App\Models\Rate;
use BS\Modules\Core\app\Forms\BaseForm;

class ClientForm extends BaseForm
{
    protected string $model = Client::class;

    protected function default(): void
    {
        $lastClient = Client::query()
            ->orderByDesc('account_number')
            ->first();

        $this
            ->add('options', [
                'rate_id' => Rate::query()->selectRaw('id as value, name as label')->get()
            ])
            ->add('nextAccountNumber', (int)$lastClient->account_number + 1);
    }

    protected function data(Client $item): void
    {
        $this
            ->merge('values', [
                'id' => $item->id,
                'account_number' => $item->account_number,
                'name' => $item->name,
                'surname' => $item->surname,
                'patronymic' => $item->patronymic,
                'flat_number' => $item->flat_number,
                'building_id' => $item->building->id,
                'rate_id' => $item->rate->id,
                'phone' => $item->phone,
                'email' => $item->email,
                'connection_at' => $item->connection_at
            ])
            ->add('status_id', $item->status_id)
            ->merge('options', [
                'building_id' => BuildingService::searchOptions($item->building_id, true)
            ]);
    }
}
