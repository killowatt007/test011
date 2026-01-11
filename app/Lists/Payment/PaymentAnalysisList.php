<?php

namespace App\Lists\Payment;

use App\Lists\Payment\Filter\PaymentAnalysisListFilter;
use BS\DL\Modules\Client\App\Lists\Filter\ClientActionFilter;
use BS\DL\Modules\Client\App\Lists\Sorting\ClientListSorter;
use BS\DL\Modules\Payment\App\Models\Payment;
use Illuminate\Database\Eloquent\Builder;

class PaymentAnalysisList
{
    private Builder $query;

    public function __construct(
        private array $sFilter,
        private array $sSorter,
        array $sPage,
        private array $idsSelection,
        private array $sorter,
        private array $filter
    ) {
        $this->sPage = collect($sPage);
    }

    public function getAmountSum(): int
    {
        return Payment::query()
            ->whereHas('client', function ($query) {
                new ClientActionFilter($query, $this->filter, $this->idsSelection);
            })
            ->applyQueryModifier(PaymentAnalysisListFilter::class, [collect($this->sFilter)])
            ->sum('amount');
    }

    public function get()
    {
        $this->query = Payment::query()
            ->select('payments.*')
            ->with(['client.building.street', 'method'])
            ->whereHas('client', function ($query) {
                new ClientActionFilter($query, $this->filter, $this->idsSelection);
                new ClientListSorter($query, collect($this->sorter));
            })
            ->applyQueryModifier(PaymentAnalysisListFilter::class, [collect($this->sFilter)]);

        $pager = $this->query->paginate(
            $this->sPage->get('size', config('app.pagination.size')),
            ['*'],
            'page',
            $this->sPage->get('number', config('app.pagination.page'))
        );

        return $pager->through(fn ($item) => array_filter([
            'client_id' => $item->client->id,
            'address' => $item->client->address,
            'amount' => $item->amount,
            'method_id' => $item->method->name,
            'type' => $item->type,
            'payment_at' => $item->payment_at->toDateTimeString()
        ]));
    }
}
