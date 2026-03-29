@extends('layouts.app')

@section('title', 'Patient Demographics')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('reports.index') }}" class="text-decoration-none">Reports</a></li>
    <li class="breadcrumb-item active">Demographics</li>
@endsection

@section('content')
    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Patient Demographics Report</h1>
        <a href="{{ route('reports.export-pdf', ['type' => 'demographics']) }}" class="btn btn-danger">
            <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
        </a>
    </div>

    {{-- Charts Row --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="bi bi-bar-chart me-2"></i>Age Distribution</h6>
                </div>
                <div class="card-body">
                    <canvas id="ageDistributionChart" height="300"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="bi bi-pie-chart me-2"></i>Sex Distribution</h6>
                </div>
                <div class="card-body">
                    <canvas id="sexDistributionChart" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Barangay Table --}}
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h6 class="mb-0"><i class="bi bi-geo-alt me-2"></i>Patients by Barangay (Top 15)</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Barangay</th>
                            <th class="text-end">Patient Count</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($barangayData as $index => $row)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $row['barangay'] ?? 'Unknown' }}</td>
                                <td class="text-end">
                                    <span class="badge bg-primary">{{ $row['count'] }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted">
                                    <i class="bi bi-geo fs-1 d-block mb-2"></i>
                                    No barangay data available.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ageData = @json($ageData);
    const sexData = @json($sexData);

    // Age Distribution Bar Chart
    if (document.getElementById('ageDistributionChart') && ageData.labels.length) {
        new Chart(document.getElementById('ageDistributionChart'), {
            type: 'bar',
            data: ageData,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, title: { display: true, text: 'Number of Patients' } },
                    x: { title: { display: true, text: 'Age Group' } }
                }
            }
        });
    }

    // Sex Distribution Pie Chart
    if (document.getElementById('sexDistributionChart') && sexData.labels.length) {
        new Chart(document.getElementById('sexDistributionChart'), {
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
