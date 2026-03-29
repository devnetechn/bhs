@extends('layouts.app')

@section('title', 'Appointment Calendar')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('appointments.index') }}" class="text-decoration-none">Appointments</a></li>
    <li class="breadcrumb-item active">Calendar</li>
@endsection

@section('content')
@php
    use Carbon\Carbon;

    $currentDate = Carbon::createFromDate($year, $month, 1);
    $daysInMonth = $currentDate->daysInMonth;
    $firstDayOfWeek = $currentDate->copy()->startOfMonth()->dayOfWeek; // 0=Sunday
    $lastDay = $currentDate->copy()->endOfMonth();

    $prevMonth = $currentDate->copy()->subMonth();
    $nextMonth = $currentDate->copy()->addMonth();

    $today = now()->format('Y-m-d');
    $dayNames = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
@endphp

{{-- Page Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Appointment Calendar</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-list-ul me-1"></i> List View
        </a>
        <a href="{{ route('appointments.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Schedule Appointment
        </a>
    </div>
</div>

{{-- Month Navigation --}}
<div class="card mb-4">
    <div class="card-body d-flex justify-content-between align-items-center py-2">
        <a href="{{ route('appointments.calendar', ['month' => $prevMonth->month, 'year' => $prevMonth->year]) }}"
           class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-chevron-left me-1"></i> {{ $prevMonth->format('M Y') }}
        </a>
        <h4 class="mb-0">{{ $currentDate->format('F Y') }}</h4>
        <a href="{{ route('appointments.calendar', ['month' => $nextMonth->month, 'year' => $nextMonth->year]) }}"
           class="btn btn-outline-secondary btn-sm">
            {{ $nextMonth->format('M Y') }} <i class="bi bi-chevron-right ms-1"></i>
        </a>
    </div>
</div>

{{-- Calendar Grid --}}
<div class="card">
    <div class="card-body p-0">
        {{-- Day Headers --}}
        <div class="row g-0 border-bottom">
            @foreach($dayNames as $dayName)
            <div class="col text-center py-2 fw-semibold bg-light {{ !$loop->last ? 'border-end' : '' }}">
                {{ $dayName }}
            </div>
            @endforeach
        </div>

        {{-- Calendar Cells --}}
        @php $dayCounter = 1; @endphp
        @for($week = 0; $week < 6; $week++)
            @if($dayCounter > $daysInMonth)
                @break
            @endif
            <div class="row g-0 {{ $dayCounter <= $daysInMonth ? 'border-bottom' : '' }}">
                @for($dow = 0; $dow < 7; $dow++)
                    @if(($week === 0 && $dow < $firstDayOfWeek) || $dayCounter > $daysInMonth)
                        {{-- Empty cell --}}
                        <div class="col calendar-cell border-end bg-light" style="min-height: 120px;">
                        </div>
                    @else
                        @php
                            $cellDate = Carbon::createFromDate($year, $month, $dayCounter)->format('Y-m-d');
                            $dayAppointments = $appointments->get($cellDate, collect());
                            $isToday = $cellDate === $today;
                            $dayCounter++;
                        @endphp
                        <div class="col calendar-cell {{ $dow !== 6 ? 'border-end' : '' }} {{ $isToday ? 'bg-light-subtle' : '' }}"
                             style="min-height: 120px; position: relative;">
                            <div class="p-2">
                                {{-- Day Number --}}
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-semibold {{ $isToday ? 'badge bg-primary rounded-pill' : '' }}">
                                        {{ $dayCounter - 1 }}
                                    </span>
                                    @if($dayAppointments->isNotEmpty())
                                        <span class="badge bg-secondary rounded-pill" title="{{ $dayAppointments->count() }} appointment(s)">
                                            {{ $dayAppointments->count() }}
                                        </span>
                                    @endif
                                </div>

                                {{-- Appointment List (show up to 3) --}}
                                @foreach($dayAppointments->take(3) as $appt)
                                    @php
                                        $statusColors = [
                                            'scheduled'   => 'primary',
                                            'confirmed'   => 'info',
                                            'in_progress' => 'warning',
                                            'completed'   => 'success',
                                            'cancelled'   => 'danger',
                                            'no_show'     => 'secondary',
                                        ];
                                        $color = $statusColors[$appt->status] ?? 'secondary';
                                    @endphp
                                    <a href="{{ route('appointments.show', $appt) }}"
                                       class="d-block text-decoration-none mb-1 small text-truncate border-start border-3 border-{{ $color }} ps-1"
                                       title="{{ Carbon::parse($appt->appointment_time)->format('h:i A') }} - {{ $appt->patient->last_name ?? 'N/A' }}, {{ $appt->patient->first_name ?? '' }}">
                                        <span class="text-muted">{{ Carbon::parse($appt->appointment_time)->format('h:i A') }}</span>
                                        <span class="text-dark">{{ $appt->patient->last_name ?? 'N/A' }}</span>
                                    </a>
                                @endforeach

                                @if($dayAppointments->count() > 3)
                                    <a href="{{ route('appointments.index', ['date_from' => $cellDate, 'date_to' => $cellDate]) }}"
                                       class="d-block small text-primary text-decoration-none">
                                        + {{ $dayAppointments->count() - 3 }} more
                                    </a>
                                @endif

                                @if($dayAppointments->isEmpty() && $cellDate >= $today)
                                    {{-- Empty day - no visual clutter --}}
                                @endif
                            </div>
                        </div>
                    @endif
                @endfor
            </div>
        @endfor
    </div>
</div>

{{-- Legend --}}
<div class="card mt-3">
    <div class="card-body py-2">
        <div class="d-flex flex-wrap gap-3 align-items-center">
            <small class="fw-semibold text-muted">Status Legend:</small>
            <span class="d-flex align-items-center gap-1"><span class="badge bg-primary">&nbsp;</span> <small>Scheduled</small></span>
            <span class="d-flex align-items-center gap-1"><span class="badge bg-info">&nbsp;</span> <small>Confirmed</small></span>
            <span class="d-flex align-items-center gap-1"><span class="badge bg-warning">&nbsp;</span> <small>In Progress</small></span>
            <span class="d-flex align-items-center gap-1"><span class="badge bg-success">&nbsp;</span> <small>Completed</small></span>
            <span class="d-flex align-items-center gap-1"><span class="badge bg-secondary">&nbsp;</span> <small>No Show</small></span>
        </div>
    </div>
</div>
@endsection
