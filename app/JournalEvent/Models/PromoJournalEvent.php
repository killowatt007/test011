<?php

namespace App\JournalEvent\Models;

use App\Enums\ModelEnum;
use BS\DL\Modules\JournalEvent\App\JournalEvent;
use BS\DL\Modules\JournalEvent\App\Enums\JournalFormatEnum;

class PromoJournalEvent extends JournalEvent
{
    public function run(string $modelEvent): void
    {
        $this
            ->modelName(ModelEnum::Promo)
            ->opts([
                'is_active' => ['format' => JournalFormatEnum::YesNo]
            ])
            ->store($modelEvent);
    }
}
