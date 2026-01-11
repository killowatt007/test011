<?php

namespace BS\DL\Modules\Client\App\Lists\Sorting;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class ClientGroupListSorter
{
    public function __construct(Builder $query, Collection $sorter, string $grouping) {
        $this->apply($query, $sorter, $grouping);
    }

    private function apply(Builder $query, Collection $sorter, string $grouping): void
    {
        $direction = $sorter->get('order', 'descend') === 'ascend' ? 'ASC' : 'DESC';

        if (!$sorter->isEmpty()) {
            $field = $sorter->get('field');

            switch ($field) {
                case 'district':
                    if (in_array($grouping, ['building', 'street'])) {
                        $query->leftJoin('districts', "{$grouping}s.district_id", '=', 'districts.id');
                    }
                    $query->orderBy('districts.name', $direction);
                    break;
                case 'street':
                    if (in_array($grouping, ['building'])) {
                        $query->leftJoin('streets', "{$grouping}s.street_id", '=', 'streets.id');
                    }
                    $query->orderBy('streets.name', $direction);
                    break;
                case 'house_number':
                case 'entrance':
                    if (in_array($grouping, ['building'])) {
                        $query->orderBy("buildings.$field", $direction);
                    }
                    break;
            }
        }

        $query
            ->orderBy($grouping.'s.id', $direction);
    }
}
