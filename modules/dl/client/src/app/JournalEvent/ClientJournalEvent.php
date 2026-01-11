<?php

namespace BS\DL\Modules\Client\app\JournalEvent;

use App\Enums\ModelEnum;
use BS\DL\Modules\Building\App\Models\Building;
use BS\DL\Modules\Client\App\Models\Client;
use BS\DL\Modules\Core\App\Enums\StatusEnum;
use BS\DL\Modules\JournalEvent\App\Enums\JournalFormatEnum;
use BS\DL\Modules\JournalEvent\App\JournalEvent;
use BS\DL\Modules\Settings\Catalog\Rate\App\Models\Rate;

class ClientJournalEvent extends JournalEvent
{
    public function run(string $modelEvent): void
    {
        $this
            ->modelName(ModelEnum::Client)
            ->opts([
                'balance'       => ['format' => JournalFormatEnum::Money]
            ])
            ->newValues(fn(Client $model) => [
                'status_id'     => StatusEnum::from($model->status_id)->label(),
                'building_id'   => $model->building->address,
                'rate_id'       => $model->rate->name
            ])
            ->oldValues(fn(Client $model) => [
                'status_id'     => StatusEnum::from($model->getOriginal('status_id'))->label(),
                'building_id'   => Building::query()->find($model->getOriginal('building_id'))->address,
                'rate_id'       => Rate::query()->find($model->getOriginal('rate_id'))->name
            ])
            ->store($modelEvent);
    }
}
