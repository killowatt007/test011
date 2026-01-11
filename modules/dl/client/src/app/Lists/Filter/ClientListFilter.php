<?php

namespace BS\DL\Modules\Client\App\Lists\Filter;

use BS\Modules\Core\app\Builders\BaseBuilder;
use Illuminate\Support\Collection;

class ClientListFilter
{
    public function __construct(BaseBuilder $query, Collection $filter) {
        $this->apply($query, $filter);
    }

    private function apply(BaseBuilder $query, Collection $filter): void
    {
        $filter?->each(function ($value, $column) use ($filter, $query) {
            if ($value) {
                if ($column == 'account_number') {
                    $query->where('account_number', 'LIKE', "%$value%");
                }

                if ($column == 'fio') {
                    $query->whereRaw("CONCAT_WS(' ', surname, name, patronymic) LIKE ?", ['%'.$value.'%']);
                }

                if ($column == 'status_id') {
                    $query->where('status_id', $value);
                }

                if ($column == 'district') {
                    $query->whereHas('building.district', fn ($query) =>
                        $query->whereRaw('LOWER(name) LIKE LOWER(?)', ['%'.$value.'%'])
                    );
                }

                if ($column == 'street') {
                    $query->whereHas('building.street', fn ($query) =>
                        $query->whereRaw('LOWER(name) LIKE LOWER(?)', ['%'.$value.'%'])
                    );
                }

                if ($column == 'house_number') {
                    $query->whereHas('building', fn ($query) =>
                        $query->where('house_number', $value)
                    );
                }

                if ($column == 'entrance') {
                    $query->whereHas('building', fn ($query) =>
                        $query->where('entrance', $value)
                    );
                }

                if ($column == 'flat_number') {
                    $query->where('flat_number', $value);
                }

                if ($column == 'date_period') {
                    $date_period = $filter->get('date_period');
                    $option = $date_period['option'] ?? 'created_at'; // @@@ fix_filter_def (в фильтре если по дефолту стоит что-то в списке, то если не выбираем принудительне не передает)
                    $from = $date_period['from'] ?? null;
                    $to = $date_period['to'] ?? null;

                    $query->whereDateRange($option, $from, $to);
                }

                if ($column == 'balance') {
                    $balance = $filter->get('balance');
                    $from = $balance['from'] ?? null;
                    $to = $balance['to'] ?? null;

                    if ($from !== null || $to !== null) {
                        $option = $balance['option'] ?? 'plus'; // @@@ fix_filter_def
                        $isMinus = $option === 'minus';

                        if ($from !== null) {
                            $query->where('balance', $isMinus ? '<=' : '>=', $isMinus ? -abs($from) : $from);
                        }

                        if ($to !== null) {
                            $query->where('balance', $isMinus ? '>=' : '<=', $isMinus ? -abs($to) : $to);
                        }
                    }
                }
            }
        });
    }
}
