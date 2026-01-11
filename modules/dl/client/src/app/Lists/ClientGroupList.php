<?php

namespace BS\DL\Modules\Client\App\Lists;

use App\Models\District;
use BS\DL\Modules\Building\App\Models\Building;
use BS\DL\Modules\Client\App\Lists\Filter\ClientListFilter;
use BS\DL\Modules\Client\App\Lists\Sorting\ClientGroupListSorter;
use BS\DL\Modules\Settings\Catalog\Street\App\Models\Street;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ClientGroupList
{
    public const GROUPING_NOT = '';
    public const GROUPING_DISTRICT = 'district';
    public const GROUPING_STREET = 'street';
    public const GROUPING_BUILDING = 'building';

    public static array $mapGroupingLabels = [
        ClientGroupList::GROUPING_NOT => 'Без группировки',
//        ClientGroupList::GROUPING_DISTRICT => 'Группировать по району', // @@@
        ClientGroupList::GROUPING_STREET => 'Группировать по улице',
        ClientGroupList::GROUPING_BUILDING => 'Группировать по объекту',
    ];

    private Collection $page;
    private Collection $filter;
    private Collection $sorter;
    private string $grouping;

    public function __construct(array $page, array $sorter, array $filter, string $grouping) {
        $this->page = collect($page);
        $this->filter = collect($filter);
        $this->sorter = collect($sorter);
        $this->grouping = $grouping;
    }

    public function get(): LengthAwarePaginator
    {
        $map = [
            self::GROUPING_DISTRICT => [District::query(), []],
            self::GROUPING_STREET => [Street::query(), ['district']],
            self::GROUPING_BUILDING => [Building::query(), ['district', 'street']],
        ];
        [$query, $with] = $map[$this->grouping] ?? [null, []];

        new ClientGroupListSorter($query, $this->sorter, $this->grouping);

        // @@@
        // if ($query) {
        //     throw new \InvalidArgumentException("Invalid grouping type");
        // }

        $query
            ->with($with)
            ->withCount(['clients' => fn ($query) =>
                new ClientListFilter($query, $this->filter)
            ])
            ->having('clients_count', '>', 0)
            ->orderByDesc('id');

        $pager = $query->paginate(
            $this->page->get('size', 10), ['*'],
            'page',
            $this->page->get('number', 1)
        );

        $pager->through(function ($item) {
            $data = [
                'id' => $item->id,
                'clients_count' => $item->clients_count
            ];

            switch ($this->grouping) {
                case self::GROUPING_DISTRICT:
                    $data = array_merge($data, [
                        'district' => $item->name,
                    ]);
                    break;
                case self::GROUPING_STREET:
                    $data = array_merge($data, [
                        'district' => $item->district->name,
                        'street' => $item->name,
                    ]);
                    break;
                case self::GROUPING_BUILDING:
                    $data = array_merge($data, [
                        'district' => $item->district->name,
                        'street' => $item->street->name,
                        'house_number' => $item->house_number,
                        'entrance' => $item->entrance,
                    ]);
                    break;
            }

            return $data;
        });

        return $pager;
    }
}
