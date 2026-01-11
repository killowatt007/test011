<?php

namespace App\Http\Requests\Setting\Directory;

use Illuminate\Foundation\Http\FormRequest;

class PaymentMethodFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'      => 'required'
        ];
    }
}
