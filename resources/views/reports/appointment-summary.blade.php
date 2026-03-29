@extends('layouts.app')

@section('title', 'Appointment Summary')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('reports.index') }}" class="text-decoration-none">Reports</a></li>
    <li class="breadcrumb-item active">Appointment Summary</li>
@endsection

@section('content')
    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Appointment Summary Report</h1>
    </div>

    {{-- Date Range Filter --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('reports.appointment-summary') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label for="start_date" class="form-label">Start Date</label>
                        <input type="date" class="form-control" id="start_date" name="start_date"
                               value="{{ $startDate }}">
                    </div>
                    <div class="col-md-3">
                        <label for="end_date" class="form-label">End Date</label>
                        <input type="date" class="form-control" id="end_date" name="end_date"
                               value="{{ $endDate }}">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-secondary me-2">
                            <i class="bi bi-funnel me-1"></i> Filter
                        </button>
                        <a href="{{ route('reports.appointment-summary') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg me-1"></i> Clear
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Report Period & Total --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="text-muted">
            Reporting Period: <strong>{{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }}</strong>
            to <strong>{{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}</strong>
        </span>
        <span class="badge bg-primary fs-6">Total Appointments: {{ $data['total'] }}</span>
    </div>

    <div class="row g-3">
        {{-- By Status --}}
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="bi bi-check2-circle me-2"></i>By Status</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Status</th>
                                    <th class="text-end">Count</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($data['by_status'] as $status => $count)
                                    @php
                                        $statusColors = [
                                            'scheduled' => 'primary',
                                            'confirmed' => 'info',
                                            'in_progress' => 'warning',
                                            'completed' => 'success',
                                            'cancelled' => 'danger',
                                            'no_show' => 'secondary',
                                        ];
                                        $color = $statusColors[$status] ?? 'secondary';
                                    @endphp
                                    <tr>
                                        <td>
                                            <span class="badge bg-{{ $color }}">
                                                {{ ucfirst(str_replace('_', ' ', $status)) }}
                                            </span>
                                        </td>
                                        <td class="text-end">{{ $count }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center py-4 text-muted">No data available.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- By Type --}}
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="bi bi-tag me-2"></i>By Type</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Type</th>
                                    <th class="text-end">Count</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($data['by_type'] as $type => $count)
                                    <tr>
                                        <td>
                                            <span class="badge bg-info">
                                                {{ ucfirst(str_replace('_', ' ', $type)) }}
                                            </span>
                                        </td>
                                        <td class="text-end">{{ $count }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center py-4 text-muted">No data available.</td>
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
