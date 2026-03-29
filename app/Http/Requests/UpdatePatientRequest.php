<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name'              => ['required', 'string', 'max:100'],
            'middle_name'             => ['nullable', 'string', 'max:100'],
            'last_name'               => ['required', 'string', 'max:100'],
            'date_of_birth'           => ['required', 'date', 'before:today'],
            'sex'                     => ['required', 'in:male,female'],
            'civil_status'            => ['required', 'in:single,married,widowed,separated,divorced'],
            'address'                 => ['required', 'string', 'max:500'],
            'barangay'                => ['required', 'string', 'max:100'],
            'municipality'            => ['required', 'string', 'max:100'],
            'province'                => ['required', 'string', 'max:100'],
            'phone'                   => ['nullable', 'string', 'max:20'],
            'emergency_contact_name'  => ['nullable', 'string', 'max:255'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:20'],
            'blood_type'              => ['nullable', 'in:A+,A-,B+,B-,AB+,AB-,O+,O-'],
            'allergies'               => ['nullable', 'string'],
            'existing_conditions'     => ['nullable', 'string'],
            'philhealth_number'       => ['nullable', 'string', 'max:20'],
        ];
    }
}
