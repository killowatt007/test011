<?php

namespace BS\DL\Modules\Client\DP\AccrualsPeriod\app\Operation;

use App\Facades\Settings;
use BS\DL\Modules\Accrual\App\Models\Accrual;
use BS\DL\Modules\Client\app\Services\ClientAccrualService;
use BS\DL\Modules\JournalEvent\App\Enums\JournalEventEnum;
use BS\DL\Modules\JournalEvent\App\Enums\JournalTypeEnum;
use BS\DL\Modules\JournalEvent\App\Services\JournalEventServices;
use BS\Modules\Core\app\Enums\MorphCategoryEnum;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ClientAccrualsPeriodOperation
{
    private Collection $clients;

    public function __construct(Collection $clients)
    {
        $this->clients = $clients;
    }

    public function run(): void
    {
        $sum_type = Settings::get('sum_invoice_type');
        $nowDate = Carbon::now();
        $currentPeriodDate = ClientAccrualService::getCurrentPeriodDate();

        DB::transaction(function () use($sum_type, $nowDate, $currentPeriodDate) {
            $allAmountsSum = 0;

            foreach ($this->clients as $client) {
                $amount = ClientAccrualService::getPeriodAmount($client);
                $endOfPeriod = $currentPeriodDate[1]->{ClientAccrualService::getDateMethod('endOf')}();
                $startOfPeriod = ($sum_type == 'diff' && $client->connection_at->{ClientAccrualService::getDateMethod('isSame')}($nowDate))
                    ? $client->connection_at
                    : $currentPeriodDate[0]->{ClientAccrualService::getDateMethod('startOf')}();

                (new Accrual([
                    'client_id' => $client->id,
                    'amount' => $amount,
                    'accrual_at' => Carbon::now(),
                    'period_from_at' => $startOfPeriod,
                    'period_to_at' => $endOfPeriod
                ]))->save();

                $allAmountsSum += $amount;
            }

            $clientsCount = number_format(count($this->clients), 0, '', ' ');
            $allAmountsSumMoney = number_format($allAmountsSum, 2, ',', ' ');

            JournalEventServices::add(JournalEventEnum::AccrualsPeriod, MorphCategoryEnum::App)
                ->row([
                    'type' => JournalTypeEnum::Default->value,
                    'data' => ['info' => "Общая сумма начисления: $allAmountsSumMoney, абонентов: $clientsCount"]
                ])
                ->save();
        });
    }
}
