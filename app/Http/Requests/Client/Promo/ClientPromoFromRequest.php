<?php

namespace App\Http\Requests\Client\Promo;

use Illuminate\Foundation\Http\FormRequest;

class ClientPromoFromRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'              => 'required',
            'starts_at'         => 'required',
            'expires_at'        => 'required',
            'is_active'         => 'required',
            'items'             => 'required|array'
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $removed = $this->input('removed', []);
            $items   = $this->input('items', []);

            foreach ($items as $index => $item) {
                if (in_array($index, $removed)) {
                    continue;
                }

                if (empty($item['required_payment'])) {
                    $validator->errors()->add("items.$index.required_payment", 'error');
                }

                if (empty($item['promo_amount'])) {
                    $validator->errors()->add("items.$index.promo_amount", 'error');
                }
            }
        });
    }
}
