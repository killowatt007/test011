<?php

namespace App\Lists\Payment\Filter;

use BS\Modules\Core\app\Builders\BaseBuilder;
use Illuminate\Support\Collection;

class PaymentAnalysisListFilter
{
    public function __construct(BaseBuilder $query, Collection $filter) {
        $this->apply($query, $filter);
    }

    private function apply(BaseBuilder $query, Collection $filter): void
    {
        $filter?->each(function ($value, $column) use ($filter, $query) {
            if ($value) {
                if ($column == 'method_id') {
                    $query->where('method_id', $value);
                }

                if ($column == 'type') {
                    $query->where('type', $value);
                }

                if ($column == 'date_period') {
                    $query->whereDateRange('payment_at', $value['from'] ?? null, $value['to'] ?? null);
                }
            }
        });
    }
}
