<?php

namespace BS\DL\Modules\Client\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClientFromRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isStore = $this->routeIs('clients.store');

        return [
            'account_number'    => $isStore ? 'required|unique:clients,account_number,'. $this->route('client_id') : 'nullable',
            'name'              => 'required',
            'building_id'       => 'required',
            'rate_id'           => 'required'
        ];
    }
}
