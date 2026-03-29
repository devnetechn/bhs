@extends('layouts.app')

@section('title', 'SMS Logs')

@section('breadcrumb')
    <li class="breadcrumb-item active">SMS Logs</li>
@endsection

@section('content')
    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">SMS Logs</h1>
    </div>

    {{-- Filter Card --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('sms-logs.index') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label for="type" class="form-label">Type</label>
                        <select class="form-select" id="type" name="type">
                            <option value="">All Types</option>
                            <option value="appointment_reminder" {{ request('type') === 'appointment_reminder' ? 'selected' : '' }}>Appointment Reminder</option>
                            <option value="appointment_confirmation" {{ request('type') === 'appointment_confirmation' ? 'selected' : '' }}>Appointment Confirmation</option>
                            <option value="immunization_reminder" {{ request('type') === 'immunization_reminder' ? 'selected' : '' }}>Immunization Reminder</option>
                            <option value="prenatal_reminder" {{ request('type') === 'prenatal_reminder' ? 'selected' : '' }}>Prenatal Reminder</option>
                            <option value="general" {{ request('type') === 'general' ? 'selected' : '' }}>General</option>
                            <option value="booking_request" {{ request('type') === 'booking_request' ? 'selected' : '' }}>Booking Request</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="">All Statuses</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="sent" {{ request('status') === 'sent' ? 'selected' : '' }}>Sent</option>
                            <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Delivered</option>
                            <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
                            <option value="received" {{ request('status') === 'received' ? 'selected' : '' }}>Received</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="direction" class="form-label">Direction</label>
                        <select class="form-select" id="direction" name="direction">
                            <option value="">All</option>
                            <option value="outbound" {{ request('direction') === 'outbound' ? 'selected' : '' }}>Outbound</option>
                            <option value="inbound" {{ request('direction') === 'inbound' ? 'selected' : '' }}>Inbound</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-secondary me-2">
                            <i class="bi bi-funnel me-1"></i> Filter
                        </button>
                        <a href="{{ route('sms-logs.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg me-1"></i> Clear
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- SMS Logs Table --}}
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Date/Time</th>
                            <th>Recipient</th>
                            <th>Patient</th>
                            <th>Type</th>
                            <th>Direction</th>
                            <th>Status</th>
                            <th>Provider</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logs as $log)
                            <tr>
                                <td>{{ $log->created_at->format('M d, Y h:i A') }}</td>
                                <td>{{ $log->recipient_phone }}</td>
                                <td>{{ $log->patient ? $log->patient->full_name : '--' }}</td>
                                <td>
                                    @php
                                        $typeBadges = [
                                            'appointment_reminder' => 'bg-info',
                                            'appointment_confirmation' => 'bg-primary',
                                            'immunization_reminder' => 'bg-warning text-dark',
                                            'prenatal_reminder' => 'bg-secondary',
                                            'general' => 'bg-dark',
                                            'booking_request' => 'bg-success',
                                        ];
                                        $badgeClass = $typeBadges[$log->type] ?? 'bg-secondary';
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">
                                        {{ ucwords(str_replace('_', ' ', $log->type)) }}
                                    </span>
                                </td>
                                <td>
                                    @if ($log->direction === 'outbound')
                                        <span class="badge bg-light text-dark border">
                                            <i class="bi bi-arrow-up-right me-1"></i>Outbound
                                        </span>
                                    @else
                                        <span class="badge bg-light text-dark border">
                                            <i class="bi bi-arrow-down-left me-1"></i>Inbound
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $statusBadges = [
                                            'pending' => 'bg-warning text-dark',
                                            'sent' => 'bg-info',
                                            'delivered' => 'bg-success',
                                            'failed' => 'bg-danger',
                                            'received' => 'bg-primary',
                                        ];
                                        $statusClass = $statusBadges[$log->status] ?? 'bg-secondary';
                                    @endphp
                                    <span class="badge {{ $statusClass }}">
                                        {{ ucfirst($log->status) }}
                                    </span>
                                </td>
                                <td>{{ $log->provider ?? '--' }}</td>
                                <td class="text-end">
                                    <a href="{{ route('sms-logs.show', $log) }}"
                                       class="btn btn-sm btn-outline-primary" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    <i class="bi bi-chat-dots fs-1 d-block mb-2"></i>
                                    No SMS logs found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($logs->hasPages())
            <div class="card-footer">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
@endsection
