<?php

namespace BS\DL\Modules\Client\App\Lists;

use BS\DL\Modules\Client\App\Lists\Filter\ClientListFilter;
use BS\DL\Modules\Client\App\Lists\Sorting\ClientListSorter;
use BS\DL\Modules\Client\App\Models\Client;
use BS\Modules\Core\app\Builders\BaseBuilder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ClientList
{
    private BaseBuilder $query;
    private Collection $page;

    public function __construct(array $page, array $sorter, array $filter) {
        $this->query = Client::query();
        $this->page = collect($page);

        new ClientListFilter($this->query, collect($filter));
        new ClientListSorter($this->query, collect($sorter));
    }

    public function get(): LengthAwarePaginator
    {
        $this->query
            ->select('clients.*')
            ->with(['building.district', 'building.street']);

        $pager = $this->query->paginate(
            $this->page->get('size', config('app.pagination.size')),
            ['*'],
            'page',
            $this->page->get('number', config('app.pagination.page'))
        );

        return $pager->through(fn ($client) => [
            'id' => $client->id,
            'account_number' => $client->account_number,
            'fio' => $client->fio,
            'flat_number' => $client->flat_number,
            'balance' => $client->balance,
            'status_id' => $client->status_id,
            'building' => [
                'district' => [
                    'name' => $client->building->district->name
                ],
                'street' => [
                    'name' => $client->building->street->name
                ],
                'house_number' => $client->building->house_number,
                'entrance' => $client->building->entrance
            ]
        ]);
    }
}
