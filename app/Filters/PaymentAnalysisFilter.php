<?php

namespace App\Filters;

use BS\DL\Modules\Payment\App\Models\PaymentMethod;
use BS\Modules\Core\app\Contracts\FilterInterface;
use Illuminate\Support\Collection;

class PaymentAnalysisFilter implements FilterInterface
{
    public function get(): Collection
    {
        return collect([
            'options' => [
                'method_id' => PaymentMethod::query()->selectRaw('id as value, name as label')->get()
            ]
        ]);
    }
}
