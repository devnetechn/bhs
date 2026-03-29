@extends('layouts.app')

@section('title', 'Edit Medical Record')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('patients.index') }}">Patients</a></li>
    <li class="breadcrumb-item"><a href="{{ route('patients.show', $record->patient) }}">{{ $record->patient->full_name }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('records.index', $record->patient) }}">Records</a></li>
    <li class="breadcrumb-item active">Edit Record</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Edit Medical Record</h1>
        <p class="text-muted mb-0">
            Patient: <strong>{{ $record->patient->full_name }}</strong> ({{ $record->patient->patient_id_number }})
            <span class="mx-2">|</span>
            Record #{{ $record->id }}
        </p>
    </div>
</div>

<form action="{{ route('records.update', $record) }}" method="POST">
    @csrf
    @method('PUT')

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
                           value="{{ old('visit_date', $record->visit_date->format('Y-m-d')) }}">
                    @error('visit_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label for="record_type" class="form-label">Record Type <span class="text-danger">*</span></label>
                    <select class="form-select @error('record_type') is-invalid @enderror"
                            id="record_type" name="record_type">
                        <option value="">Select type...</option>
                        @foreach(['consultation', 'follow_up', 'emergency', 'prenatal', 'immunization', 'dental', 'other'] as $type)
                            <option value="{{ $type }}" {{ old('record_type', $record->record_type) == $type ? 'selected' : '' }}>
                                {{ str_replace('_', ' ', ucfirst($type)) }}
                            </option>
                        @endforeach
                    </select>
                    @error('record_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <label for="chief_complaint" class="form-label">Chief Complaint <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('chief_complaint') is-invalid @enderror"
                              id="chief_complaint" name="chief_complaint" rows="2">{{ old('chief_complaint', $record->chief_complaint) }}</textarea>
                    @error('chief_complaint')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <label for="history_of_present_illness" class="form-label">History of Present Illness</label>
                    <textarea class="form-control @error('history_of_present_illness') is-invalid @enderror"
                              id="history_of_present_illness" name="history_of_present_illness" rows="3">{{ old('history_of_present_illness', $record->history_of_present_illness) }}</textarea>
                    @error('history_of_present_illness')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    {{-- Section 2: Physical Examination --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0"><i class="bi bi-search me-2"></i>Physical Examination</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-12">
                    <label for="physical_examination" class="form-label">Physical Examination Findings</label>
                    <textarea class="form-control @error('physical_examination') is-invalid @enderror"
                              id="physical_examination" name="physical_examination" rows="4">{{ old('physical_examination', $record->physical_examination) }}</textarea>
                    @error('physical_examination')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    {{-- Section 3: Diagnoses --}}
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="bi bi-journal-medical me-2"></i>Diagnoses</h5>
            <button type="button" class="btn btn-sm btn-outline-primary" id="addDiagnosis">
                <i class="bi bi-plus-lg me-1"></i> Add Diagnosis
            </button>
        </div>
        <div class="card-body">
            <div id="diagnosesContainer">
                @php
                    $diagnoses = old('diagnoses', $record->diagnoses->toArray());
                @endphp
                @forelse($diagnoses as $index => $diagnosis)
                <div class="diagnosis-row mb-3 border rounded p-3" data-index="{{ $index }}">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong class="text-muted">Diagnosis #{{ $index + 1 }}</strong>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-diagnosis"
                                style="{{ count($diagnoses) <= 1 ? 'display: none;' : '' }}">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Diagnosis Name</label>
                            <input type="text" class="form-control" name="diagnoses[{{ $index }}][diagnosis_name]"
                                   value="{{ $diagnosis['diagnosis_name'] ?? '' }}" placeholder="e.g., Acute Upper Respiratory Infection">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">ICD Code</label>
                            <input type="text" class="form-control" name="diagnoses[{{ $index }}][icd_code]"
                                   value="{{ $diagnosis['icd_code'] ?? '' }}" placeholder="e.g., J06.9">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Type</label>
                            <select class="form-select" name="diagnoses[{{ $index }}][type]">
                                <option value="primary" {{ ($diagnosis['type'] ?? '') == 'primary' ? 'selected' : '' }}>Primary</option>
                                <option value="secondary" {{ ($diagnosis['type'] ?? '') == 'secondary' ? 'selected' : '' }}>Secondary</option>
                                <option value="differential" {{ ($diagnosis['type'] ?? '') == 'differential' ? 'selected' : '' }}>Differential</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Description</label>
                            <input type="text" class="form-control" name="diagnoses[{{ $index }}][description]"
                                   value="{{ $diagnosis['description'] ?? '' }}" placeholder="Additional notes...">
                        </div>
                    </div>
                </div>
                @empty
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
                            <input type="text" class="form-control" name="diagnoses[0][diagnosis_name]" placeholder="e.g., Acute Upper Respiratory Infection">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">ICD Code</label>
                            <input type="text" class="form-control" name="diagnoses[0][icd_code]" placeholder="e.g., J06.9">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Type</label>
                            <select class="form-select" name="diagnoses[0][type]">
                                <option value="primary">Primary</option>
                                <option value="secondary">Secondary</option>
                                <option value="differential">Differential</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Description</label>
                            <input type="text" class="form-control" name="diagnoses[0][description]" placeholder="Additional notes...">
                        </div>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Section 4: Assessment & Plan --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0"><i class="bi bi-card-checklist me-2"></i>Assessment & Plan</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-12">
                    <label for="assessment" class="form-label">Assessment</label>
                    <textarea class="form-control @error('assessment') is-invalid @enderror"
                              id="assessment" name="assessment" rows="3">{{ old('assessment', $record->assessment) }}</textarea>
                    @error('assessment')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <label for="plan" class="form-label">Plan</label>
                    <textarea class="form-control @error('plan') is-invalid @enderror"
                              id="plan" name="plan" rows="3">{{ old('plan', $record->plan) }}</textarea>
                    @error('plan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    {{-- Section 5: Prescriptions --}}
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="bi bi-capsule me-2"></i>Prescriptions</h5>
            <button type="button" class="btn btn-sm btn-outline-primary" id="addPrescription">
                <i class="bi bi-plus-lg me-1"></i> Add Prescription
            </button>
        </div>
        <div class="card-body">
            <div id="prescriptionsContainer">
                @php
                    $prescriptions = old('prescriptions', $record->prescriptions->toArray());
                @endphp
                @forelse($prescriptions as $index => $prescription)
                <div class="prescription-row mb-3 border rounded p-3" data-index="{{ $index }}">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong class="text-muted">Prescription #{{ $index + 1 }}</strong>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-prescription"
                                style="{{ count($prescriptions) <= 1 ? 'display: none;' : '' }}">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Medication Name</label>
                            <input type="text" class="form-control" name="prescriptions[{{ $index }}][medication_name]"
                                   value="{{ $prescription['medication_name'] ?? '' }}" placeholder="e.g., Amoxicillin">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Dosage</label>
                            <input type="text" class="form-control" name="prescriptions[{{ $index }}][dosage]"
                                   value="{{ $prescription['dosage'] ?? '' }}" placeholder="e.g., 500mg">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Frequency</label>
                            <input type="text" class="form-control" name="prescriptions[{{ $index }}][frequency]"
                                   value="{{ $prescription['frequency'] ?? '' }}" placeholder="e.g., TID">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Route</label>
                            <select class="form-select" name="prescriptions[{{ $index }}][route]">
                                <option value="">Select...</option>
                                @foreach(['oral', 'topical', 'intravenous', 'intramuscular', 'subcutaneous', 'inhalation'] as $route)
                                    <option value="{{ $route }}" {{ ($prescription['route'] ?? '') == $route ? 'selected' : '' }}>
                                        {{ ucfirst($route) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">Days</label>
                            <input type="number" class="form-control" name="prescriptions[{{ $index }}][duration_days]"
                                   value="{{ $prescription['duration_days'] ?? '' }}" min="1">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Quantity</label>
                            <input type="number" class="form-control" name="prescriptions[{{ $index }}][quantity]"
                                   value="{{ $prescription['quantity'] ?? '' }}" min="1">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Instructions</label>
                            <input type="text" class="form-control" name="prescriptions[{{ $index }}][instructions]"
                                   value="{{ $prescription['instructions'] ?? '' }}" placeholder="e.g., Take after meals">
                        </div>
                    </div>
                </div>
                @empty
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
                            <input type="text" class="form-control" name="prescriptions[0][medication_name]" placeholder="e.g., Amoxicillin">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Dosage</label>
                            <input type="text" class="form-control" name="prescriptions[0][dosage]" placeholder="e.g., 500mg">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Frequency</label>
                            <input type="text" class="form-control" name="prescriptions[0][frequency]" placeholder="e.g., TID">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Route</label>
                            <select class="form-select" name="prescriptions[0][route]">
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
                            <input type="number" class="form-control" name="prescriptions[0][duration_days]" min="1">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Quantity</label>
                            <input type="number" class="form-control" name="prescriptions[0][quantity]" min="1">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Instructions</label>
                            <input type="text" class="form-control" name="prescriptions[0][instructions]" placeholder="e.g., Take after meals">
                        </div>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Form Actions --}}
    <div class="d-flex justify-content-end gap-2 mb-4">
        <a href="{{ route('records.show', $record) }}" class="btn btn-secondary">
            <i class="bi bi-x-lg me-1"></i> Cancel
        </a>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg me-1"></i> Update Medical Record
        </button>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    let diagnosisIndex = {{ count($diagnoses) ?: 1 }};
    let prescriptionIndex = {{ count($prescriptions) ?: 1 }};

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
                        <input type="number" class="form-control" name="prescriptions[${prescriptionIndex}][duration_days]" min="1">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Quantity</label>
                        <input type="number" class="form-control" name="prescriptions[${prescriptionIndex}][quantity]" min="1">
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
