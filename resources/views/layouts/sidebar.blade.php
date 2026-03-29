{{-- Sidebar Navigation --}}
<aside id="sidebar" class="sidebar bg-dark d-flex flex-column">
    {{-- Brand --}}
    <div class="sidebar-brand d-flex align-items-center gap-2">
        <i class="bi bi-heart-pulse-fill text-success fs-4"></i>
        <span>Barangay Health Center</span>
    </div>

    {{-- Navigation --}}
    <nav class="flex-grow-1 py-3 overflow-auto">
        {{-- MAIN --}}
        <div class="sidebar-heading">Main</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}"
                   class="nav-link {{ request()->routeIs('dashboard*') ? 'active' : '' }}">
                    <i class="bi bi-house"></i> Dashboard
                </a>
            </li>
        </ul>

        {{-- MANAGEMENT --}}
        <div class="sidebar-heading">Management</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ route('patients.index') }}"
                   class="nav-link {{ request()->routeIs('patients*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Patients
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('appointments.index') }}"
                   class="nav-link {{ request()->routeIs('appointments*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-event"></i> Appointments
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('medical-records.index') }}"
                   class="nav-link {{ request()->routeIs('medical-records*') || request()->routeIs('records*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard2-pulse"></i> Medical Records
                </a>
            </li>
        </ul>

        {{-- SMS --}}
        <div class="sidebar-heading">SMS</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ route('sms-logs.index') }}"
                   class="nav-link {{ request()->routeIs('sms-logs*') ? 'active' : '' }}">
                    <i class="bi bi-chat-dots"></i> SMS Logs
                </a>
            </li>
        </ul>

        {{-- REPORTS --}}
        <div class="sidebar-heading">Reports</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ route('analytics.index') }}"
                   class="nav-link {{ request()->routeIs('analytics*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart"></i> Analytics
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('reports.index') }}"
                   class="nav-link {{ request()->routeIs('reports*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text"></i> Reports
                </a>
            </li>
        </ul>

        {{-- ADMIN --}}
        @if (auth()->user()->hasRole('admin'))
            <div class="sidebar-heading">Admin</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="{{ route('admin.users.index') }}"
                       class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                        <i class="bi bi-person-gear"></i> User Management
                    </a>
                </li>
            </ul>
        @endif
    </nav>

    {{-- Logged-in User Info --}}
    <div class="border-top border-secondary px-3 py-3">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-person-circle text-light"></i>
            <div>
                <small class="text-white d-block lh-sm">{{ Auth::user()->name }}</small>
                <small class="text-white-50 d-block lh-sm">
                    {{ Auth::user()->role ?? 'Staff' }}
                </small>
            </div>
        </div>
    </div>
</aside>
