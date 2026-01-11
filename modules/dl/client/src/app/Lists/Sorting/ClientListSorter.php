<?php

namespace BS\DL\Modules\Client\App\Lists\Sorting;

use BS\Modules\Core\app\Builders\BaseBuilder;
use Illuminate\Support\Collection;

class ClientListSorter
{
    private array $naturalFields = ['house_number', 'entrance', 'flat_number'];
    private array $numericFields = ['account_number'];
    private array $buildingFields = ['district', 'street', 'house_number', 'entrance'];

    public function __construct(BaseBuilder $query, Collection $sorter, ?string $grouping = null) {

        $this->apply($query, $sorter, $grouping);
    }

    private function apply(BaseBuilder $query, Collection $sorter, ?string $grouping): void
    {
        $direction = $sorter->get('order', 'descend') === 'ascend' ? 'ASC' : 'DESC';
        $field = $sorter->get('field');

        $this->joinBuilding($query, $grouping, $field);

        if ($field) {
            $this->sortingAll($query, $field, $direction);
        }

        if ($grouping) {
            $query->orderBy("{$grouping}s.id", $direction);
        }

        $query->orderBy('clients.id', $direction);
    }

    private function sortingAll(BaseBuilder $query, string $field, string $direction): void
    {
        if ($field == 'fio') {
            $query
                ->orderBy('surname', $direction)
                ->orderBy('name', $direction)
                ->orderBy('patronymic', $direction);
        }
        elseif ($field == 'status') {
            $query
                ->leftJoin('statuses', 'clients.status_id', '=', 'statuses.id')
                ->orderBy('statuses.label', $direction);
        }
        elseif ($field == 'district') {
            $query->orderBy('districts.name', $direction);
        }
        elseif ($field == 'street') {
            $query->orderBy('streets.name', $direction);
        }
        else {
            $field = (in_array($field, $this->buildingFields) ? 'buildings.' : '') . $field;

            if (in_array($field, $this->naturalFields)) {
                $query->orderByNatural($field, $direction);
            }
            if (in_array($field, $this->numericFields)) {
                $query->orderByNumeric($field, $direction);
            }
            else {
                $query->orderBy($field, $direction);
            }
        }
    }

    private function joinBuilding(BaseBuilder $query, ?string $grouping, ?string $field): void
    {
        if ($grouping || in_array($field, $this->buildingFields)) {
            $query->leftJoin('buildings', 'clients.building_id', '=', 'buildings.id');
        }

        if ($grouping == 'district' || $field == 'district') {
            $query->leftJoin('districts', 'buildings.district_id', '=', 'districts.id');
        }

        if ($grouping == 'street' || $field == 'street') {
            $query->leftJoin('streets', 'buildings.street_id', '=', 'streets.id');
        }
    }
}
