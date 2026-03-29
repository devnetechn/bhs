<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreImmunizationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'vaccine_name'      => ['required', 'string', 'max:255'],
            'dose_number'       => ['required', 'integer', 'min:1', 'max:10'],
            'date_administered' => ['required', 'date', 'before_or_equal:today'],
            'next_dose_due'     => ['nullable', 'date', 'after:date_administered'],
            'lot_number'        => ['nullable', 'string', 'max:100'],
            'site'              => ['nullable', 'string', 'max:100'],
            'adverse_reactions' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
