<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMedicalRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'visit_date'                    => ['required', 'date', 'before_or_equal:today'],
            'chief_complaint'               => ['required', 'string', 'max:1000'],
            'history_of_present_illness'    => ['nullable', 'string', 'max:5000'],
            'physical_examination'          => ['nullable', 'string', 'max:5000'],
            'assessment'                    => ['nullable', 'string', 'max:5000'],
            'plan'                          => ['nullable', 'string', 'max:5000'],
            'record_type'                   => ['required', 'in:consultation,follow_up,emergency,prenatal,immunization,dental,other'],
            'appointment_id'                => ['nullable', 'exists:appointments,id'],

            // Diagnoses
            'diagnoses'                     => ['nullable', 'array'],
            'diagnoses.*.diagnosis_name'    => ['nullable', 'string', 'max:255'],
            'diagnoses.*.icd_code'          => ['nullable', 'string', 'max:20'],
            'diagnoses.*.type'              => ['nullable', 'in:primary,secondary,differential'],
            'diagnoses.*.description'       => ['nullable', 'string', 'max:1000'],

            // Prescriptions
            'prescriptions'                     => ['nullable', 'array'],
            'prescriptions.*.medication_name'   => ['nullable', 'string', 'max:255'],
            'prescriptions.*.dosage'            => ['nullable', 'string', 'max:100'],
            'prescriptions.*.frequency'         => ['nullable', 'string', 'max:100'],
            'prescriptions.*.route'             => ['nullable', 'string', 'max:50'],
            'prescriptions.*.duration_days'     => ['nullable', 'integer', 'min:1', 'max:365'],
            'prescriptions.*.instructions'      => ['nullable', 'string', 'max:500'],
            'prescriptions.*.quantity'          => ['nullable', 'integer', 'min:1'],

            // Vital Signs
            'vital_signs'                       => ['nullable', 'array'],
            'vital_signs.temperature'           => ['nullable', 'numeric', 'min:30', 'max:45'],
            'vital_signs.systolic_bp'           => ['nullable', 'integer', 'min:50', 'max:300'],
            'vital_signs.diastolic_bp'          => ['nullable', 'integer', 'min:30', 'max:200'],
            'vital_signs.heart_rate'            => ['nullable', 'integer', 'min:20', 'max:250'],
            'vital_signs.respiratory_rate'      => ['nullable', 'integer', 'min:5', 'max:60'],
            'vital_signs.oxygen_saturation'     => ['nullable', 'numeric', 'min:50', 'max:100'],
            'vital_signs.weight_kg'             => ['nullable', 'numeric', 'min:0.5', 'max:500'],
            'vital_signs.height_cm'             => ['nullable', 'numeric', 'min:20', 'max:300'],
        ];
    }

    public function messages(): array
    {
        return [
            'visit_date.before_or_equal'    => 'The visit date cannot be in the future.',
            'chief_complaint.required'      => 'The chief complaint is required.',
            'record_type.required'          => 'Please select a record type.',
            'record_type.in'               => 'The selected record type is invalid.',
        ];
    }
}
