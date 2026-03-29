@extends('layouts.app')

@section('title', 'Edit Appointment')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('appointments.index') }}" class="text-decoration-none">Appointments</a></li>
    <li class="breadcrumb-item"><a href="{{ route('appointments.show', $appointment) }}" class="text-decoration-none">#{{ $appointment->id }}</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Appointment</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('appointments.update', $appointment) }}">
                    @csrf
                    @method('PUT')

                    {{-- Patient --}}
                    <div class="mb-3">
                        <label for="patient_id" class="form-label">Patient <span class="text-danger">*</span></label>
                        <select name="patient_id" id="patient_id" class="form-select @error('patient_id') is-invalid @enderror" required>
                            <option value="">-- Select Patient --</option>
                            @foreach($patients as $patient)
                                <option value="{{ $patient->id }}"
                                    {{ old('patient_id', $appointment->patient_id) == $patient->id ? 'selected' : '' }}>
                                    {{ $patient->last_name }}, {{ $patient->first_name }}
                                    {{ $patient->middle_name ? $patient->middle_name[0] . '.' : '' }}
                                    ({{ $patient->patient_id_number }})
                                </option>
                            @endforeach
                        </select>
                        @error('patient_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Provider --}}
                    <div class="mb-3">
                        <label for="assigned_to" class="form-label">Provider</label>
                        <select name="assigned_to" id="assigned_to" class="form-select @error('assigned_to') is-invalid @enderror">
                            <option value="">-- No Provider Assigned --</option>
                            @foreach($providers as $provider)
                                <option value="{{ $provider->id }}"
                                    {{ old('assigned_to', $appointment->assigned_to) == $provider->id ? 'selected' : '' }}>
                                    {{ $provider->name }}
                                    @if($provider->position) ({{ $provider->position }}) @endif
                                </option>
                            @endforeach
                        </select>
                        @error('assigned_to')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        {{-- Date --}}
                        <div class="col-md-4 mb-3">
                            <label for="appointment_date" class="form-label">Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('appointment_date') is-invalid @enderror"
                                   id="appointment_date" name="appointment_date"
                                   value="{{ old('appointment_date', $appointment->appointment_date->format('Y-m-d')) }}"
                                   min="{{ date('Y-m-d') }}" required>
                            @error('appointment_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Time --}}
                        <div class="col-md-4 mb-3">
                            <label for="appointment_time" class="form-label">Time <span class="text-danger">*</span></label>
                            <input type="time" class="form-control @error('appointment_time') is-invalid @enderror"
                                   id="appointment_time" name="appointment_time"
                                   value="{{ old('appointment_time', \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i')) }}" required>
                            @error('appointment_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Duration --}}
                        <div class="col-md-4 mb-3">
                            <label for="duration_minutes" class="form-label">Duration</label>
                            <select name="duration_minutes" id="duration_minutes" class="form-select @error('duration_minutes') is-invalid @enderror">
                                <option value="15" {{ old('duration_minutes', $appointment->duration_minutes) == 15 ? 'selected' : '' }}>15 minutes</option>
                                <option value="30" {{ old('duration_minutes', $appointment->duration_minutes) == 30 ? 'selected' : '' }}>30 minutes</option>
                                <option value="45" {{ old('duration_minutes', $appointment->duration_minutes) == 45 ? 'selected' : '' }}>45 minutes</option>
                                <option value="60" {{ old('duration_minutes', $appointment->duration_minutes) == 60 ? 'selected' : '' }}>60 minutes</option>
                            </select>
                            @error('duration_minutes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        {{-- Type --}}
                        <div class="col-md-6 mb-3">
                            <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
                            <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required>
                                <option value="">-- Select Type --</option>
                                <option value="consultation" {{ old('type', $appointment->type) == 'consultation' ? 'selected' : '' }}>Consultation</option>
                                <option value="immunization" {{ old('type', $appointment->type) == 'immunization' ? 'selected' : '' }}>Immunization</option>
                                <option value="prenatal" {{ old('type', $appointment->type) == 'prenatal' ? 'selected' : '' }}>Prenatal</option>
                                <option value="postnatal" {{ old('type', $appointment->type) == 'postnatal' ? 'selected' : '' }}>Postnatal</option>
                                <option value="family_planning" {{ old('type', $appointment->type) == 'family_planning' ? 'selected' : '' }}>Family Planning</option>
                                <option value="dental" {{ old('type', $appointment->type) == 'dental' ? 'selected' : '' }}>Dental</option>
                                <option value="laboratory" {{ old('type', $appointment->type) == 'laboratory' ? 'selected' : '' }}>Laboratory</option>
                                <option value="follow_up" {{ old('type', $appointment->type) == 'follow_up' ? 'selected' : '' }}>Follow Up</option>
                                <option value="other" {{ old('type', $appointment->type) == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Source --}}
                        <div class="col-md-6 mb-3">
                            <label for="source" class="form-label">Source <span class="text-danger">*</span></label>
                            <select name="source" id="source" class="form-select @error('source') is-invalid @enderror" required>
                                <option value="">-- Select Source --</option>
                                <option value="walk_in" {{ old('source', $appointment->source) == 'walk_in' ? 'selected' : '' }}>Walk-in</option>
                                <option value="sms" {{ old('source', $appointment->source) == 'sms' ? 'selected' : '' }}>SMS</option>
                                <option value="online" {{ old('source', $appointment->source) == 'online' ? 'selected' : '' }}>Online</option>
                                <option value="phone" {{ old('source', $appointment->source) == 'phone' ? 'selected' : '' }}>Phone</option>
                            </select>
                            @error('source')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Reason --}}
                    <div class="mb-3">
                        <label for="reason" class="form-label">Reason for Visit</label>
                        <textarea class="form-control @error('reason') is-invalid @enderror"
                                  id="reason" name="reason" rows="3"
                                  placeholder="Brief description of the reason for the appointment...">{{ old('reason', $appointment->reason) }}</textarea>
                        @error('reason')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Notes --}}
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror"
                                  id="notes" name="notes" rows="2"
                                  placeholder="Additional notes...">{{ old('notes', $appointment->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Actions --}}
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('appointments.show', $appointment) }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i> Update Appointment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
