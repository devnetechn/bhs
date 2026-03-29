@extends('layouts.app')

@section('title', 'View User')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">User Details</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">{{ $user->name }}</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Full Name</div>
                    <div class="col-sm-8">{{ $user->name }}</div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Email</div>
                    <div class="col-sm-8">{{ $user->email }}</div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Phone</div>
                    <div class="col-sm-8">{{ $user->phone ?? '-' }}</div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Position</div>
                    <div class="col-sm-8">{{ $user->position ?? '-' }}</div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">License Number</div>
                    <div class="col-sm-8">{{ $user->license_number ?? '-' }}</div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Role(s)</div>
                    <div class="col-sm-8">
                        @foreach($user->roles as $role)
                            <span class="badge bg-primary">{{ $role->display_name }}</span>
                        @endforeach
                    </div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Status</div>
                    <div class="col-sm-8">
                        <span class="badge bg-{{ $user->is_active ? 'success' : 'danger' }}">
                            {{ $user->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Joined Date</div>
                    <div class="col-sm-8">{{ $user->created_at->format('F j, Y g:i A') }}</div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-sm-4 text-muted">Last Updated</div>
                    <div class="col-sm-8">{{ $user->updated_at->format('F j, Y g:i A') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
