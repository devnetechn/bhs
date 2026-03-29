@extends('layouts.app')

@section('title', 'Patients')

@section('breadcrumb')
    <li class="breadcrumb-item active">Patients</li>
@endsection

@section('content')
    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Patients</h1>
        <a href="{{ route('patients.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Register Patient
        </a>
    </div>

    {{-- Search & Filter Card --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('patients.index') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="search" class="form-label">Search</label>
                        <input type="text" class="form-control" id="search" name="search"
                               value="{{ request('search') }}"
                               placeholder="Name, ID, or phone number...">
                    </div>
                    <div class="col-md-3">
                        <label for="barangay" class="form-label">Barangay</label>
                        <input type="text" class="form-control" id="barangay" name="barangay"
                               value="{{ request('barangay') }}"
                               placeholder="Filter by barangay...">
                    </div>
                    <div class="col-md-2">
                        <label for="sex" class="form-label">Sex</label>
                        <select class="form-select" id="sex" name="sex">
                            <option value="">All</option>
                            <option value="male" {{ request('sex') === 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ request('sex') === 'female' ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-secondary me-2">
                            <i class="bi bi-funnel me-1"></i> Filter
                        </button>
                        <a href="{{ route('patients.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg me-1"></i> Clear
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Patients Table --}}
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Patient ID</th>
                            <th>Name</th>
                            <th>Age</th>
                            <th>Sex</th>
                            <th>Barangay</th>
                            <th>Phone</th>
                            <th>Registered</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($patients as $patient)
                            <tr>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $patient->patient_id_number }}</span>
                                </td>
                                <td>{{ $patient->full_name }}</td>
                                <td>{{ $patient->age }}</td>
                                <td>
                                    <span class="badge {{ $patient->sex === 'male' ? 'bg-primary' : 'bg-danger' }}">
                                        {{ ucfirst($patient->sex) }}
                                    </span>
                                </td>
                                <td>{{ $patient->barangay }}</td>
                                <td>{{ $patient->phone ?? '--' }}</td>
                                <td>{{ $patient->created_at->format('M d, Y') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('patients.show', $patient) }}"
                                       class="btn btn-sm btn-outline-primary" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('patients.edit', $patient) }}"
                                       class="btn btn-sm btn-outline-secondary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('patients.destroy', $patient) }}"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to archive this patient record?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Archive">
                                            <i class="bi bi-archive"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    <i class="bi bi-people fs-1 d-block mb-2"></i>
                                    No patients found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($patients->hasPages())
            <div class="card-footer">
                {{ $patients->links() }}
            </div>
        @endif
    </div>
@endsection
