@extends('layouts.app')

@section('title', 'Maternal Care Statistics')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('reports.index') }}" class="text-decoration-none">Reports</a></li>
    <li class="breadcrumb-item active">Maternal Care</li>
@endsection

@section('content')
    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Maternal Care Statistics</h1>
        <a href="{{ route('reports.export-pdf', ['type' => 'maternal']) }}" class="btn btn-danger">
            <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
        </a>
    </div>

    {{-- Status Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm h-100 border-start border-4 border-primary">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle bg-primary bg-opacity-10 p-3 me-3">
                        <i class="bi bi-person-hearts text-primary fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Prenatal Patients</div>
                        <div class="h3 mb-0">{{ $data['total_prenatal'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100 border-start border-4 border-success">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle bg-success bg-opacity-10 p-3 me-3">
                        <i class="bi bi-balloon-heart text-success fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Delivered</div>
                        <div class="h3 mb-0">{{ $data['total_delivered'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100 border-start border-4 border-info">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle bg-info bg-opacity-10 p-3 me-3">
                        <i class="bi bi-heart-pulse text-info fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Postnatal Patients</div>
                        <div class="h3 mb-0">{{ $data['total_postnatal'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Delivery Type Stats --}}
    <div class="row g-3">
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle bg-warning bg-opacity-10 p-3 me-3">
                        <i class="bi bi-clipboard2-heart text-warning fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Normal Delivery</div>
                        <div class="h3 mb-0">{{ $data['normal_delivery'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle bg-danger bg-opacity-10 p-3 me-3">
                        <i class="bi bi-hospital text-danger fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Cesarean Delivery</div>
                        <div class="h3 mb-0">{{ $data['cesarean_delivery'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
