@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h1>Admin Dashboard</h1>
            <p class="text-muted">System overview and management</p>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Users</h5>
                    <h2 class="text-primary">{{ $totalUsers }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Appointments</h5>
                    <h2 class="text-info">{{ $totalAppointments }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Completed</h5>
                    <h2 class="text-success">{{ $completedAppointments }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Cancelled</h5>
                    <h2 class="text-danger">{{ $cancelledAppointments }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Users by Role</h5>
                </div>
                <div class="card-body">
                    @foreach($usersByRole as $role)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span>{{ ucfirst($role->role) }}s</span>
                                <strong>{{ $role->count }}</strong>
                            </div>
                            <div class="progress">
                                <div class="progress-bar" style="width: {{ ($role->count / $totalUsers * 100) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('admin.manage-users') }}" class="btn btn-primary w-100 mb-2">Manage Users</a>
                    <a href="{{ route('admin.create-user') }}" class="btn btn-success w-100 mb-2">Add New User</a>
                    <a href="{{ route('admin.audit-logs') }}" class="btn btn-info w-100 mb-2">View Audit Logs</a>
                    <a href="{{ route('admin.system-stats') }}" class="btn btn-secondary w-100">View System Stats</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="alert alert-info">
                <strong>System Information:</strong> The medical appointment scheduler is operational. Ensure all business rules are being enforced and audit logs are regularly reviewed.
            </div>
        </div>
    </div>
</div>
@endsection
