<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'patient_id'       => ['required', 'exists:patients,id'],
            'assigned_to'      => ['nullable', 'exists:users,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'appointment_time' => ['required', 'date_format:H:i'],
            'duration_minutes' => ['nullable', 'integer', 'min:15', 'max:120'],
            'type'             => ['required', 'in:consultation,immunization,prenatal,postnatal,family_planning,dental,laboratory,follow_up,other'],
            'source'           => ['required', 'in:walk_in,sms,online,phone'],
            'reason'           => ['nullable', 'string', 'max:1000'],
            'notes'            => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'patient_id.required'           => 'Please select a patient.',
            'patient_id.exists'             => 'The selected patient does not exist.',
            'appointment_date.after_or_equal' => 'The appointment date must be today or a future date.',
            'appointment_time.date_format'  => 'Please provide a valid time in HH:MM format.',
            'type.in'                       => 'Please select a valid appointment type.',
            'source.in'                     => 'Please select a valid appointment source.',
        ];
    }
}
