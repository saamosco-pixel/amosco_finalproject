@extends('layouts.app')

@section('title', 'Reschedule Appointment')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">Reschedule Appointment</h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <strong>Current Appointment:</strong> {{ $appointment->scheduled_at->format('M d, Y - h:i A') }} with {{ $appointment->doctor->name ?? 'Unassigned' }}
                    </div>

                    <form method="POST" action="{{ route('patient.update-reschedule', $appointment) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="doctor_id" class="form-label">Select Doctor *</label>
                            <select class="form-control @error('doctor_id') is-invalid @enderror" id="doctor_id" name="doctor_id" required>
                                <option value="">Choose a doctor</option>
                                @foreach($doctors as $doctor)
                                    <option value="{{ $doctor->id }}" {{ old('doctor_id', $appointment->doctor_id) == $doctor->id ? 'selected' : '' }}>
                                        {{ $doctor->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('doctor_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="scheduled_at" class="form-label">New Appointment Date & Time *</label>
                            <input type="datetime-local" class="form-control @error('scheduled_at') is-invalid @enderror" 
                                   id="scheduled_at" name="scheduled_at" required value="{{ old('scheduled_at') }}">
                            @error('scheduled_at')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">You can only reschedule if more than 24 hours remain</small>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-primary w-100">Reschedule</button>
                            </div>
                            <div class="col-md-6">
                                <a href="{{ route('patient.dashboard') }}" class="btn btn-secondary w-100">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
