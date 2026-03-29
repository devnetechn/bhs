@extends('layouts.app')

@section('title', 'Appointment Details')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('appointments.index') }}" class="text-decoration-none">Appointments</a></li>
    <li class="breadcrumb-item active">Appointment #{{ $appointment->id }}</li>
@endsection

@section('content')
@php
    $statusBadges = [
        'scheduled'   => 'primary',
        'confirmed'   => 'info',
        'in_progress' => 'warning',
        'completed'   => 'success',
        'cancelled'   => 'danger',
        'no_show'     => 'secondary',
    ];
    $badgeClass = $statusBadges[$appointment->status] ?? 'secondary';
@endphp

{{-- Page Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Appointment #{{ $appointment->id }}</h1>
        <span class="badge bg-{{ $badgeClass }} fs-6">
            {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
        </span>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('appointments.edit', $appointment) }}" class="btn btn-outline-primary">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
        <form method="POST" action="{{ route('appointments.destroy', $appointment) }}"
              onsubmit="return confirm('Are you sure you want to delete this appointment?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger">
                <i class="bi bi-trash me-1"></i> Delete
            </button>
        </form>
    </div>
</div>

<div class="row">
    {{-- Appointment Details --}}
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bi bi-calendar-event me-2"></i>Appointment Details</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted fw-semibold mb-0">Date</label>
                        <p class="mb-0">{{ $appointment->appointment_date->format('l, F d, Y') }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted fw-semibold mb-0">Time</label>
                        <p class="mb-0">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted fw-semibold mb-0">Duration</label>
                        <p class="mb-0">{{ $appointment->duration_minutes }} minutes</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted fw-semibold mb-0">Type</label>
                        <p class="mb-0">{{ ucfirst(str_replace('_', ' ', $appointment->type)) }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted fw-semibold mb-0">Source</label>
                        <p class="mb-0">{{ ucfirst(str_replace('_', ' ', $appointment->source)) }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted fw-semibold mb-0">Created By</label>
                        <p class="mb-0">{{ $appointment->createdBy->name ?? 'N/A' }}</p>
                    </div>
                </div>

                @if($appointment->reason)
                <div class="mb-3">
                    <label class="form-label text-muted fw-semibold mb-0">Reason for Visit</label>
                    <p class="mb-0">{{ $appointment->reason }}</p>
                </div>
                @endif

                @if($appointment->notes)
                <div class="mb-0">
                    <label class="form-label text-muted fw-semibold mb-0">Notes</label>
                    <p class="mb-0">{{ $appointment->notes }}</p>
                </div>
                @endif
            </div>
        </div>

        {{-- Status Update --}}
        @if(!in_array($appointment->status, ['completed', 'cancelled']))
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bi bi-arrow-repeat me-2"></i>Update Status</h5>
            </div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2">
                    @php
                        $transitions = [
                            'scheduled'   => ['confirmed', 'in_progress', 'cancelled', 'no_show'],
                            'confirmed'   => ['in_progress', 'cancelled', 'no_show'],
                            'in_progress' => ['completed', 'cancelled'],
                        ];
                        $allowedTransitions = $transitions[$appointment->status] ?? [];

                        $btnStyles = [
                            'confirmed'   => 'btn-info',
                            'in_progress' => 'btn-warning',
                            'completed'   => 'btn-success',
                            'cancelled'   => 'btn-danger',
                            'no_show'     => 'btn-secondary',
                        ];
                    @endphp

                    @foreach($allowedTransitions as $status)
                    <form method="POST" action="{{ route('appointments.update-status', $appointment) }}" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="{{ $status }}">
                        <button type="submit" class="btn {{ $btnStyles[$status] ?? 'btn-outline-secondary' }}"
                                onclick="return confirm('Change status to {{ ucfirst(str_replace('_', ' ', $status)) }}?')">
                            <i class="bi bi-arrow-right-circle me-1"></i>
                            Mark as {{ ucfirst(str_replace('_', ' ', $status)) }}
                        </button>
                    </form>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        {{-- Medical Record Link --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bi bi-clipboard2-pulse me-2"></i>Medical Record</h5>
            </div>
            <div class="card-body">
                @if($appointment->medicalRecord)
                    <p class="mb-2">A medical record is linked to this appointment.</p>
                    <a href="{{ route('medical-records.show', $appointment->medicalRecord) }}" class="btn btn-outline-primary">
                        <i class="bi bi-eye me-1"></i> View Medical Record
                    </a>
                @else
                    <p class="text-muted mb-2">No medical record has been created for this appointment yet.</p>
                    <a href="{{ route('medical-records.create', ['appointment_id' => $appointment->id, 'patient_id' => $appointment->patient_id]) }}"
                       class="btn btn-outline-success">
                        <i class="bi bi-plus-lg me-1"></i> Create Medical Record
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- Sidebar --}}
    <div class="col-lg-4">
        {{-- Patient Info --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bi bi-person me-2"></i>Patient Information</h5>
            </div>
            <div class="card-body">
                @if($appointment->patient)
                    <h6 class="mb-1">{{ $appointment->patient->full_name }}</h6>
                    <p class="text-muted small mb-2">{{ $appointment->patient->patient_id_number }}</p>

                    <div class="mb-2">
                        <small class="text-muted">Age:</small>
                        <span>{{ $appointment->patient->age }} years old</span>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted">Sex:</small>
                        <span>{{ ucfirst($appointment->patient->sex) }}</span>
                    </div>
                    @if($appointment->patient->phone)
                    <div class="mb-2">
                        <small class="text-muted">Phone:</small>
                        <span>{{ $appointment->patient->phone }}</span>
                    </div>
                    @endif
                    <div class="mt-3">
                        <a href="{{ route('patients.show', $appointment->patient) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-person-lines-fill me-1"></i> View Patient Profile
                        </a>
                    </div>
                @else
                    <p class="text-muted mb-0">Patient information unavailable.</p>
                @endif
            </div>
        </div>

        {{-- Provider Info --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bi bi-person-badge me-2"></i>Provider</h5>
            </div>
            <div class="card-body">
                @if($appointment->assignedTo)
                    <h6 class="mb-1">{{ $appointment->assignedTo->name }}</h6>
                    @if($appointment->assignedTo->position)
                        <p class="text-muted small mb-1">{{ $appointment->assignedTo->position }}</p>
                    @endif
                    @if($appointment->assignedTo->email)
                        <p class="text-muted small mb-0">{{ $appointment->assignedTo->email }}</p>
                    @endif
                @else
                    <p class="text-muted mb-0">No provider assigned.</p>
                @endif
            </div>
        </div>

        {{-- Timestamps --}}
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bi bi-clock-history me-2"></i>Record Info</h5>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <small class="text-muted">Created:</small>
                    <span class="small">{{ $appointment->created_at->format('M d, Y h:i A') }}</span>
                </div>
                <div>
                    <small class="text-muted">Last Updated:</small>
                    <span class="small">{{ $appointment->updated_at->format('M d, Y h:i A') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
