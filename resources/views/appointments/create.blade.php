@extends('layouts.app')

@section('title', 'Schedule Appointment')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('appointments.index') }}" class="text-decoration-none">Appointments</a></li>
    <li class="breadcrumb-item active">Schedule</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bi bi-calendar-plus me-2"></i>Schedule Appointment</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('appointments.store') }}">
                    @csrf

                    {{-- Patient --}}
                    <div class="mb-3">
                        <label for="patient_id" class="form-label">Patient <span class="text-danger">*</span></label>
                        <select name="patient_id" id="patient_id" class="form-select @error('patient_id') is-invalid @enderror" required>
                            <option value="">-- Select Patient --</option>
                            @foreach($patients as $patient)
                                <option value="{{ $patient->id }}"
                                    {{ old('patient_id', $selectedPatient?->id) == $patient->id ? 'selected' : '' }}>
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
                                    {{ old('assigned_to') == $provider->id ? 'selected' : '' }}>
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
                                   value="{{ old('appointment_date', date('Y-m-d')) }}"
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
                                   value="{{ old('appointment_time', '08:00') }}" required>
                            @error('appointment_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Duration --}}
                        <div class="col-md-4 mb-3">
                            <label for="duration_minutes" class="form-label">Duration</label>
                            <select name="duration_minutes" id="duration_minutes" class="form-select @error('duration_minutes') is-invalid @enderror">
                                <option value="15" {{ old('duration_minutes') == 15 ? 'selected' : '' }}>15 minutes</option>
                                <option value="30" {{ old('duration_minutes', 30) == 30 ? 'selected' : '' }}>30 minutes</option>
                                <option value="45" {{ old('duration_minutes') == 45 ? 'selected' : '' }}>45 minutes</option>
                                <option value="60" {{ old('duration_minutes') == 60 ? 'selected' : '' }}>60 minutes</option>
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
                                <option value="consultation" {{ old('type') == 'consultation' ? 'selected' : '' }}>Consultation</option>
                                <option value="immunization" {{ old('type') == 'immunization' ? 'selected' : '' }}>Immunization</option>
                                <option value="prenatal" {{ old('type') == 'prenatal' ? 'selected' : '' }}>Prenatal</option>
                                <option value="postnatal" {{ old('type') == 'postnatal' ? 'selected' : '' }}>Postnatal</option>
                                <option value="family_planning" {{ old('type') == 'family_planning' ? 'selected' : '' }}>Family Planning</option>
                                <option value="dental" {{ old('type') == 'dental' ? 'selected' : '' }}>Dental</option>
                                <option value="laboratory" {{ old('type') == 'laboratory' ? 'selected' : '' }}>Laboratory</option>
                                <option value="follow_up" {{ old('type') == 'follow_up' ? 'selected' : '' }}>Follow Up</option>
                                <option value="other" {{ old('type') == 'other' ? 'selected' : '' }}>Other</option>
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
                                <option value="walk_in" {{ old('source') == 'walk_in' ? 'selected' : '' }}>Walk-in</option>
                                <option value="sms" {{ old('source') == 'sms' ? 'selected' : '' }}>SMS</option>
                                <option value="online" {{ old('source') == 'online' ? 'selected' : '' }}>Online</option>
                                <option value="phone" {{ old('source') == 'phone' ? 'selected' : '' }}>Phone</option>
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
                                  placeholder="Brief description of the reason for the appointment...">{{ old('reason') }}</textarea>
                        @error('reason')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Notes --}}
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror"
                                  id="notes" name="notes" rows="2"
                                  placeholder="Additional notes...">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Actions --}}
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('appointments.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-calendar-check me-1"></i> Schedule Appointment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
