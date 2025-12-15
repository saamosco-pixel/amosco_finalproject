@extends('layouts.app')

@section('title', 'Appointment History')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h1>My Appointment History</h1>
            <p class="text-muted">View all your past and upcoming appointments</p>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            @if($appointments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Doctor</th>
                                <th>Date & Time</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($appointments as $appointment)
                                <tr>
                                    <td>{{ $appointment->doctor->name ?? 'Unassigned' }}</td>
                                    <td>{{ $appointment->scheduled_at->format('M d, Y - h:i A') }}</td>
                                    <td>{{ $appointment->reason }}</td>
                                    <td>
                                        <span class="badge bg-{{ 
                                            $appointment->status === 'completed' ? 'success' : 
                                            ($appointment->status === 'confirmed' ? 'info' : 
                                            ($appointment->status === 'cancelled' ? 'danger' : 'warning'))
                                        }}">
                                            {{ ucfirst($appointment->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($appointment->cancellation_reason)
                                            <small class="text-muted">Cancelled: {{ $appointment->cancellation_reason }}</small>
                                        @else
                                            -
                                        @endif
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
                <div class="alert alert-info">You have no appointments yet.</div>
            @endif
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <a href="{{ route('patient.dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
</div>
@endsection
