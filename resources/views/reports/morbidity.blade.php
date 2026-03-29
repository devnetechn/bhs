@extends('layouts.app')

@section('title', 'Morbidity Report')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('reports.index') }}" class="text-decoration-none">Reports</a></li>
    <li class="breadcrumb-item active">Morbidity</li>
@endsection

@section('content')
    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Morbidity Report</h1>
        <a href="{{ route('reports.export-pdf', ['type' => 'morbidity', 'start_date' => $startDate, 'end_date' => $endDate]) }}"
           class="btn btn-danger">
            <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
        </a>
    </div>

    {{-- Date Range Filter --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('reports.morbidity') }}">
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
                        <a href="{{ route('reports.morbidity') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg me-1"></i> Clear
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Report Period --}}
    <div class="mb-3">
        <span class="text-muted">
            Reporting Period: <strong>{{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }}</strong>
            to <strong>{{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}</strong>
        </span>
    </div>

    {{-- Data Table --}}
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Diagnosis</th>
                            <th>ICD Code</th>
                            <th class="text-end">Case Count</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $index => $row)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $row->diagnosis_name }}</td>
                                <td><span class="badge bg-light text-dark border">{{ $row->icd_code ?? 'N/A' }}</span></td>
                                <td class="text-end">
                                    <span class="badge bg-danger">{{ $row->case_count }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    <i class="bi bi-clipboard-x fs-1 d-block mb-2"></i>
                                    No diagnosis records found for the selected period.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if($data->count())
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Total Cases</td>
                                <td class="text-end fw-bold">{{ $data->sum('case_count') }}</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>
@endsection
