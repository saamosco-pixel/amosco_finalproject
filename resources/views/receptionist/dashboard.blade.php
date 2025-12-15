@extends('layouts.app')

@section('title', 'Receptionist Dashboard')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h1>Welcome, {{ auth()->user()->name }}!</h1>
            <p class="text-muted">Manage appointments and assist patients</p>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Today's Appointments</h5>
                    <h2 class="text-primary">{{ $todayAppointments->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Pending Requests</h5>
                    <h2 class="text-warning">{{ $pendingRequests }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <a href="{{ route('receptionist.book') }}" class="btn btn-primary btn-lg w-100 h-100 d-flex align-items-center justify-content-center">
                <i class="fas fa-plus"></i> New Appointment
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <h3 class="mb-3">Today's Schedule</h3>
            @if($todayAppointments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>Time</th>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($todayAppointments as $appointment)
                                <tr>
                                    <td>{{ $appointment->scheduled_at->format('h:i A') }}</td>
                                    <td>{{ $appointment->patient->name }}</td>
                                    <td>{{ $appointment->doctor->name ?? 'Unassigned' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $appointment->status === 'confirmed' ? 'success' : 'warning' }}">
                                            {{ ucfirst($appointment->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info">No appointments scheduled for today.</div>
            @endif
        </div>

        <div class="col-md-6">
            <h3 class="mb-3">Upcoming Appointments</h3>
            @if($upcomingAppointments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($upcomingAppointments as $appointment)
                                <tr>
                                    <td>{{ $appointment->scheduled_at->format('M d') }}</td>
                                    <td>{{ $appointment->patient->name }}</td>
                                    <td>{{ $appointment->doctor->name ?? 'Unassigned' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $appointment->status === 'confirmed' ? 'success' : 'warning' }}">
                                            {{ ucfirst($appointment->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info">No upcoming appointments.</div>
            @endif
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <a href="{{ route('receptionist.manage-appointments') }}" class="btn btn-info">View All Appointments</a>
            <a href="{{ route('receptionist.walk-in-queue') }}" class="btn btn-warning">Walk-in Queue</a>
        </div>
    </div>
</div>
@endsection
