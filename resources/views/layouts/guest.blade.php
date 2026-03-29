<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Barangay Health Center') }}</title>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">
    <div class="min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        {{-- Application Branding --}}
        <div class="mb-4 text-center">
            <a href="/" class="text-decoration-none">
                <div class="d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-heart-pulse-fill text-success fs-1"></i>
                    <div>
                        <h4 class="mb-0 fw-bold text-dark">Barangay Health Center</h4>
                        <small class="text-muted">Healthcare Management System</small>
                    </div>
                </div>
            </a>
        </div>

        {{-- Content Card --}}
        <div class="card shadow-sm border-0" style="width: 100%; max-width: 28rem;">
            <div class="card-body p-4">
                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>
