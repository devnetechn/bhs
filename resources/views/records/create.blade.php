@extends('layouts.app')

@section('title', 'New Medical Record')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('patients.index') }}">Patients</a></li>
    <li class="breadcrumb-item"><a href="{{ route('patients.show', $patient) }}">{{ $patient->full_name }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('records.index', $patient) }}">Records</a></li>
    <li class="breadcrumb-item active">New Record</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">New Medical Record</h1>
        <p class="text-muted mb-0">
            Patient: <strong>{{ $patient->full_name }}</strong> ({{ $patient->patient_id_number }})
            @if($appointment)
                <span class="mx-2">|</span>
                Appointment: <strong>{{ $appointment->appointment_date->format('M d, Y') }}</strong>
            @endif
        </p>
    </div>
</div>

<form action="{{ route('records.store', $patient) }}" method="POST">
    @csrf

    @if($appointment)
        <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
    @endif

    {{-- Section 1: Visit Information --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0"><i class="bi bi-calendar-event me-2"></i>Visit Information</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="visit_date" class="form-label">Visit Date <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('visit_date') is-invalid @enderror"
                           id="visit_date" name="visit_date"
                           value="{{ old('visit_date', $appointment?->appointment_date?->format('Y-m-d') ?? date('Y-m-d')) }}">
                    @error('visit_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label for="record_type" class="form-label">Record Type <span class="text-danger">*</span></label>
                    <select class="form-select @error('record_type') is-invalid @enderror"
                            id="record_type" name="record_type">
                        <option value="">Select type...</option>
                        <option value="consultation" {{ old('record_type', $appointment?->type) == 'consultation' ? 'selected' : '' }}>Consultation</option>
                        <option value="follow_up" {{ old('record_type', $appointment?->type) == 'follow_up' ? 'selected' : '' }}>Follow Up</option>
                        <option value="emergency" {{ old('record_type', $appointment?->type) == 'emergency' ? 'selected' : '' }}>Emergency</option>
                        <option value="prenatal" {{ old('record_type', $appointment?->type) == 'prenatal' ? 'selected' : '' }}>Prenatal</option>
                        <option value="immunization" {{ old('record_type', $appointment?->type) == 'immunization' ? 'selected' : '' }}>Immunization</option>
                        <option value="dental" {{ old('record_type', $appointment?->type) == 'dental' ? 'selected' : '' }}>Dental</option>
                        <option value="other" {{ old('record_type', $appointment?->type) == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('record_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <label for="chief_complaint" class="form-label">Chief Complaint <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('chief_complaint') is-invalid @enderror"
                              id="chief_complaint" name="chief_complaint" rows="2"
                              placeholder="Patient's primary complaint...">{{ old('chief_complaint', $appointment?->reason) }}</textarea>
                    @error('chief_complaint')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <label for="history_of_present_illness" class="form-label">History of Present Illness</label>
                    <textarea class="form-control @error('history_of_present_illness') is-invalid @enderror"
                              id="history_of_present_illness" name="history_of_present_illness" rows="3"
                              placeholder="Onset, duration, severity, associated symptoms...">{{ old('history_of_present_illness') }}</textarea>
                    @error('history_of_present_illness')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    {{-- Section 2: Vital Signs --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0"><i class="bi bi-heart-pulse me-2"></i>Vital Signs</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="temperature" class="form-label">Temperature (C)</label>
                    <input type="number" step="0.1" class="form-control @error('vital_signs.temperature') is-invalid @enderror"
                           id="temperature" name="vital_signs[temperature]"
                           value="{{ old('vital_signs.temperature') }}" placeholder="36.5">
                    @error('vital_signs.temperature')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3">
                    <label for="systolic_bp" class="form-label">Systolic BP (mmHg)</label>
                    <input type="number" class="form-control @error('vital_signs.systolic_bp') is-invalid @enderror"
                           id="systolic_bp" name="vital_signs[systolic_bp]"
                           value="{{ old('vital_signs.systolic_bp') }}" placeholder="120">
                    @error('vital_signs.systolic_bp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3">
                    <label for="diastolic_bp" class="form-label">Diastolic BP (mmHg)</label>
                    <input type="number" class="form-control @error('vital_signs.diastolic_bp') is-invalid @enderror"
                           id="diastolic_bp" name="vital_signs[diastolic_bp]"
                           value="{{ old('vital_signs.diastolic_bp') }}" placeholder="80">
                    @error('vital_signs.diastolic_bp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3">
                    <label for="heart_rate" class="form-label">Heart Rate (bpm)</label>
                    <input type="number" class="form-control @error('vital_signs.heart_rate') is-invalid @enderror"
                           id="heart_rate" name="vital_signs[heart_rate]"
                           value="{{ old('vital_signs.heart_rate') }}" placeholder="72">
                    @error('vital_signs.heart_rate')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3">
                    <label for="respiratory_rate" class="form-label">Respiratory Rate (/min)</label>
                    <input type="number" class="form-control @error('vital_signs.respiratory_rate') is-invalid @enderror"
                           id="respiratory_rate" name="vital_signs[respiratory_rate]"
                           value="{{ old('vital_signs.respiratory_rate') }}" placeholder="18">
                    @error('vital_signs.respiratory_rate')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3">
                    <label for="oxygen_saturation" class="form-label">O2 Saturation (%)</label>
                    <input type="number" step="0.1" class="form-control @error('vital_signs.oxygen_saturation') is-invalid @enderror"
                           id="oxygen_saturation" name="vital_signs[oxygen_saturation]"
                           value="{{ old('vital_signs.oxygen_saturation') }}" placeholder="98">
                    @error('vital_signs.oxygen_saturation')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3">
                    <label for="weight_kg" class="form-label">Weight (kg)</label>
                    <input type="number" step="0.01" class="form-control @error('vital_signs.weight_kg') is-invalid @enderror"
                           id="weight_kg" name="vital_signs[weight_kg]"
                           value="{{ old('vital_signs.weight_kg') }}" placeholder="65.0">
                    @error('vital_signs.weight_kg')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3">
                    <label for="height_cm" class="form-label">Height (cm)</label>
                    <input type="number" step="0.01" class="form-control @error('vital_signs.height_cm') is-invalid @enderror"
                           id="height_cm" name="vital_signs[height_cm]"
                           value="{{ old('vital_signs.height_cm') }}" placeholder="165.0">
                    @error('vital_signs.height_cm')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    {{-- Section 3: Physical Examination --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0"><i class="bi bi-search me-2"></i>Physical Examination</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-12">
                    <label for="physical_examination" class="form-label">Physical Examination Findings</label>
                    <textarea class="form-control @error('physical_examination') is-invalid @enderror"
                              id="physical_examination" name="physical_examination" rows="4"
                              placeholder="General appearance, HEENT, cardiovascular, respiratory, abdomen, extremities...">{{ old('physical_examination') }}</textarea>
                    @error('physical_examination')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    {{-- Section 4: Diagnoses --}}
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="bi bi-journal-medical me-2"></i>Diagnoses</h5>
            <button type="button" class="btn btn-sm btn-outline-primary" id="addDiagnosis">
                <i class="bi bi-plus-lg me-1"></i> Add Diagnosis
            </button>
        </div>
        <div class="card-body">
            <div id="diagnosesContainer">
                <div class="diagnosis-row mb-3 border rounded p-3" data-index="0">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong class="text-muted">Diagnosis #1</strong>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-diagnosis" style="display: none;">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Diagnosis Name</label>
                            <input type="text" class="form-control" name="diagnoses[0][diagnosis_name]"
                                   value="{{ old('diagnoses.0.diagnosis_name') }}" placeholder="e.g., Acute Upper Respiratory Infection">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">ICD Code</label>
                            <input type="text" class="form-control" name="diagnoses[0][icd_code]"
                                   value="{{ old('diagnoses.0.icd_code') }}" placeholder="e.g., J06.9">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Type</label>
                            <select class="form-select" name="diagnoses[0][type]">
                                <option value="primary" {{ old('diagnoses.0.type') == 'primary' ? 'selected' : '' }}>Primary</option>
                                <option value="secondary" {{ old('diagnoses.0.type') == 'secondary' ? 'selected' : '' }}>Secondary</option>
                                <option value="differential" {{ old('diagnoses.0.type') == 'differential' ? 'selected' : '' }}>Differential</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Description</label>
                            <input type="text" class="form-control" name="diagnoses[0][description]"
                                   value="{{ old('diagnoses.0.description') }}" placeholder="Additional notes...">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Section 5: Assessment & Plan --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0"><i class="bi bi-card-checklist me-2"></i>Assessment & Plan</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-12">
                    <label for="assessment" class="form-label">Assessment</label>
                    <textarea class="form-control @error('assessment') is-invalid @enderror"
                              id="assessment" name="assessment" rows="3"
                              placeholder="Clinical assessment and interpretation of findings...">{{ old('assessment') }}</textarea>
                    @error('assessment')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <label for="plan" class="form-label">Plan</label>
                    <textarea class="form-control @error('plan') is-invalid @enderror"
                              id="plan" name="plan" rows="3"
                              placeholder="Treatment plan, follow-up instructions, referrals...">{{ old('plan') }}</textarea>
                    @error('plan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    {{-- Section 6: Prescriptions --}}
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="bi bi-capsule me-2"></i>Prescriptions</h5>
            <button type="button" class="btn btn-sm btn-outline-primary" id="addPrescription">
                <i class="bi bi-plus-lg me-1"></i> Add Prescription
            </button>
        </div>
        <div class="card-body">
            <div id="prescriptionsContainer">
                <div class="prescription-row mb-3 border rounded p-3" data-index="0">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong class="text-muted">Prescription #1</strong>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-prescription" style="display: none;">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Medication Name</label>
                            <input type="text" class="form-control" name="prescriptions[0][medication_name]"
                                   value="{{ old('prescriptions.0.medication_name') }}" placeholder="e.g., Amoxicillin">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Dosage</label>
                            <input type="text" class="form-control" name="prescriptions[0][dosage]"
                                   value="{{ old('prescriptions.0.dosage') }}" placeholder="e.g., 500mg">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Frequency</label>
                            <input type="text" class="form-control" name="prescriptions[0][frequency]"
                                   value="{{ old('prescriptions.0.frequency') }}" placeholder="e.g., TID">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Route</label>
                            <select class="form-select" name="prescriptions[0][route]">
                                <option value="">Select...</option>
                                <option value="oral" {{ old('prescriptions.0.route') == 'oral' ? 'selected' : '' }}>Oral</option>
                                <option value="topical" {{ old('prescriptions.0.route') == 'topical' ? 'selected' : '' }}>Topical</option>
                                <option value="intravenous" {{ old('prescriptions.0.route') == 'intravenous' ? 'selected' : '' }}>IV</option>
                                <option value="intramuscular" {{ old('prescriptions.0.route') == 'intramuscular' ? 'selected' : '' }}>IM</option>
                                <option value="subcutaneous" {{ old('prescriptions.0.route') == 'subcutaneous' ? 'selected' : '' }}>SC</option>
                                <option value="inhalation" {{ old('prescriptions.0.route') == 'inhalation' ? 'selected' : '' }}>Inhalation</option>
                            </select>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">Days</label>
                            <input type="number" class="form-control" name="prescriptions[0][duration_days]"
                                   value="{{ old('prescriptions.0.duration_days') }}" placeholder="7" min="1">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Quantity</label>
                            <input type="number" class="form-control" name="prescriptions[0][quantity]"
                                   value="{{ old('prescriptions.0.quantity') }}" placeholder="21" min="1">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Instructions</label>
                            <input type="text" class="form-control" name="prescriptions[0][instructions]"
                                   value="{{ old('prescriptions.0.instructions') }}" placeholder="e.g., Take after meals">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Form Actions --}}
    <div class="d-flex justify-content-end gap-2 mb-4">
        <a href="{{ route('records.index', $patient) }}" class="btn btn-secondary">
            <i class="bi bi-x-lg me-1"></i> Cancel
        </a>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg me-1"></i> Save Medical Record
        </button>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    let diagnosisIndex = 1;
    let prescriptionIndex = 1;

    // Add Diagnosis Row
    document.getElementById('addDiagnosis').addEventListener('click', function () {
        const container = document.getElementById('diagnosesContainer');
        const html = `
            <div class="diagnosis-row mb-3 border rounded p-3" data-index="${diagnosisIndex}">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <strong class="text-muted">Diagnosis #${diagnosisIndex + 1}</strong>
                    <button type="button" class="btn btn-sm btn-outline-danger remove-diagnosis">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Diagnosis Name</label>
                        <input type="text" class="form-control" name="diagnoses[${diagnosisIndex}][diagnosis_name]" placeholder="e.g., Acute Upper Respiratory Infection">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">ICD Code</label>
                        <input type="text" class="form-control" name="diagnoses[${diagnosisIndex}][icd_code]" placeholder="e.g., J06.9">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Type</label>
                        <select class="form-select" name="diagnoses[${diagnosisIndex}][type]">
                            <option value="primary">Primary</option>
                            <option value="secondary">Secondary</option>
                            <option value="differential">Differential</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Description</label>
                        <input type="text" class="form-control" name="diagnoses[${diagnosisIndex}][description]" placeholder="Additional notes...">
                    </div>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        diagnosisIndex++;
        updateRemoveButtons();
    });

    // Add Prescription Row
    document.getElementById('addPrescription').addEventListener('click', function () {
        const container = document.getElementById('prescriptionsContainer');
        const html = `
            <div class="prescription-row mb-3 border rounded p-3" data-index="${prescriptionIndex}">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <strong class="text-muted">Prescription #${prescriptionIndex + 1}</strong>
                    <button type="button" class="btn btn-sm btn-outline-danger remove-prescription">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Medication Name</label>
                        <input type="text" class="form-control" name="prescriptions[${prescriptionIndex}][medication_name]" placeholder="e.g., Amoxicillin">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Dosage</label>
                        <input type="text" class="form-control" name="prescriptions[${prescriptionIndex}][dosage]" placeholder="e.g., 500mg">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Frequency</label>
                        <input type="text" class="form-control" name="prescriptions[${prescriptionIndex}][frequency]" placeholder="e.g., TID">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Route</label>
                        <select class="form-select" name="prescriptions[${prescriptionIndex}][route]">
                            <option value="">Select...</option>
                            <option value="oral">Oral</option>
                            <option value="topical">Topical</option>
                            <option value="intravenous">IV</option>
                            <option value="intramuscular">IM</option>
                            <option value="subcutaneous">SC</option>
                            <option value="inhalation">Inhalation</option>
                        </select>
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">Days</label>
                        <input type="number" class="form-control" name="prescriptions[${prescriptionIndex}][duration_days]" placeholder="7" min="1">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Quantity</label>
                        <input type="number" class="form-control" name="prescriptions[${prescriptionIndex}][quantity]" placeholder="21" min="1">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Instructions</label>
                        <input type="text" class="form-control" name="prescriptions[${prescriptionIndex}][instructions]" placeholder="e.g., Take after meals">
                    </div>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        prescriptionIndex++;
        updateRemoveButtons();
    });

    // Remove rows using event delegation
    document.addEventListener('click', function (e) {
        const removeBtn = e.target.closest('.remove-diagnosis');
        if (removeBtn) {
            removeBtn.closest('.diagnosis-row').remove();
            updateRemoveButtons();
        }

        const removePrescBtn = e.target.closest('.remove-prescription');
        if (removePrescBtn) {
            removePrescBtn.closest('.prescription-row').remove();
            updateRemoveButtons();
        }
    });

    function updateRemoveButtons() {
        const diagnosisRows = document.querySelectorAll('.diagnosis-row');
        diagnosisRows.forEach(function (row) {
            const btn = row.querySelector('.remove-diagnosis');
            if (btn) {
                btn.style.display = diagnosisRows.length > 1 ? 'inline-block' : 'none';
            }
        });

        const prescriptionRows = document.querySelectorAll('.prescription-row');
        prescriptionRows.forEach(function (row) {
            const btn = row.querySelector('.remove-prescription');
            if (btn) {
                btn.style.display = prescriptionRows.length > 1 ? 'inline-block' : 'none';
            }
        });
    }
});
</script>
@endpush
