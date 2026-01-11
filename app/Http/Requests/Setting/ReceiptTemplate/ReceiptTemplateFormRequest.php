<?php

namespace App\Http\Requests\Setting\ReceiptTemplate;

use Illuminate\Foundation\Http\FormRequest;

class ReceiptTemplateFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'                  => 'required',
//            'data'                  => 'required'
        ];
    }
}
