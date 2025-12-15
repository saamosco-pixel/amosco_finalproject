@extends('layouts.app')

@section('title', 'Visit Logs')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h1>Visit Logs</h1>
            <p class="text-muted">View all recorded patient visits</p>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            @if($visitLogs->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Patient</th>
                                <th>Appointment Date</th>
                                <th>Logged Date</th>
                                <th>Diagnosis</th>
                                <th>Treatment</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($visitLogs as $log)
                                <tr>
                                    <td>{{ $log->appointment->patient->name }}</td>
                                    <td>{{ $log->appointment->scheduled_at->format('M d, Y - h:i A') }}</td>
                                    <td>{{ $log->created_at->format('M d, Y - h:i A') }}</td>
                                    <td>{{ Str::limit($log->diagnosis, 50) }}</td>
                                    <td>{{ Str::limit($log->treatment, 50) }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewModal{{ $log->id }}">
                                            View Details
                                        </button>

                                        <!-- View Modal -->
                                        <div class="modal fade" id="viewModal{{ $log->id }}" tabindex="-1">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Visit Log - {{ $log->appointment->patient->name }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label"><strong>Patient:</strong></label>
                                                            <p>{{ $log->appointment->patient->name }}</p>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label"><strong>Appointment:</strong></label>
                                                            <p>{{ $log->appointment->scheduled_at->format('M d, Y - h:i A') }}</p>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label"><strong>Reason for Visit:</strong></label>
                                                            <p>{{ $log->appointment->reason }}</p>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label"><strong>Diagnosis:</strong></label>
                                                            <p>{{ $log->diagnosis }}</p>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label"><strong>Treatment/Prescription:</strong></label>
                                                            <p>{{ $log->treatment }}</p>
                                                        </div>
                                                        @if($log->notes)
                                                            <div class="mb-3">
                                                                <label class="form-label"><strong>Notes:</strong></label>
                                                                <p>{{ $log->notes }}</p>
                                                            </div>
                                                        @endif
                                                        <div class="mb-3">
                                                            <label class="form-label"><strong>Logged:</strong></label>
                                                            <p>{{ $log->created_at->format('M d, Y - h:i A') }}</p>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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
                        @if ($visitLogs->onFirstPage())
                            <li class="page-item disabled"><span class="page-link">Previous</span></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $visitLogs->previousPageUrl() }}">Previous</a></li>
                        @endif

                        @foreach ($visitLogs->getUrlRange(1, $visitLogs->lastPage()) as $page => $url)
                            @if ($page == $visitLogs->currentPage())
                                <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                            @else
                                <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                            @endif
                        @endforeach

                        @if ($visitLogs->hasMorePages())
                            <li class="page-item"><a class="page-link" href="{{ $visitLogs->nextPageUrl() }}">Next</a></li>
                        @else
                            <li class="page-item disabled"><span class="page-link">Next</span></li>
                        @endif
                    </ul>
                </nav>
            @else
                <div class="alert alert-info">No visit logs recorded yet.</div>
            @endif
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <a href="{{ route('doctor.dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
</div>
@endsection
