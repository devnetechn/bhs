<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Barangay Health Center') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-success" href="/">
                <i class="bi bi-heart-pulse-fill me-2"></i>Barangay Health Center
            </a>
            <div class="ms-auto">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-primary">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row min-vh-100 align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-3">SMS-Based Appointment & Health Record Management</h1>
                <p class="lead text-muted mb-4">A comprehensive digital healthcare management system for barangay health centers. Manage patient records, schedule appointments via SMS, track immunizations, and generate data-driven analytics reports.</p>
                <div class="d-flex gap-3">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary btn-lg">Go to Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Get Started</a>
                        <a href="{{ route('register') }}" class="btn btn-outline-secondary btn-lg">Create Account</a>
                    @endauth
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <div class="p-5">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body text-center">
                                    <i class="bi bi-people-fill text-primary" style="font-size: 2.5rem;"></i>
                                    <h6 class="mt-2">Patient Management</h6>
                                    <small class="text-muted">Digital patient records & profiles</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body text-center">
                                    <i class="bi bi-calendar-check-fill text-success" style="font-size: 2.5rem;"></i>
                                    <h6 class="mt-2">Appointments</h6>
                                    <small class="text-muted">SMS booking & reminders</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body text-center">
                                    <i class="bi bi-file-medical-fill text-info" style="font-size: 2.5rem;"></i>
                                    <h6 class="mt-2">Health Records</h6>
                                    <small class="text-muted">Electronic health records</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body text-center">
                                    <i class="bi bi-bar-chart-fill text-warning" style="font-size: 2.5rem;"></i>
                                    <h6 class="mt-2">Analytics</h6>
                                    <small class="text-muted">Decision support dashboards</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-white border-top py-3 mt-auto">
        <div class="container text-center text-muted small">
            &copy; {{ date('Y') }} Barangay Health Center Management System. All rights reserved.
        </div>
    </footer>
</body>
</html>
