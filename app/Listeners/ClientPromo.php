<?php

namespace App\Listeners;

use App\Models\Promo;
use BS\DL\Modules\Client\App\Models\Client;
use BS\DL\Modules\Payment\App\Enums\PaymentMethodEnum;
use BS\DL\Modules\Payment\App\Enums\PaymentTypeEnum;
use BS\DL\Modules\Payment\App\Models\Payment;
use BS\Modules\Core\app\Events\ModelChanged;
use Carbon\Carbon;

class ClientPromo
{
    public function handle(ModelChanged $event): void
    {
        $model = $event->model;
        $modelName = class_basename($model);

        if ($modelName == 'Payment' && $event->event == 'saved' && !$event->exists)
        {
            if (PaymentTypeEnum::from($model->type) == PaymentTypeEnum::Client)
            {
                $client = Client::query()->find($event->model->client_id);

                if ($client) {
                    $promos = Promo::query()
                        ->whereDate('starts_at', '<=', now()->toDateString())
                        ->whereDate('expires_at', '>=', now()->toDateString())
                        ->where('is_active', 1)
                        ->whereHas('items', fn ($q) =>
                            $q->where('rate_id', $client->rate_id)
                                ->where('required_payment', '=', $model->amount)
                        )
                        ->with(['items' => fn ($q) =>
                            $q->where('rate_id', $client->rate_id)
                        ])
                        ->get();

                    foreach ($promos as $promo) {
                        (new Payment([
                            'client_id' => $client->id,
                            'amount' => $promo->items->first()->promo_amount,
                            'payment_at' => Carbon::now(),
                            'method_id' => PaymentMethodEnum::Office->value,
                            'type' => PaymentTypeEnum::Promo->value
                        ]))->save();
                    }
                }
            }
        }
    }
}
