@extends('layouts.app')

@section('title', 'Medical Record - ' . $record->patient->full_name)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('patients.index') }}">Patients</a></li>
    <li class="breadcrumb-item"><a href="{{ route('patients.show', $record->patient) }}">{{ $record->patient->full_name }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('records.index', $record->patient) }}">Records</a></li>
    <li class="breadcrumb-item active">View Record</li>
@endsection

@section('content')
{{-- Header --}}
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h1 class="h3 mb-1">Medical Record</h1>
        <p class="text-muted mb-0">
            <i class="bi bi-person me-1"></i>{{ $record->patient->full_name }}
            ({{ $record->patient->patient_id_number }})
            <span class="mx-2">|</span>
            <i class="bi bi-calendar me-1"></i>{{ $record->visit_date->format('F d, Y') }}
            <span class="mx-2">|</span>
            @php
                $typeBadges = [
                    'consultation' => 'primary',
                    'follow_up' => 'info',
                    'emergency' => 'danger',
                    'prenatal' => 'success',
                    'immunization' => 'warning',
                    'dental' => 'secondary',
                    'other' => 'dark',
                ];
            @endphp
            <span class="badge bg-{{ $typeBadges[$record->record_type] ?? 'secondary' }}">
                {{ str_replace('_', ' ', ucfirst($record->record_type)) }}
            </span>
        </p>
    </div>
    <div class="btn-group">
        <a href="{{ route('records.edit', $record) }}" class="btn btn-outline-primary">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
        <a href="{{ route('records.print', $record) }}" class="btn btn-outline-secondary" target="_blank">
            <i class="bi bi-printer me-1"></i> Print
        </a>
        <a href="{{ route('records.index', $record->patient) }}" class="btn btn-outline-dark">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        {{-- Visit Information --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bi bi-calendar-event me-2"></i>Visit Information</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong class="text-muted d-block small">Visit Date</strong>
                        {{ $record->visit_date->format('F d, Y') }}
                    </div>
                    <div class="col-md-4">
                        <strong class="text-muted d-block small">Record Type</strong>
                        {{ str_replace('_', ' ', ucfirst($record->record_type)) }}
                    </div>
                    <div class="col-md-4">
                        <strong class="text-muted d-block small">Attending Physician</strong>
                        {{ $record->attendingUser?->name ?? 'N/A' }}
                    </div>
                </div>

                @if($record->appointment)
                    <div class="mb-3">
                        <strong class="text-muted d-block small">Linked Appointment</strong>
                        <a href="{{ route('appointments.show', $record->appointment) }}">
                            {{ $record->appointment->appointment_date->format('M d, Y') }} - {{ $record->appointment->type }}
                        </a>
                    </div>
                @endif

                <div class="mb-3">
                    <strong class="text-muted d-block small">Chief Complaint</strong>
                    <p class="mb-0">{{ $record->chief_complaint }}</p>
                </div>

                @if($record->history_of_present_illness)
                    <div class="mb-0">
                        <strong class="text-muted d-block small">History of Present Illness</strong>
                        <p class="mb-0">{!! nl2br(e($record->history_of_present_illness)) !!}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Physical Examination --}}
        @if($record->physical_examination)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bi bi-search me-2"></i>Physical Examination</h5>
            </div>
            <div class="card-body">
                <p class="mb-0">{!! nl2br(e($record->physical_examination)) !!}</p>
            </div>
        </div>
        @endif

        {{-- Diagnoses --}}
        @if($record->diagnoses->isNotEmpty())
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bi bi-journal-medical me-2"></i>Diagnoses</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Diagnosis</th>
                            <th>ICD Code</th>
                            <th>Type</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($record->diagnoses as $diagnosis)
                        <tr>
                            <td><strong>{{ $diagnosis->diagnosis_name }}</strong></td>
                            <td>
                                @if($diagnosis->icd_code)
                                    <span class="badge bg-light text-dark border">{{ $diagnosis->icd_code }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $diagTypeBadge = match($diagnosis->type) {
                                        'primary' => 'primary',
                                        'secondary' => 'info',
                                        'differential' => 'warning',
                                        default => 'secondary',
                                    };
                                @endphp
                                <span class="badge bg-{{ $diagTypeBadge }}">{{ ucfirst($diagnosis->type) }}</span>
                            </td>
                            <td>{{ $diagnosis->description ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        {{-- Assessment & Plan --}}
        @if($record->assessment || $record->plan)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bi bi-card-checklist me-2"></i>Assessment & Plan</h5>
            </div>
            <div class="card-body">
                @if($record->assessment)
                    <div class="mb-3">
                        <strong class="text-muted d-block small">Assessment</strong>
                        <p class="mb-0">{!! nl2br(e($record->assessment)) !!}</p>
                    </div>
                @endif
                @if($record->plan)
                    <div class="mb-0">
                        <strong class="text-muted d-block small">Plan</strong>
                        <p class="mb-0">{!! nl2br(e($record->plan)) !!}</p>
                    </div>
                @endif
            </div>
        </div>
        @endif

        {{-- Prescriptions --}}
        @if($record->prescriptions->isNotEmpty())
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bi bi-capsule me-2"></i>Prescriptions</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Medication</th>
                            <th>Dosage</th>
                            <th>Frequency</th>
                            <th>Route</th>
                            <th>Duration</th>
                            <th>Qty</th>
                            <th>Instructions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($record->prescriptions as $prescription)
                        <tr>
                            <td><strong>{{ $prescription->medication_name }}</strong></td>
                            <td>{{ $prescription->dosage ?? '-' }}</td>
                            <td>{{ $prescription->frequency ?? '-' }}</td>
                            <td>{{ $prescription->route ? ucfirst($prescription->route) : '-' }}</td>
                            <td>{{ $prescription->duration_days ? $prescription->duration_days . ' days' : '-' }}</td>
                            <td>{{ $prescription->quantity ?? '-' }}</td>
                            <td>{{ $prescription->instructions ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>

    <div class="col-lg-4">
        {{-- Patient Info Sidebar --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bi bi-person me-2"></i>Patient Info</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td class="text-muted">Name</td>
                        <td><strong>{{ $record->patient->full_name }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">ID</td>
                        <td>{{ $record->patient->patient_id_number }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Age</td>
                        <td>{{ $record->patient->age }} years old</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Sex</td>
                        <td>{{ ucfirst($record->patient->sex) }}</td>
                    </tr>
                    @if($record->patient->blood_type)
                    <tr>
                        <td class="text-muted">Blood Type</td>
                        <td><span class="badge bg-danger">{{ $record->patient->blood_type }}</span></td>
                    </tr>
                    @endif
                    @if($record->patient->allergies)
                    <tr>
                        <td class="text-muted">Allergies</td>
                        <td class="text-danger">{{ $record->patient->allergies }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>

        {{-- Vital Signs --}}
        @if($record->vitalSign)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bi bi-heart-pulse me-2"></i>Vital Signs</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    @if($record->vitalSign->temperature)
                    <tr>
                        <td class="text-muted">Temperature</td>
                        <td><strong>{{ $record->vitalSign->temperature }} &deg;C</strong></td>
                    </tr>
                    @endif
                    @if($record->vitalSign->systolic_bp && $record->vitalSign->diastolic_bp)
                    <tr>
                        <td class="text-muted">Blood Pressure</td>
                        <td><strong>{{ $record->vitalSign->systolic_bp }}/{{ $record->vitalSign->diastolic_bp }} mmHg</strong></td>
                    </tr>
                    @endif
                    @if($record->vitalSign->heart_rate)
                    <tr>
                        <td class="text-muted">Heart Rate</td>
                        <td><strong>{{ $record->vitalSign->heart_rate }} bpm</strong></td>
                    </tr>
                    @endif
                    @if($record->vitalSign->respiratory_rate)
                    <tr>
                        <td class="text-muted">Respiratory Rate</td>
                        <td><strong>{{ $record->vitalSign->respiratory_rate }} /min</strong></td>
                    </tr>
                    @endif
                    @if($record->vitalSign->oxygen_saturation)
                    <tr>
                        <td class="text-muted">O2 Saturation</td>
                        <td><strong>{{ $record->vitalSign->oxygen_saturation }}%</strong></td>
                    </tr>
                    @endif
                    @if($record->vitalSign->weight_kg)
                    <tr>
                        <td class="text-muted">Weight</td>
                        <td><strong>{{ $record->vitalSign->weight_kg }} kg</strong></td>
                    </tr>
                    @endif
                    @if($record->vitalSign->height_cm)
                    <tr>
                        <td class="text-muted">Height</td>
                        <td><strong>{{ $record->vitalSign->height_cm }} cm</strong></td>
                    </tr>
                    @endif
                    @if($record->vitalSign->bmi)
                    <tr>
                        <td class="text-muted">BMI</td>
                        <td><strong>{{ $record->vitalSign->bmi }}</strong></td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
        @endif

        {{-- Record Metadata --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bi bi-info-circle me-2"></i>Record Details</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td class="text-muted">Record ID</td>
                        <td>#{{ $record->id }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Created</td>
                        <td>{{ $record->created_at->format('M d, Y h:i A') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Updated</td>
                        <td>{{ $record->updated_at->format('M d, Y h:i A') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
