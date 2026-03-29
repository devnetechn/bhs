@extends('layouts.app')

@section('title', $patient->full_name)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('patients.index') }}" class="text-decoration-none">Patients</a></li>
    <li class="breadcrumb-item active">{{ $patient->full_name }}</li>
@endsection

@section('content')
    {{-- Patient Header Card --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-auto">
                    <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center"
                         style="width:64px;height:64px;">
                        <i class="bi bi-person-fill text-primary fs-2"></i>
                    </div>
                </div>
                <div class="col">
                    <h2 class="mb-1">{{ $patient->full_name }}</h2>
                    <div class="text-muted">
                        <span class="badge bg-light text-dark border me-2">{{ $patient->patient_id_number }}</span>
                        <span class="badge {{ $patient->sex === 'male' ? 'bg-primary' : 'bg-danger' }} me-2">
                            {{ ucfirst($patient->sex) }}
                        </span>
                        <span class="me-2"><i class="bi bi-calendar3 me-1"></i>{{ $patient->age }} years old</span>
                        <span><i class="bi bi-geo-alt me-1"></i>{{ $patient->barangay }}</span>
                    </div>
                </div>
                <div class="col-auto">
                    <a href="{{ route('patients.edit', $patient) }}" class="btn btn-outline-primary">
                        <i class="bi bi-pencil me-1"></i> Edit
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabbed Navigation --}}
    <ul class="nav nav-tabs mb-4" id="patientTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <a class="nav-link {{ $tab === 'info' ? 'active' : '' }}"
               href="{{ route('patients.show', ['patient' => $patient, 'tab' => 'info']) }}"
               role="tab">
                <i class="bi bi-info-circle me-1"></i> Info
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link {{ $tab === 'medical' ? 'active' : '' }}"
               href="{{ route('patients.show', ['patient' => $patient, 'tab' => 'medical']) }}"
               role="tab">
                <i class="bi bi-clipboard2-pulse me-1"></i> Medical History
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link {{ $tab === 'immunizations' ? 'active' : '' }}"
               href="{{ route('patients.show', ['patient' => $patient, 'tab' => 'immunizations']) }}"
               role="tab">
                <i class="bi bi-shield-plus me-1"></i> Immunizations
            </a>
        </li>
        @if ($patient->sex === 'female')
            <li class="nav-item" role="presentation">
                <a class="nav-link {{ $tab === 'maternal' ? 'active' : '' }}"
                   href="{{ route('patients.show', ['patient' => $patient, 'tab' => 'maternal']) }}"
                   role="tab">
                    <i class="bi bi-heart-pulse me-1"></i> Maternal Care
                </a>
            </li>
        @endif
        <li class="nav-item" role="presentation">
            <a class="nav-link {{ $tab === 'vitals' ? 'active' : '' }}"
               href="{{ route('patients.show', ['patient' => $patient, 'tab' => 'vitals']) }}"
               role="tab">
                <i class="bi bi-activity me-1"></i> Vital Signs
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link {{ $tab === 'appointments' ? 'active' : '' }}"
               href="{{ route('patients.show', ['patient' => $patient, 'tab' => 'appointments']) }}"
               role="tab">
                <i class="bi bi-calendar-event me-1"></i> Appointments
            </a>
        </li>
    </ul>

    {{-- Tab Content --}}
    <div class="tab-content">

        {{-- ===== TAB 1: Personal Info ===== --}}
        @if ($tab === 'info')
            <div class="row g-4">
                {{-- Personal Details --}}
                <div class="col-md-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-header"><h6 class="mb-0">Personal Details</h6></div>
                        <div class="card-body">
                            <table class="table table-borderless table-sm mb-0">
                                <tr><th class="text-muted" style="width:40%">Full Name</th><td>{{ $patient->full_name }}</td></tr>
                                <tr><th class="text-muted">Date of Birth</th><td>{{ $patient->date_of_birth->format('F d, Y') }}</td></tr>
                                <tr><th class="text-muted">Age</th><td>{{ $patient->age }} years</td></tr>
                                <tr><th class="text-muted">Sex</th><td>{{ ucfirst($patient->sex) }}</td></tr>
                                <tr><th class="text-muted">Civil Status</th><td>{{ ucfirst($patient->civil_status) }}</td></tr>
                                <tr><th class="text-muted">Blood Type</th><td>{{ $patient->blood_type ?? 'Unknown' }}</td></tr>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Address --}}
                <div class="col-md-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-header"><h6 class="mb-0">Address</h6></div>
                        <div class="card-body">
                            <table class="table table-borderless table-sm mb-0">
                                <tr><th class="text-muted" style="width:40%">Street Address</th><td>{{ $patient->address }}</td></tr>
                                <tr><th class="text-muted">Barangay</th><td>{{ $patient->barangay }}</td></tr>
                                <tr><th class="text-muted">Municipality</th><td>{{ $patient->municipality }}</td></tr>
                                <tr><th class="text-muted">Province</th><td>{{ $patient->province }}</td></tr>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Emergency Contact --}}
                <div class="col-md-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-header"><h6 class="mb-0">Emergency Contact</h6></div>
                        <div class="card-body">
                            <table class="table table-borderless table-sm mb-0">
                                <tr><th class="text-muted" style="width:40%">Phone</th><td>{{ $patient->phone ?? '--' }}</td></tr>
                                <tr><th class="text-muted">Emergency Contact</th><td>{{ $patient->emergency_contact_name ?? '--' }}</td></tr>
                                <tr><th class="text-muted">Emergency Phone</th><td>{{ $patient->emergency_contact_phone ?? '--' }}</td></tr>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Medical Info --}}
                <div class="col-md-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-header"><h6 class="mb-0">Medical Information</h6></div>
                        <div class="card-body">
                            <table class="table table-borderless table-sm mb-0">
                                <tr><th class="text-muted" style="width:40%">PhilHealth No.</th><td>{{ $patient->philhealth_number ?? '--' }}</td></tr>
                                <tr><th class="text-muted">Allergies</th><td>{{ $patient->allergies ?? 'None reported' }}</td></tr>
                                <tr><th class="text-muted">Existing Conditions</th><td>{{ $patient->existing_conditions ?? 'None reported' }}</td></tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- ===== TAB 2: Medical History ===== --}}
        @if ($tab === 'medical')
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">Medical Records</h6>
                    {{-- Link to create new medical record (if route exists) --}}
                </div>
                <div class="card-body p-0">
                    @if ($patient->medicalRecords->count())
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th>Chief Complaint</th>
                                        <th>Diagnoses</th>
                                        <th>Attending</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($patient->medicalRecords->sortByDesc('visit_date') as $record)
                                        <tr>
                                            <td>{{ $record->visit_date->format('M d, Y') }}</td>
                                            <td>
                                                <span class="badge bg-info text-dark">{{ ucfirst(str_replace('_', ' ', $record->record_type)) }}</span>
                                            </td>
                                            <td>{{ Str::limit($record->chief_complaint, 50) }}</td>
                                            <td>
                                                @foreach ($record->diagnoses as $dx)
                                                    <span class="badge bg-warning text-dark">{{ $dx->diagnosis_name }}</span>
                                                @endforeach
                                                @if ($record->diagnoses->isEmpty())
                                                    <span class="text-muted">--</span>
                                                @endif
                                            </td>
                                            <td>{{ $record->attendingUser->name ?? '--' }}</td>
                                            <td class="text-end">
                                                <a href="#" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-eye"></i> View
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-clipboard2 fs-1 d-block mb-2"></i>
                            No medical records found.
                        </div>
                    @endif
                </div>
            </div>
        @endif

        {{-- ===== TAB 3: Immunizations ===== --}}
        @if ($tab === 'immunizations')
            {{-- Existing Immunizations --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h6 class="mb-0">Immunization Records</h6>
                </div>
                <div class="card-body p-0">
                    @if ($patient->immunizations->count())
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Vaccine</th>
                                        <th>Dose</th>
                                        <th>Date Administered</th>
                                        <th>Next Dose Due</th>
                                        <th>Lot Number</th>
                                        <th>Administered By</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($patient->immunizations->sortByDesc('date_administered') as $imm)
                                        <tr>
                                            <td><strong>{{ $imm->vaccine_name }}</strong></td>
                                            <td>Dose {{ $imm->dose_number }}</td>
                                            <td>{{ $imm->date_administered->format('M d, Y') }}</td>
                                            <td>
                                                @if ($imm->next_dose_due)
                                                    <span class="{{ $imm->next_dose_due->isPast() ? 'text-danger fw-bold' : '' }}">
                                                        {{ $imm->next_dose_due->format('M d, Y') }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">--</span>
                                                @endif
                                            </td>
                                            <td>{{ $imm->lot_number ?? '--' }}</td>
                                            <td>{{ $imm->administeredBy->name ?? '--' }}</td>
                                            <td class="text-end">
                                                <form method="POST"
                                                      action="{{ route('patients.immunizations.destroy', [$patient, $imm]) }}"
                                                      class="d-inline"
                                                      onsubmit="return confirm('Remove this immunization record?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-shield-plus fs-1 d-block mb-2"></i>
                            No immunization records found.
                        </div>
                    @endif
                </div>
            </div>

            {{-- Add Immunization Form --}}
            <div class="card shadow-sm">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-plus-circle me-1"></i> Add Immunization Record</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('patients.immunizations.store', $patient) }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="vaccine_name" class="form-label">Vaccine Name <span class="text-danger">*</span></label>
                                <select class="form-select @error('vaccine_name') is-invalid @enderror"
                                        id="vaccine_name" name="vaccine_name" required>
                                    <option value="">Select Vaccine</option>
                                    <option value="BCG" {{ old('vaccine_name') === 'BCG' ? 'selected' : '' }}>BCG</option>
                                    <option value="Hepatitis B" {{ old('vaccine_name') === 'Hepatitis B' ? 'selected' : '' }}>Hepatitis B</option>
                                    <option value="OPV" {{ old('vaccine_name') === 'OPV' ? 'selected' : '' }}>OPV (Oral Polio Vaccine)</option>
                                    <option value="IPV" {{ old('vaccine_name') === 'IPV' ? 'selected' : '' }}>IPV (Inactivated Polio Vaccine)</option>
                                    <option value="Pentavalent" {{ old('vaccine_name') === 'Pentavalent' ? 'selected' : '' }}>Pentavalent (DPT-HepB-Hib)</option>
                                    <option value="PCV" {{ old('vaccine_name') === 'PCV' ? 'selected' : '' }}>PCV (Pneumococcal)</option>
                                    <option value="MMR" {{ old('vaccine_name') === 'MMR' ? 'selected' : '' }}>MMR</option>
                                    <option value="Measles" {{ old('vaccine_name') === 'Measles' ? 'selected' : '' }}>Measles</option>
                                    <option value="Rotavirus" {{ old('vaccine_name') === 'Rotavirus' ? 'selected' : '' }}>Rotavirus</option>
                                    <option value="Influenza" {{ old('vaccine_name') === 'Influenza' ? 'selected' : '' }}>Influenza</option>
                                    <option value="Tetanus Toxoid" {{ old('vaccine_name') === 'Tetanus Toxoid' ? 'selected' : '' }}>Tetanus Toxoid</option>
                                    <option value="COVID-19" {{ old('vaccine_name') === 'COVID-19' ? 'selected' : '' }}>COVID-19</option>
                                    <option value="Other" {{ old('vaccine_name') === 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('vaccine_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-2">
                                <label for="dose_number" class="form-label">Dose Number <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('dose_number') is-invalid @enderror"
                                       id="dose_number" name="dose_number" min="1" max="10"
                                       value="{{ old('dose_number', 1) }}" required>
                                @error('dose_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label for="date_administered" class="form-label">Date Administered <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('date_administered') is-invalid @enderror"
                                       id="date_administered" name="date_administered"
                                       value="{{ old('date_administered', date('Y-m-d')) }}" required>
                                @error('date_administered')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label for="next_dose_due" class="form-label">Next Dose Due</label>
                                <input type="date" class="form-control @error('next_dose_due') is-invalid @enderror"
                                       id="next_dose_due" name="next_dose_due"
                                       value="{{ old('next_dose_due') }}">
                                @error('next_dose_due')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label for="lot_number" class="form-label">Lot Number</label>
                                <input type="text" class="form-control @error('lot_number') is-invalid @enderror"
                                       id="lot_number" name="lot_number" value="{{ old('lot_number') }}">
                                @error('lot_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label for="site" class="form-label">Injection Site</label>
                                <input type="text" class="form-control @error('site') is-invalid @enderror"
                                       id="site" name="site" value="{{ old('site') }}"
                                       placeholder="e.g., Left deltoid">
                                @error('site')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="adverse_reactions" class="form-label">Adverse Reactions</label>
                                <input type="text" class="form-control @error('adverse_reactions') is-invalid @enderror"
                                       id="adverse_reactions" name="adverse_reactions"
                                       value="{{ old('adverse_reactions') }}"
                                       placeholder="Note any adverse reactions...">
                                @error('adverse_reactions')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-plus-lg me-1"></i> Add Immunization
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        {{-- ===== TAB 4: Maternal Care ===== --}}
        @if ($tab === 'maternal' && $patient->sex === 'female')
            {{-- Existing Maternal Records --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h6 class="mb-0">Maternal Care Records</h6>
                </div>
                <div class="card-body p-0">
                    @if ($patient->maternalRecords->count())
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>LMP</th>
                                        <th>EDD</th>
                                        <th>G/P/A</th>
                                        <th>Status</th>
                                        <th>Delivery Date</th>
                                        <th>Delivery Type</th>
                                        <th>Notes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($patient->maternalRecords->sortByDesc('created_at') as $mr)
                                        <tr>
                                            <td>{{ $mr->last_menstrual_period->format('M d, Y') }}</td>
                                            <td>
                                                @if ($mr->expected_delivery_date)
                                                    {{ $mr->expected_delivery_date->format('M d, Y') }}
                                                @else
                                                    <span class="text-muted">--</span>
                                                @endif
                                            </td>
                                            <td>G{{ $mr->gravida }}P{{ $mr->para }}A{{ $mr->abortion ?? 0 }}</td>
                                            <td>
                                                @php
                                                    $statusColors = [
                                                        'prenatal' => 'bg-info',
                                                        'delivery' => 'bg-warning text-dark',
                                                        'postnatal' => 'bg-success',
                                                        'completed' => 'bg-secondary',
                                                    ];
                                                @endphp
                                                <span class="badge {{ $statusColors[$mr->status] ?? 'bg-secondary' }}">
                                                    {{ ucfirst($mr->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $mr->delivery_date ? $mr->delivery_date->format('M d, Y') : '--' }}</td>
                                            <td>{{ $mr->delivery_type ? ucfirst($mr->delivery_type) : '--' }}</td>
                                            <td>{{ Str::limit($mr->notes, 40) ?? '--' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-heart-pulse fs-1 d-block mb-2"></i>
                            No maternal care records found.
                        </div>
                    @endif
                </div>
            </div>

            {{-- Add Maternal Record Form --}}
            <div class="card shadow-sm">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-plus-circle me-1"></i> Add Maternal Care Record</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('patients.maternal-records.store', $patient) }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="last_menstrual_period" class="form-label">Last Menstrual Period <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('last_menstrual_period') is-invalid @enderror"
                                       id="last_menstrual_period" name="last_menstrual_period"
                                       value="{{ old('last_menstrual_period') }}" required>
                                @error('last_menstrual_period')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-2">
                                <label for="gravida" class="form-label">Gravida <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('gravida') is-invalid @enderror"
                                       id="gravida" name="gravida" min="1" max="20"
                                       value="{{ old('gravida') }}" required>
                                @error('gravida')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-2">
                                <label for="para" class="form-label">Para <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('para') is-invalid @enderror"
                                       id="para" name="para" min="0" max="20"
                                       value="{{ old('para') }}" required>
                                @error('para')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-2">
                                <label for="abortion" class="form-label">Abortion</label>
                                <input type="number" class="form-control @error('abortion') is-invalid @enderror"
                                       id="abortion" name="abortion" min="0" max="20"
                                       value="{{ old('abortion', 0) }}">
                                @error('abortion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select @error('status') is-invalid @enderror"
                                        id="status" name="status" required>
                                    <option value="">Select Status</option>
                                    <option value="prenatal" {{ old('status') === 'prenatal' ? 'selected' : '' }}>Prenatal</option>
                                    <option value="delivery" {{ old('status') === 'delivery' ? 'selected' : '' }}>Delivery</option>
                                    <option value="postnatal" {{ old('status') === 'postnatal' ? 'selected' : '' }}>Postnatal</option>
                                    <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label for="delivery_date" class="form-label">Delivery Date</label>
                                <input type="date" class="form-control @error('delivery_date') is-invalid @enderror"
                                       id="delivery_date" name="delivery_date"
                                       value="{{ old('delivery_date') }}">
                                @error('delivery_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label for="delivery_type" class="form-label">Delivery Type</label>
                                <select class="form-select @error('delivery_type') is-invalid @enderror"
                                        id="delivery_type" name="delivery_type">
                                    <option value="">N/A</option>
                                    <option value="normal" {{ old('delivery_type') === 'normal' ? 'selected' : '' }}>Normal</option>
                                    <option value="cesarean" {{ old('delivery_type') === 'cesarean' ? 'selected' : '' }}>Cesarean</option>
                                    <option value="assisted" {{ old('delivery_type') === 'assisted' ? 'selected' : '' }}>Assisted</option>
                                </select>
                                @error('delivery_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="complications" class="form-label">Complications</label>
                                <input type="text" class="form-control @error('complications') is-invalid @enderror"
                                       id="complications" name="complications"
                                       value="{{ old('complications') }}">
                                @error('complications')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label for="maternal_notes" class="form-label">Notes</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror"
                                          id="maternal_notes" name="notes" rows="2">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-plus-lg me-1"></i> Add Maternal Record
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        {{-- ===== TAB 5: Vital Signs ===== --}}
        @if ($tab === 'vitals')
            {{-- Vital Signs Chart --}}
            @if ($patient->vitalSigns->count() >= 2)
                <div class="card shadow-sm mb-4">
                    <div class="card-header">
                        <h6 class="mb-0">Vital Signs Trends</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="vitalSignsChart" height="100"></canvas>
                    </div>
                </div>
            @endif

            {{-- Vital Signs Table --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h6 class="mb-0">Recent Vital Signs</h6>
                </div>
                <div class="card-body p-0">
                    @if ($patient->vitalSigns->count())
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Temp (&deg;C)</th>
                                        <th>BP (mmHg)</th>
                                        <th>HR (bpm)</th>
                                        <th>RR</th>
                                        <th>O2 Sat (%)</th>
                                        <th>Weight (kg)</th>
                                        <th>Height (cm)</th>
                                        <th>BMI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($patient->vitalSigns->sortByDesc('recorded_at') as $vs)
                                        <tr>
                                            <td>{{ $vs->recorded_at ? $vs->recorded_at->format('M d, Y H:i') : $vs->created_at->format('M d, Y H:i') }}</td>
                                            <td>{{ $vs->temperature ?? '--' }}</td>
                                            <td>
                                                @if ($vs->systolic_bp && $vs->diastolic_bp)
                                                    {{ $vs->systolic_bp }}/{{ $vs->diastolic_bp }}
                                                @else
                                                    --
                                                @endif
                                            </td>
                                            <td>{{ $vs->heart_rate ?? '--' }}</td>
                                            <td>{{ $vs->respiratory_rate ?? '--' }}</td>
                                            <td>{{ $vs->oxygen_saturation ?? '--' }}</td>
                                            <td>{{ $vs->weight_kg ?? '--' }}</td>
                                            <td>{{ $vs->height_cm ?? '--' }}</td>
                                            <td>{{ $vs->bmi ?? '--' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-activity fs-1 d-block mb-2"></i>
                            No vital signs recorded yet.
                        </div>
                    @endif
                </div>
            </div>

            {{-- Add Vital Signs Form --}}
            <div class="card shadow-sm">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-plus-circle me-1"></i> Record Vital Signs</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('patients.vital-signs.store', $patient) }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="temperature" class="form-label">Temperature (&deg;C)</label>
                                <input type="number" step="0.1" class="form-control @error('temperature') is-invalid @enderror"
                                       id="temperature" name="temperature"
                                       value="{{ old('temperature') }}" placeholder="36.5">
                                @error('temperature')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-2">
                                <label for="systolic_bp" class="form-label">Systolic BP</label>
                                <input type="number" class="form-control @error('systolic_bp') is-invalid @enderror"
                                       id="systolic_bp" name="systolic_bp"
                                       value="{{ old('systolic_bp') }}" placeholder="120">
                                @error('systolic_bp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-2">
                                <label for="diastolic_bp" class="form-label">Diastolic BP</label>
                                <input type="number" class="form-control @error('diastolic_bp') is-invalid @enderror"
                                       id="diastolic_bp" name="diastolic_bp"
                                       value="{{ old('diastolic_bp') }}" placeholder="80">
                                @error('diastolic_bp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-2">
                                <label for="heart_rate" class="form-label">Heart Rate</label>
                                <input type="number" class="form-control @error('heart_rate') is-invalid @enderror"
                                       id="heart_rate" name="heart_rate"
                                       value="{{ old('heart_rate') }}" placeholder="72">
                                @error('heart_rate')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label for="respiratory_rate" class="form-label">Respiratory Rate</label>
                                <input type="number" class="form-control @error('respiratory_rate') is-invalid @enderror"
                                       id="respiratory_rate" name="respiratory_rate"
                                       value="{{ old('respiratory_rate') }}" placeholder="16">
                                @error('respiratory_rate')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label for="oxygen_saturation" class="form-label">O2 Saturation (%)</label>
                                <input type="number" step="0.1" class="form-control @error('oxygen_saturation') is-invalid @enderror"
                                       id="oxygen_saturation" name="oxygen_saturation"
                                       value="{{ old('oxygen_saturation') }}" placeholder="98">
                                @error('oxygen_saturation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label for="weight_kg" class="form-label">Weight (kg)</label>
                                <input type="number" step="0.01" class="form-control @error('weight_kg') is-invalid @enderror"
                                       id="weight_kg" name="weight_kg"
                                       value="{{ old('weight_kg') }}" placeholder="65.0">
                                @error('weight_kg')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label for="height_cm" class="form-label">Height (cm)</label>
                                <input type="number" step="0.1" class="form-control @error('height_cm') is-invalid @enderror"
                                       id="height_cm" name="height_cm"
                                       value="{{ old('height_cm') }}" placeholder="165.0">
                                @error('height_cm')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-12">
                                <label for="vital_notes" class="form-label">Notes</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror"
                                          id="vital_notes" name="notes" rows="2">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-plus-lg me-1"></i> Record Vital Signs
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        {{-- ===== TAB 6: Appointments ===== --}}
        @if ($tab === 'appointments')
            <div class="card shadow-sm">
                <div class="card-header">
                    <h6 class="mb-0">Appointments</h6>
                </div>
                <div class="card-body p-0">
                    @if ($patient->appointments->count())
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Type</th>
                                        <th>Reason</th>
                                        <th>Assigned To</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($patient->appointments->sortByDesc('appointment_date') as $appt)
                                        <tr>
                                            <td>{{ $appt->appointment_date->format('M d, Y') }}</td>
                                            <td>{{ $appt->appointment_time ?? '--' }}</td>
                                            <td>{{ ucfirst($appt->type ?? '--') }}</td>
                                            <td>{{ Str::limit($appt->reason, 50) ?? '--' }}</td>
                                            <td>{{ $appt->assignedTo->name ?? '--' }}</td>
                                            <td>
                                                @php
                                                    $apptStatusColors = [
                                                        'scheduled' => 'bg-primary',
                                                        'confirmed' => 'bg-info',
                                                        'completed' => 'bg-success',
                                                        'cancelled' => 'bg-danger',
                                                        'no_show'   => 'bg-warning text-dark',
                                                    ];
                                                @endphp
                                                <span class="badge {{ $apptStatusColors[$appt->status] ?? 'bg-secondary' }}">
                                                    {{ ucfirst(str_replace('_', ' ', $appt->status)) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-calendar-event fs-1 d-block mb-2"></i>
                            No appointments found.
                        </div>
                    @endif
                </div>
            </div>
        @endif

    </div>
@endsection

@push('scripts')
@if ($tab === 'vitals' && $patient->vitalSigns->count() >= 2)
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('vitalSignsChart').getContext('2d');
            const vitalData = @json($patient->vitalSigns->sortBy('recorded_at')->values());

            const labels = vitalData.map(v => {
                const d = new Date(v.recorded_at || v.created_at);
                return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
            });

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Systolic BP',
                            data: vitalData.map(v => v.systolic_bp),
                            borderColor: '#dc3545',
                            backgroundColor: 'rgba(220, 53, 69, 0.1)',
                            tension: 0.3,
                            fill: false,
                            spanGaps: true,
                        },
                        {
                            label: 'Diastolic BP',
                            data: vitalData.map(v => v.diastolic_bp),
                            borderColor: '#fd7e14',
                            backgroundColor: 'rgba(253, 126, 20, 0.1)',
                            tension: 0.3,
                            fill: false,
                            spanGaps: true,
                        },
                        {
                            label: 'Weight (kg)',
                            data: vitalData.map(v => v.weight_kg),
                            borderColor: '#0d6efd',
                            backgroundColor: 'rgba(13, 110, 253, 0.1)',
                            tension: 0.3,
                            fill: false,
                            yAxisID: 'y1',
                            spanGaps: true,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    scales: {
                        y: {
                            type: 'linear',
                            display: true,
                            position: 'left',
                            title: { display: true, text: 'Blood Pressure (mmHg)' },
                        },
                        y1: {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            title: { display: true, text: 'Weight (kg)' },
                            grid: { drawOnChartArea: false },
                        },
                    },
                    plugins: {
                        legend: { position: 'top' },
                    }
                }
            });
        });
    </script>
@endif
@endpush
