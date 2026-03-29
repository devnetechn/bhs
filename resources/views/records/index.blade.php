@extends('layouts.app')

@section('title', 'Medical Records - ' . $patient->full_name)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('patients.index') }}">Patients</a></li>
    <li class="breadcrumb-item"><a href="{{ route('patients.show', $patient) }}">{{ $patient->full_name }}</a></li>
    <li class="breadcrumb-item active">Medical Records</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Medical Records</h1>
        <p class="text-muted mb-0">
            <i class="bi bi-person me-1"></i>{{ $patient->full_name }}
            <span class="mx-2">|</span>
            <i class="bi bi-hash me-1"></i>{{ $patient->patient_id_number }}
            <span class="mx-2">|</span>
            <i class="bi bi-calendar me-1"></i>{{ $patient->age }} years old
        </p>
    </div>
    <a href="{{ route('records.create', $patient) }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> New Medical Record
    </a>
</div>

{{-- Visit History Timeline --}}
@forelse($records as $record)
<div class="card mb-3">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
            <div class="d-flex align-items-start">
                <div class="me-3 text-center" style="min-width: 60px;">
                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi bi-clipboard2-pulse text-primary fs-5"></i>
                    </div>
                    <small class="text-muted d-block mt-1">{{ $record->visit_date->format('M d') }}</small>
                    <small class="text-muted d-block">{{ $record->visit_date->format('Y') }}</small>
                </div>
                <div>
                    <h5 class="mb-1">
                        <a href="{{ route('records.show', $record) }}" class="text-decoration-none">
                            {{ $record->chief_complaint }}
                        </a>
                    </h5>
                    <div class="mb-2">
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
                    </div>

                    @if($record->diagnoses->isNotEmpty())
                        <p class="mb-1 small">
                            <strong>Diagnoses:</strong>
                            @foreach($record->diagnoses as $diagnosis)
                                <span class="badge bg-light text-dark border me-1">
                                    {{ $diagnosis->diagnosis_name }}
                                    @if($diagnosis->icd_code)
                                        <small class="text-muted">({{ $diagnosis->icd_code }})</small>
                                    @endif
                                </span>
                            @endforeach
                        </p>
                    @endif

                    @if($record->attendingUser)
                        <small class="text-muted">
                            <i class="bi bi-person-badge me-1"></i>{{ $record->attendingUser->name }}
                        </small>
                    @endif
                </div>
            </div>
            <div class="btn-group btn-group-sm">
                <a href="{{ route('records.show', $record) }}" class="btn btn-outline-info" title="View">
                    <i class="bi bi-eye"></i>
                </a>
                <a href="{{ route('records.edit', $record) }}" class="btn btn-outline-primary" title="Edit">
                    <i class="bi bi-pencil"></i>
                </a>
                <a href="{{ route('records.print', $record) }}" class="btn btn-outline-secondary" title="Print" target="_blank">
                    <i class="bi bi-printer"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@empty
<div class="card">
    <div class="card-body text-center py-5">
        <i class="bi bi-clipboard2 text-muted" style="font-size: 3rem;"></i>
        <p class="text-muted mt-3 mb-0">No medical records found for this patient.</p>
        <a href="{{ route('records.create', $patient) }}" class="btn btn-primary mt-3">
            <i class="bi bi-plus-lg me-1"></i> Create First Record
        </a>
    </div>
</div>
@endforelse

@if($records->hasPages())
<div class="d-flex justify-content-center mt-3">
    {{ $records->links() }}
</div>
@endif
@endsection
