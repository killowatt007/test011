<?php
namespace BS\DL\Modules\Client\App\Lists\Filter;

use BS\DL\Modules\Client\App\Lists\ClientGroupList;
use BS\Modules\Core\app\Builders\BaseBuilder;
use Illuminate\Support\Collection;

class ClientActionFilter
{
    public function __construct(BaseBuilder $query, array $filter, array $idsSelection, ?string $grouping = null) {
        $this->apply($query, collect($filter), $idsSelection, $grouping);
    }

    private function apply(BaseBuilder $query, Collection $filter, array $idsSelection, ?string $grouping): void
    {
        if (!empty($idsSelection)) {
            if (!$grouping) {
                $query
                    ->whereIn('clients.id', $idsSelection);
            }
            else {
                $has = 'building'. ($grouping != ClientGroupList::GROUPING_BUILDING ? ".$grouping" : '');
                $query
                    ->whereHas($has, fn ($query) =>
                        $query->whereIn("{$grouping}s.id", $idsSelection)
                    );
            }
        }

        new ClientListFilter($query, $filter);
    }
}
