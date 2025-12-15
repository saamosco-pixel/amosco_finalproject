@extends('layouts.app')

@section('title', 'Doctor Dashboard')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h1>Welcome, Dr. {{ auth()->user()->name }}!</h1>
            <p class="text-muted">Manage your appointments and availability</p>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Pending Requests</h5>
                    <h2 class="text-warning">{{ $pendingAppointments->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Confirmed Appointments</h5>
                    <h2 class="text-info">{{ $confirmedAppointments->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Completed Today</h5>
                    <h2 class="text-success">{{ $completedAppointments->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <a href="{{ route('doctor.availability') }}" class="btn btn-primary btn-lg w-100 h-100 d-flex align-items-center justify-content-center">
                Manage Availability
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <h3 class="mb-3">Pending Appointment Requests</h3>
            @if($pendingAppointments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Patient</th>
                                <th>Date & Time</th>
                                <th>Reason</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendingAppointments as $appointment)
                                <tr>
                                    <td>{{ $appointment->patient->name }}</td>
                                    <td>{{ $appointment->scheduled_at->format('M d, Y - h:i A') }}</td>
                                    <td>{{ $appointment->reason }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('doctor.confirm', $appointment) }}" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success">Confirm</button>
                                        </form>
                                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#declineModal{{ $appointment->id }}">Decline</button>

                                        <!-- Decline Modal -->
                                        <div class="modal fade" id="declineModal{{ $appointment->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Decline Appointment</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form method="POST" action="{{ route('doctor.decline', $appointment) }}">
                                                        @csrf
                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label for="reason{{ $appointment->id }}" class="form-label">Reason for Declining *</label>
                                                                <textarea class="form-control" id="reason{{ $appointment->id }}" name="reason" rows="3" required></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-danger">Decline Appointment</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info">No pending appointment requests.</div>
            @endif
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-12">
            <h3 class="mb-3">Confirmed Appointments</h3>
            @if($confirmedAppointments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Patient</th>
                                <th>Date & Time</th>
                                <th>Reason</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($confirmedAppointments as $appointment)
                                <tr>
                                    <td>{{ $appointment->patient->name }}</td>
                                    <td>{{ $appointment->scheduled_at->format('M d, Y - h:i A') }}</td>
                                    <td>{{ $appointment->reason }}</td>
                                    <td>
                                        <a href="{{ route('doctor.log-visit', $appointment) }}" class="btn btn-sm btn-primary">Log Visit</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info">No confirmed appointments.</div>
            @endif
        </div>
    </div>
</div>
@endsection
