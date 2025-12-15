@extends('layouts.app')

@section('title', 'Manage Appointments')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h1>Manage Appointments</h1>
            <p class="text-muted">View and manage all appointments</p>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <a href="{{ route('receptionist.book') }}" class="btn btn-primary">+ New Appointment</a>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            @if($appointments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Date & Time</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($appointments as $appointment)
                                <tr>
                                    <td>{{ $appointment->patient->name }}</td>
                                    <td>{{ $appointment->doctor->name ?? 'Unassigned' }}</td>
                                    <td>{{ $appointment->scheduled_at->format('M d, Y - h:i A') }}</td>
                                    <td>{{ Str::limit($appointment->reason, 30) }}</td>
                                    <td>
                                        <span class="badge bg-{{ 
                                            $appointment->status === 'confirmed' ? 'success' : 
                                            ($appointment->status === 'pending' ? 'warning' : 
                                            ($appointment->status === 'completed' ? 'info' : 'danger'))
                                        }}">
                                            {{ ucfirst($appointment->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('receptionist.edit', $appointment) }}" class="btn btn-sm btn-primary">Edit</a>
                                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#cancelModal{{ $appointment->id }}">Cancel</button>
                                        <a href="#" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#remindModal{{ $appointment->id }}">Remind</a>

                                        <!-- Cancel Modal -->
                                        <div class="modal fade" id="cancelModal{{ $appointment->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Cancel Appointment</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form method="POST" action="{{ route('receptionist.cancel', $appointment) }}">
                                                        @csrf
                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label for="reason{{ $appointment->id }}" class="form-label">Cancellation Reason *</label>
                                                                <textarea class="form-control" id="reason{{ $appointment->id }}" name="reason" rows="3" required></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-danger">Cancel Appointment</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Remind Modal -->
                                        <div class="modal fade" id="remindModal{{ $appointment->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Send Reminder</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>Send a reminder notification to {{ $appointment->patient->name }}?</p>
                                                        <p><strong>Appointment:</strong> {{ $appointment->scheduled_at->format('M d, Y - h:i A') }}</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        <form method="POST" action="{{ route('receptionist.send-reminder', $appointment) }}" style="display:inline;">
                                                            @csrf
                                                            <button type="submit" class="btn btn-primary">Send Reminder</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center">
                        @if ($appointments->onFirstPage())
                            <li class="page-item disabled"><span class="page-link">Previous</span></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $appointments->previousPageUrl() }}">Previous</a></li>
                        @endif

                        @foreach ($appointments->getUrlRange(1, $appointments->lastPage()) as $page => $url)
                            @if ($page == $appointments->currentPage())
                                <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                            @else
                                <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                            @endif
                        @endforeach

                        @if ($appointments->hasMorePages())
                            <li class="page-item"><a class="page-link" href="{{ $appointments->nextPageUrl() }}">Next</a></li>
                        @else
                            <li class="page-item disabled"><span class="page-link">Next</span></li>
                        @endif
                    </ul>
                </nav>
            @else
                <div class="alert alert-info">No appointments found.</div>
            @endif
        </div>
    </div>
</div>
@endsection
