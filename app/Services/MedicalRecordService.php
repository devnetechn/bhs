<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\MedicalRecord;
use App\Models\VitalSign;
use Illuminate\Support\Facades\DB;

class MedicalRecordService
{
    /**
     * Create a new medical record with related diagnoses, prescriptions, and vital signs.
     */
    public function createRecord(array $data): MedicalRecord
    {
        return DB::transaction(function () use ($data) {
            $record = MedicalRecord::create($data['record']);

            if (!empty($data['diagnoses'])) {
                foreach ($data['diagnoses'] as $diagnosis) {
                    if (!empty($diagnosis['diagnosis_name'])) {
                        $record->diagnoses()->create($diagnosis);
                    }
                }
            }

            if (!empty($data['prescriptions'])) {
                foreach ($data['prescriptions'] as $prescription) {
                    if (!empty($prescription['medication_name'])) {
                        $record->prescriptions()->create($prescription);
                    }
                }
            }

            if (!empty($data['vital_signs']) && !empty(array_filter($data['vital_signs']))) {
                VitalSign::create(array_merge($data['vital_signs'], [
                    'patient_id' => $record->patient_id,
                    'medical_record_id' => $record->id,
                    'recorded_by' => auth()->id(),
                    'recorded_at' => now(),
                ]));
            }

            if ($record->appointment_id) {
                Appointment::where('id', $record->appointment_id)->update(['status' => 'completed']);
            }

            return $record->load(['diagnoses', 'prescriptions', 'vitalSign']);
        });
    }

    /**
     * Update an existing medical record and its related diagnoses and prescriptions.
     */
    public function updateRecord(MedicalRecord $record, array $data): MedicalRecord
    {
        return DB::transaction(function () use ($record, $data) {
            $record->update($data['record']);

            $record->diagnoses()->delete();
            if (!empty($data['diagnoses'])) {
                foreach ($data['diagnoses'] as $diagnosis) {
                    if (!empty($diagnosis['diagnosis_name'])) {
                        $record->diagnoses()->create($diagnosis);
                    }
                }
            }

            $record->prescriptions()->delete();
            if (!empty($data['prescriptions'])) {
                foreach ($data['prescriptions'] as $prescription) {
                    if (!empty($prescription['medication_name'])) {
                        $record->prescriptions()->create($prescription);
                    }
                }
            }

            return $record->load(['diagnoses', 'prescriptions', 'vitalSign']);
        });
    }
}
