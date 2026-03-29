@extends('layouts.app')

@section('title', 'Medical Records')

@section('breadcrumb')
    <li class="breadcrumb-item active">Medical Records</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Medical Records</h1>
</div>

{{-- Filters --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('medical-records.index') }}" class="row g-3">
            <div class="col-md-5">
                <input type="text" class="form-control" name="search"
                       placeholder="Search patient name or ID..."
                       value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="record_type" class="form-select">
                    <option value="">All Types</option>
                    @foreach(['consultation', 'follow_up', 'emergency', 'prenatal', 'immunization', 'dental', 'other'] as $type)
                        <option value="{{ $type }}" {{ request('record_type') == $type ? 'selected' : '' }}>
                            {{ str_replace('_', ' ', ucfirst($type)) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary w-100">Filter</button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('medical-records.index') }}" class="btn btn-outline-secondary w-100">Clear</a>
            </div>
        </form>
    </div>
</div>

{{-- Records Table --}}
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Visit Date</th>
                    <th>Patient</th>
                    <th>Type</th>
                    <th>Chief Complaint</th>
                    <th>Diagnoses</th>
                    <th>Attending</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($records as $record)
                <tr>
                    <td>{{ $record->visit_date->format('M d, Y') }}</td>
                    <td>
                        <a href="{{ route('patients.show', $record->patient) }}" class="text-decoration-none">
                            {{ $record->patient->full_name }}
                        </a>
                        <br><small class="text-muted">{{ $record->patient->patient_id_number }}</small>
                    </td>
                    <td>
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
                    </td>
                    <td>{{ Str::limit($record->chief_complaint, 40) }}</td>
                    <td>
                        @foreach($record->diagnoses->take(2) as $diagnosis)
                            <span class="badge bg-light text-dark border">{{ Str::limit($diagnosis->diagnosis_name, 20) }}</span>
                        @endforeach
                        @if($record->diagnoses->count() > 2)
                            <span class="badge bg-light text-muted border">+{{ $record->diagnoses->count() - 2 }}</span>
                        @endif
                    </td>
                    <td>{{ $record->attendingUser?->name ?? '-' }}</td>
                    <td>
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
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">No medical records found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($records->hasPages())
    <div class="card-footer">
        {{ $records->links() }}
    </div>
    @endif
</div>
@endsection
