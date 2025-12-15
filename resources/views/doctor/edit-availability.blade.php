@extends('layouts.app')

@section('title', 'Edit Availability Schedule')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h1>Edit Availability Schedule</h1>
            <p class="text-muted">Update your consultation hours and availability</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Edit Schedule</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('doctor.update-availability', $availability->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="date" class="form-label">Date *</label>
                            <input type="date" class="form-control @error('date') is-invalid @enderror" 
                                   id="date" name="date" required value="{{ $availability->date }}" min="{{ date('Y-m-d') }}">
                            @error('date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="start_time" class="form-label">Start Time *</label>
                                    <input type="time" class="form-control @error('start_time') is-invalid @enderror" 
                                           id="start_time" name="start_time" required value="{{ $availability->start_time }}">
                                    @error('start_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="end_time" class="form-label">End Time *</label>
                                    <input type="time" class="form-control @error('end_time') is-invalid @enderror" 
                                           id="end_time" name="end_time" required value="{{ $availability->end_time }}">
                                    @error('end_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="is_available" name="is_available" value="1" 
                                   {{ $availability->is_available ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_available">
                                Available on this date
                            </label>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3" 
                                      placeholder="Any special notes...">{{ $availability->notes }}</textarea>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-between">
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                            <a href="{{ route('doctor.availability') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">📋 Current Details</h5>
                </div>
                <div class="card-body">
                    <p><strong>Date:</strong><br>{{ \Carbon\Carbon::parse($availability->date)->format('l, F d, Y') }}</p>
                    <p><strong>Time:</strong><br>{{ \Carbon\Carbon::parse($availability->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($availability->end_time)->format('h:i A') }}</p>
                    <p><strong>Status:</strong><br><span class="badge bg-{{ $availability->is_available ? 'success' : 'danger' }}">{{ $availability->is_available ? 'Available' : 'Unavailable' }}</span></p>
                    @if($availability->notes)
                        <p><strong>Notes:</strong><br>{{ $availability->notes }}</p>
                    @endif
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">⚠️ Delete Schedule</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small">Click the button below to permanently delete this availability slot.</p>
                    <form action="{{ route('doctor.delete-availability', $availability->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Are you sure you want to delete this schedule? This action cannot be undone.')">Delete Schedule</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
