@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Dashboard</h1>
    <span class="text-muted">Welcome back, {{ Auth::user()->name }}</span>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Patients</div>
                    <div class="h4 mb-0">{{ $stats['total_patients'] ?? 0 }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-success bg-opacity-10 text-success me-3">
                    <i class="bi bi-calendar-check-fill"></i>
                </div>
                <div>
                    <div class="text-muted small">Today's Appointments</div>
                    <div class="h4 mb-0">{{ $stats['today_appointments'] ?? 0 }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning me-3">
                    <i class="bi bi-clock-fill"></i>
                </div>
                <div>
                    <div class="text-muted small">Pending Appointments</div>
                    <div class="h4 mb-0">{{ $stats['pending_appointments'] ?? 0 }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-info bg-opacity-10 text-info me-3">
                    <i class="bi bi-file-medical-fill"></i>
                </div>
                <div>
                    <div class="text-muted small">Monthly Visits</div>
                    <div class="h4 mb-0">{{ $stats['monthly_visits'] ?? 0 }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0">Monthly Patient Visits</h6>
            </div>
            <div class="card-body">
                <canvas id="monthlyVisitsChart" height="300"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0">Appointment Types</h6>
            </div>
            <div class="card-body">
                <canvas id="appointmentTypesChart" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0">Top Diagnoses</h6>
            </div>
            <div class="card-body">
                <canvas id="topDiagnosesChart" height="300"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0">Patient Demographics</h6>
            </div>
            <div class="card-body">
                <canvas id="demographicsChart" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="row g-3">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Today's Appointments</h6>
                <a href="{{ route('appointments.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Patient</th>
                                <th>Time</th>
                                <th>Type</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($todayAppointments ?? [] as $appointment)
                            <tr>
                                <td>{{ $appointment->patient->last_name }}, {{ $appointment->patient->first_name }}</td>
                                <td>{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}</td>
                                <td><span class="badge bg-info">{{ ucfirst(str_replace('_', ' ', $appointment->type)) }}</span></td>
                                <td>
                                    @php
                                        $statusColors = ['scheduled' => 'primary', 'confirmed' => 'info', 'in_progress' => 'warning', 'completed' => 'success', 'cancelled' => 'danger', 'no_show' => 'secondary'];
                                    @endphp
                                    <span class="badge bg-{{ $statusColors[$appointment->status] ?? 'secondary' }}">{{ ucfirst(str_replace('_', ' ', $appointment->status)) }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">No appointments for today</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Recently Registered Patients</h6>
                <a href="{{ route('patients.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Patient ID</th>
                                <th>Name</th>
                                <th>Barangay</th>
                                <th>Registered</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentPatients ?? [] as $patient)
                            <tr>
                                <td><a href="{{ route('patients.show', $patient) }}">{{ $patient->patient_id_number }}</a></td>
                                <td>{{ $patient->last_name }}, {{ $patient->first_name }}</td>
                                <td>{{ $patient->barangay }}</td>
                                <td>{{ $patient->created_at->diffForHumans() }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">No patients registered yet</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const chartData = @json($charts ?? []);

    // Monthly Visits Line Chart
    if (document.getElementById('monthlyVisitsChart') && chartData.monthly_visits) {
        new Chart(document.getElementById('monthlyVisitsChart'), {
            type: 'line',
            data: chartData.monthly_visits,
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
        });
    }

    // Appointment Types Doughnut Chart
    if (document.getElementById('appointmentTypesChart') && chartData.appointment_types) {
        new Chart(document.getElementById('appointmentTypesChart'), {
            type: 'doughnut',
            data: chartData.appointment_types,
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
        });
    }

    // Top Diagnoses Bar Chart
    if (document.getElementById('topDiagnosesChart') && chartData.top_diagnoses) {
        new Chart(document.getElementById('topDiagnosesChart'), {
            type: 'bar',
            data: chartData.top_diagnoses,
            options: { responsive: true, maintainAspectRatio: false, indexAxis: 'y', plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true } } }
        });
    }

    // Demographics Pie Chart
    if (document.getElementById('demographicsChart') && chartData.patient_demographics) {
        new Chart(document.getElementById('demographicsChart'), {
            type: 'pie',
            data: chartData.patient_demographics,
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
        });
    }
});
</script>
@endpush
