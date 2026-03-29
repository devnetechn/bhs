@extends('layouts.app')

@section('title', 'SMS Log Details')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('sms-logs.index') }}" class="text-decoration-none">SMS Logs</a></li>
    <li class="breadcrumb-item active">Details</li>
@endsection

@section('content')
    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">SMS Log Details</h1>
        <a href="{{ route('sms-logs.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to SMS Logs
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            {{-- SMS Details Card --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">SMS Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-semibold text-muted">Recipient Phone</div>
                        <div class="col-sm-8">{{ $smsLog->recipient_phone }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-semibold text-muted">Patient</div>
                        <div class="col-sm-8">{{ $smsLog->patient ? $smsLog->patient->full_name : '--' }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-semibold text-muted">Type</div>
                        <div class="col-sm-8">
                            @php
                                $typeBadges = [
                                    'appointment_reminder' => 'bg-info',
                                    'appointment_confirmation' => 'bg-primary',
                                    'immunization_reminder' => 'bg-warning text-dark',
                                    'prenatal_reminder' => 'bg-secondary',
                                    'general' => 'bg-dark',
                                    'booking_request' => 'bg-success',
                                ];
                                $badgeClass = $typeBadges[$smsLog->type] ?? 'bg-secondary';
                            @endphp
                            <span class="badge {{ $badgeClass }}">
                                {{ ucwords(str_replace('_', ' ', $smsLog->type)) }}
                            </span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-semibold text-muted">Direction</div>
                        <div class="col-sm-8">
                            @if ($smsLog->direction === 'outbound')
                                <span class="badge bg-light text-dark border">
                                    <i class="bi bi-arrow-up-right me-1"></i>Outbound
                                </span>
                            @else
                                <span class="badge bg-light text-dark border">
                                    <i class="bi bi-arrow-down-left me-1"></i>Inbound
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-semibold text-muted">Status</div>
                        <div class="col-sm-8">
                            @php
                                $statusBadges = [
                                    'pending' => 'bg-warning text-dark',
                                    'sent' => 'bg-info',
                                    'delivered' => 'bg-success',
                                    'failed' => 'bg-danger',
                                    'received' => 'bg-primary',
                                ];
                                $statusClass = $statusBadges[$smsLog->status] ?? 'bg-secondary';
                            @endphp
                            <span class="badge {{ $statusClass }}">
                                {{ ucfirst($smsLog->status) }}
                            </span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-semibold text-muted">Provider</div>
                        <div class="col-sm-8">{{ $smsLog->provider ?? '--' }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-semibold text-muted">Provider Message ID</div>
                        <div class="col-sm-8">
                            <code>{{ $smsLog->provider_message_id ?? '--' }}</code>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-semibold text-muted">Triggered By</div>
                        <div class="col-sm-8">{{ $smsLog->triggeredBy ? $smsLog->triggeredBy->name : '--' }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-semibold text-muted">Sent At</div>
                        <div class="col-sm-8">{{ $smsLog->sent_at ? $smsLog->sent_at->format('M d, Y h:i A') : '--' }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-semibold text-muted">Created At</div>
                        <div class="col-sm-8">{{ $smsLog->created_at->format('M d, Y h:i A') }}</div>
                    </div>

                    @if ($smsLog->error_message)
                        <div class="row mb-3">
                            <div class="col-sm-4 fw-semibold text-muted">Error Message</div>
                            <div class="col-sm-8">
                                <div class="alert alert-danger mb-0 py-2">
                                    {{ $smsLog->error_message }}
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            {{-- Message Content Card --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Message Content</h5>
                </div>
                <div class="card-body">
                    <div class="bg-light border rounded p-3" style="white-space: pre-wrap; word-wrap: break-word;">{{ $smsLog->message }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection
