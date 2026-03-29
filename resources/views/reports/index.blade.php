@extends('layouts.app')

@section('title', 'Reports')

@section('breadcrumb')
    <li class="breadcrumb-item active">Reports</li>
@endsection

@section('content')
    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Reports</h1>
    </div>

    {{-- Report Cards --}}
    <div class="row g-4">
        {{-- Morbidity Report --}}
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-danger bg-opacity-10 p-3 me-3">
                            <i class="bi bi-virus text-danger fs-4"></i>
                        </div>
                        <div>
                            <h5 class="card-title mb-0">Morbidity Report</h5>
                        </div>
                    </div>
                    <p class="card-text text-muted flex-grow-1">
                        View disease and diagnosis statistics with case counts grouped by ICD code. Filter by date range for specific reporting periods.
                    </p>
                    <a href="{{ route('reports.morbidity') }}" class="btn btn-outline-danger">
                        <i class="bi bi-eye me-1"></i> View Report
                    </a>
                </div>
            </div>
        </div>

        {{-- Immunization Coverage --}}
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-success bg-opacity-10 p-3 me-3">
                            <i class="bi bi-shield-check text-success fs-4"></i>
                        </div>
                        <div>
                            <h5 class="card-title mb-0">Immunization Coverage</h5>
                        </div>
                    </div>
                    <p class="card-text text-muted flex-grow-1">
                        Track vaccine administration across the patient population. See coverage rates per vaccine type and identify gaps.
                    </p>
                    <a href="{{ route('reports.immunization') }}" class="btn btn-outline-success">
                        <i class="bi bi-eye me-1"></i> View Report
                    </a>
                </div>
            </div>
        </div>

        {{-- Maternal Care Statistics --}}
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-info bg-opacity-10 p-3 me-3">
                            <i class="bi bi-heart-pulse text-info fs-4"></i>
                        </div>
                        <div>
                            <h5 class="card-title mb-0">Maternal Care Statistics</h5>
                        </div>
                    </div>
                    <p class="card-text text-muted flex-grow-1">
                        Overview of prenatal, postnatal, and delivery statistics including delivery types and patient counts.
                    </p>
                    <a href="{{ route('reports.maternal') }}" class="btn btn-outline-info">
                        <i class="bi bi-eye me-1"></i> View Report
                    </a>
                </div>
            </div>
        </div>

        {{-- Patient Demographics --}}
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-primary bg-opacity-10 p-3 me-3">
                            <i class="bi bi-people text-primary fs-4"></i>
                        </div>
                        <div>
                            <h5 class="card-title mb-0">Patient Demographics</h5>
                        </div>
                    </div>
                    <p class="card-text text-muted flex-grow-1">
                        Analyze patient population by age group, sex, and barangay. Visualize demographic distributions with charts and tables.
                    </p>
                    <a href="{{ route('reports.demographics') }}" class="btn btn-outline-primary">
                        <i class="bi bi-eye me-1"></i> View Report
                    </a>
                </div>
            </div>
        </div>

        {{-- Appointment Summary --}}
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-warning bg-opacity-10 p-3 me-3">
                            <i class="bi bi-calendar-check text-warning fs-4"></i>
                        </div>
                        <div>
                            <h5 class="card-title mb-0">Appointment Summary</h5>
                        </div>
                    </div>
                    <p class="card-text text-muted flex-grow-1">
                        Summary of appointments by status and type within a date range. Track completion rates, cancellations, and no-shows.
                    </p>
                    <a href="{{ route('reports.appointment-summary') }}" class="btn btn-outline-warning">
                        <i class="bi bi-eye me-1"></i> View Report
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
