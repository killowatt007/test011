<?php

namespace BS\DL\Modules\Client\app\Services;

use App\Facades\Settings;
use BS\DL\Modules\Client\App\Models\Client;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class ClientAccrualService
{
    public static function getSumPeriodAmount(Collection $clients): float
    {
        $totalSum = 0;

        foreach ($clients as $client) {
            $sum = self::getPeriodAmount($client);
            $totalSum += $sum;
        }

        return $totalSum;
    }

    public static function getPeriodAmount(Client $client): float
    {
        $rate_type = Settings::get('rate_invoice_type');
        $sum_type = Settings::get('sum_invoice_type');
        $connection_at = $client->connection_at;

        if ($rate_type == 'quarter') {
            $sum = (float)$client->rate->value * 3;
        }
        else {
            $sum = (float)$client->rate->value;
        }

        if ($sum_type == 'diff') {
            $daysLeft = false;

            if ($connection_at->{self::getDateMethod('isSame')}(Carbon::now())) {
                $daysLeft = ceil($connection_at->diffInDays($connection_at->copy()->{self::getDateMethod('endOf')}(), true));
            }

            if ($daysLeft !== false) {
                $sum = ceil(($sum / now()->{self::getDateMethod('daysIn')}) * $daysLeft);
            }
        }

        return $sum;
    }

    public static function getCurrentPeriodDate($type = null): array|string
    {
        $period = [now()->{self::getDateMethod('startOf')}(), now()->{self::getDateMethod('endOf')}()];

        if ($type == 'month') {
            $type = Settings::get('rate_invoice_type');

            $result = Str::title($period[0]->translatedFormat('F'));
            if ($type == 'quarter') {
                $result .= '-'. Str::title($period[1]->translatedFormat('F'));
            }
        }
        else {
            $result = $period;
        }

        return $result;
    }

    public static function getDateMethod($key): string
    {
        $rate_type = Settings::get('rate_invoice_type');
        $methods = [
            'isSame' => $rate_type == 'quarter' ? 'isSameQuarter' : 'isSameMonth',
            'startOf' => $rate_type == 'quarter' ? 'startOfQuarter' : 'startOfMonth',
            'endOf' => $rate_type == 'quarter' ? 'endOfQuarter' : 'endOfMonth',
            'daysIn' => $rate_type == 'quarter' ? 'daysInQuarter' : 'daysInMonth'
        ];

        return $methods[$key];
    }
}
