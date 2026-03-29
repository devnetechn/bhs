@extends('layouts.app')

@section('title', 'Analytics')

@section('breadcrumb')
    <li class="breadcrumb-item active">Analytics</li>
@endsection

@section('content')
    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Analytics Dashboard</h1>
    </div>

    {{-- Date Range Filter --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('analytics.index') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label for="start_date" class="form-label">Start Date</label>
                        <input type="date" class="form-control" id="start_date" name="start_date"
                               value="{{ $startDate ?? '' }}">
                    </div>
                    <div class="col-md-3">
                        <label for="end_date" class="form-label">End Date</label>
                        <input type="date" class="form-control" id="end_date" name="end_date"
                               value="{{ $endDate ?? '' }}">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-secondary me-2">
                            <i class="bi bi-funnel me-1"></i> Filter
                        </button>
                        <a href="{{ route('analytics.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg me-1"></i> Clear
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Charts Row 1 --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="bi bi-graph-up me-2"></i>Monthly Patient Visits</h6>
                </div>
                <div class="card-body">
                    <canvas id="monthlyVisitsChart" height="300"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="bi bi-pie-chart me-2"></i>Appointment Types</h6>
                </div>
                <div class="card-body">
                    <canvas id="appointmentTypesChart" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts Row 2 --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="bi bi-bar-chart me-2"></i>Top 10 Diagnoses</h6>
                </div>
                <div class="card-body">
                    <canvas id="topDiagnosesChart" height="300"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="bi bi-people me-2"></i>Age Distribution</h6>
                </div>
                <div class="card-body">
                    <canvas id="ageChart" height="300"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="bi bi-gender-ambiguous me-2"></i>Sex Distribution</h6>
                </div>
                <div class="card-body">
                    <canvas id="sexChart" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const monthlyVisits = @json($monthlyVisits);
    const appointmentTypes = @json($appointmentTypes);
    const topDiagnoses = @json($topDiagnoses);
    const ageData = @json($ageData);
    const sexData = @json($sexData);

    // Monthly Visits Line Chart
    if (document.getElementById('monthlyVisitsChart') && monthlyVisits.labels.length) {
        new Chart(document.getElementById('monthlyVisitsChart'), {
            type: 'line',
            data: monthlyVisits,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    }

    // Appointment Types Doughnut
    if (document.getElementById('appointmentTypesChart') && appointmentTypes.labels.length) {
        new Chart(document.getElementById('appointmentTypesChart'), {
            type: 'doughnut',
            data: appointmentTypes,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 12 } } }
            }
        });
    }

    // Top Diagnoses Horizontal Bar
    if (document.getElementById('topDiagnosesChart') && topDiagnoses.labels.length) {
        new Chart(document.getElementById('topDiagnosesChart'), {
            type: 'bar',
            data: topDiagnoses,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: 'y',
                plugins: { legend: { display: false } },
                scales: { x: { beginAtZero: true } }
            }
        });
    }

    // Age Distribution Bar Chart
    if (document.getElementById('ageChart') && ageData.labels.length) {
        new Chart(document.getElementById('ageChart'), {
            type: 'bar',
            data: ageData,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    }

    // Sex Distribution Pie
    if (document.getElementById('sexChart') && sexData.labels.length) {
        new Chart(document.getElementById('sexChart'), {
            type: 'pie',
            data: sexData,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 12 } } }
            }
        });
    }
});
</script>
@endpush
