<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVitalSignRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'temperature'       => ['nullable', 'numeric', 'min:30', 'max:45'],
            'systolic_bp'       => ['nullable', 'integer', 'min:50', 'max:300'],
            'diastolic_bp'      => ['nullable', 'integer', 'min:30', 'max:200'],
            'heart_rate'        => ['nullable', 'integer', 'min:20', 'max:250'],
            'respiratory_rate'  => ['nullable', 'integer', 'min:5', 'max:60'],
            'oxygen_saturation' => ['nullable', 'numeric', 'min:50', 'max:100'],
            'weight_kg'         => ['nullable', 'numeric', 'min:0.5', 'max:500'],
            'height_cm'         => ['nullable', 'numeric', 'min:20', 'max:300'],
            'notes'             => ['nullable', 'string', 'max:1000'],
        ];
    }
}
