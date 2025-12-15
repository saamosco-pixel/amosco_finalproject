@extends('layouts.app')

@section('title', 'Patient Dashboard')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h1>Welcome, {{ auth()->user()->name }}!</h1>
            <p class="text-muted">Manage your medical appointments</p>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Upcoming Appointments</h5>
                    <h2 class="text-primary">{{ $upcomingAppointments->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Past Appointments</h5>
                    <h2 class="text-success">{{ $pastAppointments->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <a href="{{ route('patient.book') }}" class="btn btn-primary btn-lg w-100 h-100 d-flex align-items-center justify-content-center">
                <i class="fas fa-plus"></i> Book New Appointment
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <h3 class="mb-3">Upcoming Appointments</h3>
            @if($upcomingAppointments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Doctor</th>
                                <th>Date & Time</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($upcomingAppointments as $appointment)
                                <tr>
                                    <td>{{ $appointment->doctor->name ?? 'Unassigned' }}</td>
                                    <td>{{ $appointment->scheduled_at->format('M d, Y - h:i A') }}</td>
                                    <td>{{ $appointment->reason }}</td>
                                    <td>
                                        <span class="badge bg-{{ $appointment->status === 'confirmed' ? 'success' : ($appointment->status === 'pending' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($appointment->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($appointment->canBeRescheduled())
                                            <a href="{{ route('patient.reschedule', $appointment) }}" class="btn btn-sm btn-info">Reschedule</a>
                                        @endif
                                        @if($appointment->canBeCancelled())
                                            <form method="POST" action="{{ route('patient.cancel', $appointment) }}" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Cancel</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info">You have no upcoming appointments. <a href="{{ route('patient.book') }}">Book one now</a></div>
            @endif
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-12">
            <h3 class="mb-3">Recent Appointments</h3>
            @if($pastAppointments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Doctor</th>
                                <th>Date & Time</th>
                                <th>Reason</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pastAppointments as $appointment)
                                <tr>
                                    <td>{{ $appointment->doctor->name ?? 'N/A' }}</td>
                                    <td>{{ $appointment->scheduled_at->format('M d, Y - h:i A') }}</td>
                                    <td>{{ $appointment->reason }}</td>
                                    <td>
                                        <span class="badge bg-{{ $appointment->status === 'completed' ? 'success' : 'danger' }}">
                                            {{ ucfirst($appointment->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info">No past appointments yet.</div>
            @endif
        </div>
    </div>
</div>
@endsection
