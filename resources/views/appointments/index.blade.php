@extends('layouts.app')

@section('title', 'Appointments')

@section('breadcrumb')
    <li class="breadcrumb-item active">Appointments</li>
@endsection

@section('content')
{{-- Page Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Appointments</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('appointments.calendar') }}" class="btn btn-outline-secondary">
            <i class="bi bi-calendar3 me-1"></i> Calendar View
        </a>
        <a href="{{ route('appointments.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Schedule Appointment
        </a>
    </div>
</div>

{{-- Filters --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('appointments.index') }}" class="row g-3">
            <div class="col-md-3">
                <label for="date_from" class="form-label">Date From</label>
                <input type="date" class="form-control" id="date_from" name="date_from" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-3">
                <label for="date_to" class="form-label">Date To</label>
                <input type="date" class="form-control" id="date_to" name="date_to" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                    <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    <option value="no_show" {{ request('status') == 'no_show' ? 'selected' : '' }}>No Show</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="type" class="form-label">Type</label>
                <select name="type" id="type" class="form-select">
                    <option value="">All Types</option>
                    <option value="consultation" {{ request('type') == 'consultation' ? 'selected' : '' }}>Consultation</option>
                    <option value="immunization" {{ request('type') == 'immunization' ? 'selected' : '' }}>Immunization</option>
                    <option value="prenatal" {{ request('type') == 'prenatal' ? 'selected' : '' }}>Prenatal</option>
                    <option value="postnatal" {{ request('type') == 'postnatal' ? 'selected' : '' }}>Postnatal</option>
                    <option value="family_planning" {{ request('type') == 'family_planning' ? 'selected' : '' }}>Family Planning</option>
                    <option value="dental" {{ request('type') == 'dental' ? 'selected' : '' }}>Dental</option>
                    <option value="laboratory" {{ request('type') == 'laboratory' ? 'selected' : '' }}>Laboratory</option>
                    <option value="follow_up" {{ request('type') == 'follow_up' ? 'selected' : '' }}>Follow Up</option>
                    <option value="other" {{ request('type') == 'other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-outline-primary w-100">
                    <i class="bi bi-funnel me-1"></i> Filter
                </button>
                <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary" title="Clear filters">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Appointments Table --}}
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Patient</th>
                    <th>Provider</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($appointments as $appointment)
                <tr>
                    <td>{{ $appointment->appointment_date->format('M d, Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}</td>
                    <td>
                        @if($appointment->patient)
                            {{ $appointment->patient->last_name }}, {{ $appointment->patient->first_name }}
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </td>
                    <td>{{ $appointment->assignedTo->name ?? '-' }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $appointment->type)) }}</td>
                    <td>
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
                        <span class="badge bg-{{ $badgeClass }}">
                            {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                        </span>
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('appointments.show', $appointment) }}" class="btn btn-outline-info" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('appointments.edit', $appointment) }}" class="btn btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">No appointments found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($appointments->hasPages())
    <div class="card-footer">
        {{ $appointments->links() }}
    </div>
    @endif
</div>
@endsection
