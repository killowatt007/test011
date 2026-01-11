<?php

namespace BS\DL\Modules\Client\App\Http\Controllers;

use App\Enums\ModelEnum;
use BS\DL\Modules\Accrual\App\Models\Accrual;
use BS\DL\Modules\Client\app\Enums\ClientTagEnum;
use BS\DL\Modules\Client\App\Models\Client;
use BS\DL\Modules\Note\App\Enums\NoteTypeEnum;
use BS\DL\Modules\Note\App\Models\Note;
use BS\DL\Modules\Payment\App\Models\Payment;
use BS\Modules\Core\App\Controllers\Controller;
use Illuminate\Support\Str;
use Inertia\Response;

class ClientInfoController extends Controller
{
    public function index(int $client_id): Response
    {
        $client = Client::query()
            ->with(['building', 'rate'])
            ->find($client_id);

        $accruals = Accrual::query()
            ->where('client_id', $client_id)
            ->orderByDesc('id')
            ->get();

        $payments = Payment::query()
            ->where('client_id', $client_id)
            ->orderByDesc('id')
            ->get();

        $clientData = collect([
            'id' => $client->id,
            'account_number' => $client->account_number,
            'fio' => $client->fio,
            'balance' => $client->balance,
            'rate' => $client->rate->name,
            'phone' => $client->phone,
            'address' => $client->address,
            'financeTotal' => [
                'accrual' => $accruals->sum('amount'),
                'payment' => $payments->sum('amount')
            ],
            'status_id' => $client->status_id,
            'isDebtPay' => $client->hasTag(ClientTagEnum::DebtPay)
        ]);

        $accrualsData = $accruals->map(fn ($accrual) => [
            'id' => $accrual->id,
            'amount' => $accrual->amount,
            'period' => $this->getPeriodText($accrual->period_from_at, $accrual->period_to_at),
            'accrual_at' => $accrual->accrual_at->toDateTimeString()
        ]);

        $paymentsData = $payments->map(fn ($payment) => [
            'id' => $payment->id,
            'amount' => $payment->amount,
            'method' => $payment->method->name,
            'type' => $payment->type,
            'payment_at' => $payment->payment_at->toDateTimeString()
        ]);

        $warningNote = Note::query()
            ->where('model', ModelEnum::Client->value)
            ->where('model_id', $client_id)
            ->where('type', NoteTypeEnum::Warning->value)
            ->limit(1)
            ->first();

        return $this->inertiaRender('Info/ClientInfo', [
            'client' => $clientData,
            'accruals' => $accrualsData,
            'payments' => $paymentsData,
            'warningNote' => $warningNote ? ['note' => $warningNote->note] : null,
            'openPanel' => [
                'label' => implode(' ', [$client->surname, $client->name])
            ]
        ]);
    }

    private function getPeriodText($from, $to): ?string
    {
        $fromMonth = $from->translatedFormat('F');
        $toMonth = $to->translatedFormat('F');

        $text = Str::title($fromMonth);
        if ($fromMonth != $toMonth) {
            $text .= ' - '. Str::title($toMonth);
        }

        return $text;
    }
}
