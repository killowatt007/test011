<?php
namespace BS\DL\Modules\Client\Receipt\App\Lists\Filter;

use BS\DL\Modules\Client\App\Lists\ClientGroupList;
use BS\DL\Modules\Client\App\Lists\Filter\ClientActionFilter;
use BS\DL\Modules\Client\App\Lists\Sorting\ClientListSorter;
use BS\DL\Modules\Client\App\Models\Client;
use BS\DL\Modules\Client\app\Services\ClientAccrualService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ClientReceiptList
{
    private Builder $query;
    private Collection $page;
    private ?string $grouping;

    public function __construct(array $idsSelection, array $page, array $sorter, array $filter, ?string $grouping) {
        $this->query = Client::query();
        $this->page = collect($page);
        $this->grouping = $grouping;

        new ClientActionFilter($this->query, $filter, $idsSelection, $grouping);
        new ClientListSorter($this->query, collect($sorter), $grouping);
    }

    public function get(): LengthAwarePaginator
    {
        $currentPeriod = ClientAccrualService::getCurrentPeriodDate();

        $this->query
            ->select('clients.*')
            ->with(['building.district', 'building.street'])
            ->withSum(['accrual as accruals_sum_last_period' => fn ($query) =>
                $query->whereBetween('accrual_at', $currentPeriod)
            ], 'amount')
            ->withSum(['accrual as accruals_sum_other' => fn ($query) =>
                $query->whereNotBetween('accrual_at', $currentPeriod)
            ], 'amount')
            ->withSum(['payment as payments_sum_last_period' => fn ($query) =>
                $query->whereBetween('payment_at', $currentPeriod)
            ], 'amount')
            ->withSum(['payment as payments_sum_other' => fn ($query) =>
                $query->whereNotBetween('payment_at', $currentPeriod)
            ], 'amount');

        $pager = $this->query->paginate(
            $this->page->get('size', config('app.pagination.size')),
            ['*'],
            'page',
            $this->page->get('number', config('app.pagination.page'))
        );

        return $pager->through(function ($client) {
            $accruals_sum_last_period = (float)$client->accruals_sum_last_period;
            $accruals_sum = $accruals_sum_last_period + (float)$client->accruals_sum_other;
            $payments_sum = (float)$client->payments_sum_last_period + (float)$client->payments_sum_other;
            $balance = $payments_sum - $accruals_sum;

            $to_paid = abs(min($balance, 0));
            $overpayment = max($balance + $accruals_sum_last_period, 0);
            $debt_previous_periods = abs(min($balance + $accruals_sum_last_period, 0));

            $group_label = null;
            if ($this->grouping) {
                if (ClientGroupList::GROUPING_DISTRICT == $this->grouping) {
                    $group_label = $client->building->district->name;
                }
                elseif (ClientGroupList::GROUPING_STREET == $this->grouping) {
                    $group_label = "{$client->building->district->name}, {$client->building->street->name}";
                }
                elseif (ClientGroupList::GROUPING_BUILDING == $this->grouping) {
                    $group_label = $client->building->address;
                }
            }

            return [
                'id' => $client->id,
                'account_number' => $client->account_number,
                'fio' => $client->fio,
                'sums' => [
                    'to_paid' => $to_paid,
                    'accruals_last_period' => $accruals_sum_last_period,
                    'overpayment' => $overpayment,
                    'debt_previous_periods' => $debt_previous_periods
                ],
                'address' => $client->address,
                'group_label' => $group_label
            ];
        });
    }
}
