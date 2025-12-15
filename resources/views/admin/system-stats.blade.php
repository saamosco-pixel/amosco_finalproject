@extends('layouts.app')

@section('title', 'System Statistics')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h1>System Statistics</h1>
            <p class="text-muted">Detailed system performance and usage metrics</p>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Total Users</h6>
                    <h3>{{ $stats['total_users'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Total Appointments</h6>
                    <h3>{{ $stats['total_appointments'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Today's Appointments</h6>
                    <h3>{{ $stats['today_appointments'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Pending Requests</h6>
                    <h3>{{ $stats['pending_appointments'] }}</h3>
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
                    <table class="table table-sm">
                        <tbody>
                            @forelse($stats['users_by_role'] as $role => $count)
                                <tr>
                                    <td>{{ ucfirst($role) }}s</td>
                                    <td><strong>{{ $count }}</strong></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted">No data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Appointments by Status</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <tbody>
                            @forelse($stats['appointments_by_status'] as $status => $count)
                                <tr>
                                    <td>{{ ucfirst($status) }}</td>
                                    <td><strong>{{ $count }}</strong></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted">No data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Recent Activity (Last 10 Logs)</h5>
                </div>
                <div class="card-body">
                    @if($stats['recent_logs']->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Timestamp</th>
                                        <th>User</th>
                                        <th>Action</th>
                                        <th>Model</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($stats['recent_logs'] as $log)
                                        <tr>
                                            <td>{{ $log->created_at->format('M d H:i') }}</td>
                                            <td>{{ $log->user?->name ?? 'System' }}</td>
                                            <td>{{ ucfirst(str_replace('_', ' ', $log->action)) }}</td>
                                            <td>{{ $log->model }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted">No recent activity</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
</div>
@endsection
