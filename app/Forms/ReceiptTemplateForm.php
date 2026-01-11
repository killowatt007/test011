<?php

namespace App\Forms;

use App\Models\ReceiptTemplate;
use BS\DL\Modules\Client\app\Services\ClientAccrualService;
use BS\Modules\Core\app\Forms\BaseForm;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ReceiptTemplateForm extends BaseForm
{
    protected string $model = ReceiptTemplate::class;

    protected function default(): void
    {
    }

    protected function data(ReceiptTemplate $item): void
    {
        $text = 'ST00012|Sum=100|PersAcc=111222333|Name=ИП Тетерин Олег Маркович - за домофон г. Симферополь|PayeeINN=920353654830|PersonalAcc=40802810312280023699|BIC=043510107|KPP=|ORG_ID=11174418';
        $qr = QrCode::encoding('UTF-8')->size(150)->generate($text);

        $itemData = [
            'id' => 1,
            'account_number' => '111222333',
            'address' => 'Район, Улица 1, под 1, кв ',
            'fio' => 'Фамилия Имя Отчество',
            'qr' => $qr,
            'sums' => [
                'debt_previous_periods' => 0,
                'overpayment' => 0,
                'accruals_last_period' => 0,
                'to_paid' => 100
            ]
        ];

        $styles = view('client.receipt.style', [])->render();
        $template = view('client.receipt.template', [
            'item' => $itemData,
            'fieldsGroupData' => collect(),
            'dates' => [
                'full' => now()->format('d.m.Y'),
                'year' => now()->format('Y'),
                'period' => ClientAccrualService::getCurrentPeriodDate('month')
            ]
        ])->render();

        $this
            ->merge('values', [
                'id' => $item->id,
                'name' => $item->name,
                'data' => $item->data
            ])
            ->add('template', $template)
            ->add('styles', $styles);
    }
}
