<?php

namespace App\Lists\Payment\Sorting;

use BS\Modules\Core\app\Builders\BaseBuilder;
use Illuminate\Support\Collection;

class PaymentAnalysisListSorter
{
    public function __construct(BaseBuilder $query, Collection $sorter) {

        $this->apply($query, $sorter);
    }

    private function apply(BaseBuilder $query, Collection $sorter): void
    {
        $direction = $sorter->get('order', 'descend') === 'ascend' ? 'ASC' : 'DESC';
        $field = $sorter->get('field');

        if ($field == 'address') {
            $query->join('buildings', 'buildings.id', '=', 'request_items.building_id')
                ->join('streets', 'streets.id', '=', 'buildings.street_id')
                ->join('districts', 'districts.id', '=', 'streets.district_id')
                ->orderByRaw("
                    CONCAT_WS(' ',
                        districts.name,
                        streets.name,
                        buildings.house_number,
                        buildings.entrance
                    ) $direction");
        }
        elseif ($field == 'assignee') {
            $query
                ->leftJoin('users', 'request_items.assignee_id', '=', 'users.id')
                ->orderBy('users.name', $direction);
        }
        elseif ($field == 'status') {
            $query
                ->leftJoin('statuses', 'request_items.status_id', '=', 'statuses.id')
                ->orderBy('statuses.label', $direction);
        }
        elseif ($field) {
            $query->orderBy($field, $direction);
        }

        $query->orderBy('request_items.id', $direction);
    }
}
