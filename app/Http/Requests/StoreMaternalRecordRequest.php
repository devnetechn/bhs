<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMaternalRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'last_menstrual_period' => ['required', 'date', 'before_or_equal:today'],
            'gravida'               => ['required', 'integer', 'min:1', 'max:20'],
            'para'                  => ['required', 'integer', 'min:0', 'max:20'],
            'abortion'              => ['nullable', 'integer', 'min:0', 'max:20'],
            'status'                => ['required', 'in:prenatal,delivery,postnatal,completed'],
            'delivery_date'         => ['nullable', 'date'],
            'delivery_type'         => ['nullable', 'string', 'in:normal,cesarean,assisted'],
            'complications'         => ['nullable', 'string', 'max:1000'],
            'notes'                 => ['nullable', 'string', 'max:1000'],
        ];
    }
}
