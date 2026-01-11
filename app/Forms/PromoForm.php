<?php

namespace App\Forms;

use App\Models\Promo;
use BS\DL\Modules\Settings\Catalog\Rate\App\Models\Rate;
use BS\Modules\Core\app\Forms\BaseForm;

class PromoForm extends BaseForm
{
    protected string $model = Promo::class;

    protected function default(): void
    {
        $this
            ->add('options', [
                'rates' => Rate::query()->selectRaw('id as value, name as label')->get()
            ]);
    }

    protected function data(Promo $promo): void
    {
        $this
            ->merge('values', [
                'id' => $promo->id,
                'name' => $promo->name,
                'is_active' => $promo->is_active ? 1 : 0,
                'starts_at' => $promo->starts_at,
                'expires_at' => $promo->expires_at,
                'created_at' => $promo->created_at,
                'items' => $promo->items
                    ->keyBy('rate_id')
                    ->map(fn ($item) => [
                        'id' => $item->id,
                        'required_payment' => $item->required_payment,
                        'promo_amount' => $item->promo_amount,
                    ])
            ]);
    }
}
