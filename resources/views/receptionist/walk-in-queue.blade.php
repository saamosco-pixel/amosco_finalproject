@extends('layouts.app')

@section('title', 'Walk-in Queue')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h1>Walk-in Queue Management</h1>
            <p class="text-muted">Manage walk-in patients and assign them to doctors</p>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            @if($walkIns->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Position</th>
                                <th>Patient Name</th>
                                <th>Arrived</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th>Assign Doctor</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($walkIns as $index => $walkIn)
                                <tr>
                                    <td>
                                        <h5><span class="badge bg-info">{{ $index + 1 }}</span></h5>
                                    </td>
                                    <td>{{ $walkIn->patient->name }}</td>
                                    <td>{{ $walkIn->created_at->format('H:i A') }}</td>
                                    <td>{{ Str::limit($walkIn->reason, 30) }}</td>
                                    <td>
                                        <span class="badge bg-warning">Waiting</span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#assignModal{{ $walkIn->id }}">
                                            Assign
                                        </button>

                                        <!-- Assign Modal -->
                                        <div class="modal fade" id="assignModal{{ $walkIn->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Assign Doctor</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form method="POST" action="{{ route('receptionist.assign-walkin', $walkIn) }}">
                                                        @csrf
                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label for="doctor_id{{ $walkIn->id }}" class="form-label">Select Doctor *</label>
                                                                <select class="form-control" id="doctor_id{{ $walkIn->id }}" name="doctor_id" required>
                                                                    <option value="">Choose a doctor</option>
                                                                    @foreach(App\Models\User::where('role', 'doctor')->get() as $doctor)
                                                                        <option value="{{ $doctor->id }}">{{ $doctor->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="mb-3">
                                                                <strong>Patient:</strong> {{ $walkIn->patient->name }}<br>
                                                                <strong>Reason:</strong> {{ $walkIn->reason }}<br>
                                                                <strong>Arrived:</strong> {{ $walkIn->created_at->format('M d, Y - h:i A') }}
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-primary">Assign Doctor</button>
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
                <div class="alert alert-info">No walk-in patients in queue.</div>
            @endif
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <a href="{{ route('receptionist.dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
</div>
@endsection
