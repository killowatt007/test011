<?php

namespace App\Imports;

use BS\DL\Modules\Accrual\App\Models\Accrual;
use BS\DL\Modules\Building\App\Models\Building;
use BS\DL\Modules\Client\App\Models\Client;
use BS\DL\Modules\Core\App\Enums\StatusEnum;
use BS\DL\Modules\Note\App\Models\Note;
use BS\DL\Modules\Payment\App\Enums\PaymentMethodEnum;
use BS\DL\Modules\Payment\App\Enums\PaymentTypeEnum;
use BS\DL\Modules\Payment\App\Models\Payment;
use BS\DL\Modules\Settings\Catalog\Rate\App\Models\Rate;
use BS\DL\Modules\Settings\Catalog\Street\App\Models\Street;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class DataImport implements ToCollection
{
    public function startRow(): int
    {
        return 4;
    }

    public function collection(Collection $collection)
    {
        foreach ($collection as $i => $row) {
            if ($i > 2) {
                $arr = $row->toArray();

                $account_number = trim($arr[0]);
                $fio = trim($arr[1]);
                $street = trim($arr[2]);
                $house_number = trim($arr[3]);
                $flat_number = trim($arr[4]);
                $phone = trim($arr[6]);
                $note = trim($arr[7]);
                $rate = (int)$arr[8];
                $statusId = (int)$arr[9] ? StatusEnum::Enabled->value : StatusEnum::Disabled->value;
                $balance = (int)$arr[16];

                $fioArr = explode(" ", $fio);
                $name = isset($fioArr[1]) ? $fioArr[1] : 'неизвестно';
                $surname = isset($fioArr[0]) ? $fioArr[0] : '';
                $patronymic = isset($fioArr[2]) ? $fioArr[2] : '';


                $building_id = $this->addBuilding($street, $house_number);
                $rate_id = $this->addRate($rate);

                $client = new Client([
                    'account_number' => $account_number,
                    'name' => $name,
                    'surname' => $surname,
                    'patronymic' => $patronymic,
                    'flat_number' => $flat_number,
                    'phone' => $phone,
                    'building_id' => $building_id,
                    'rate_id' => $rate_id,
                    'status_id' => $statusId,
                    'connection_at' => now()
                ]);

                $client->save();

                $this->addNote($note, $client->id);

                if ($balance) {
                    if ($balance > 0) {
                        $this->addPayment($balance, $client->id);
                    }
                    else {
                        $this->addAccrual(abs($balance), $client->id);
                    }
                }
            }
        }
    }

    private function addBuilding($street, $house_number)
    {
        $street_id = $this->addStreet($street);

        $row = Building::query()
            ->where('street_id', $street_id)
            ->where('house_number', $house_number)
            ->first();

        if (!$row) {
            $row = new Building([
                'district_id' => 1,
                'street_id' => $street_id,
                'house_number' => $house_number
            ]);
            $row->save();

            $id = $row->id;
        }
        else {
            $id = $row->id;
        }

        return $id;
    }

    private function addStreet($name)
    {
        $row = Street::query()
            ->where('name', $name)
            ->first();

        if (!$row) {
            $row = new Street([
                'name' => $name,
                'district_id' => 1
            ]);
            $row->save();

            $id = $row->id;
        }
        else {
            $id = $row->id;
        }

        return $id;
    }

    private function addRate($rate)
    {
        $row = Rate::query()
            ->where('value', $rate)
            ->first();

        if (!$row) {
            $row = new Rate([
                'name' => $rate,
                'value' => $rate
            ]);
            $row->save();

            $id = $row->id;
        }
        else {
            $id = $row->id;
        }

        return $id;
    }

    private function addNote($note, $client_id): void
    {
        (new Note([
            'model' => 'client',
            'model_id' => $client_id,
            'note' => $note,
            'user_id' => 3
        ]))->save();
    }

    private function addAccrual($amount, $client_id): void
    {
        (new Accrual([
            'amount' => $amount,
            'client_id' => $client_id,
            'accrual_at' => now(),
            'period_from_at' => now(),
            'period_to_at' => now()
        ]))->save();
    }

    private function addPayment($amount, $client_id): void
    {
        (new Payment([
            'amount' => $amount,
            'client_id' => $client_id,
            'method_id' => PaymentMethodEnum::Office->value,
            'type' => PaymentTypeEnum::Client->value,
            'payment_at' => now()
        ]))->save();
    }
}
