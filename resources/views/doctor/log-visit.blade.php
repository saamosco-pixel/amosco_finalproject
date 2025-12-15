@extends('layouts.app')

@section('title', 'Log Visit')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">Log Appointment Visit</h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <strong>Patient:</strong> {{ $appointment->patient->name }} <br>
                        <strong>Appointment:</strong> {{ $appointment->scheduled_at->format('M d, Y - h:i A') }} <br>
                        <strong>Reason:</strong> {{ $appointment->reason }}
                    </div>

                    <form method="POST" action="{{ route('doctor.store-visit-log', $appointment) }}">
                        @csrf

                        <div class="mb-3">
                            <label for="diagnosis" class="form-label">Diagnosis *</label>
                            <textarea class="form-control @error('diagnosis') is-invalid @enderror" id="diagnosis" 
                                      name="diagnosis" rows="4" required placeholder="Enter diagnosis...">{{ old('diagnosis') }}</textarea>
                            @error('diagnosis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="treatment" class="form-label">Treatment/Prescription *</label>
                            <textarea class="form-control @error('treatment') is-invalid @enderror" id="treatment" 
                                      name="treatment" rows="4" required placeholder="Enter treatment details...">{{ old('treatment') }}</textarea>
                            @error('treatment')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Additional Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" 
                                      name="notes" rows="3" placeholder="Any additional notes...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-primary w-100">Complete & Log Visit</button>
                            </div>
                            <div class="col-md-6">
                                <a href="{{ route('doctor.dashboard') }}" class="btn btn-secondary w-100">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
