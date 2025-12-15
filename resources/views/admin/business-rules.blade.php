@extends('layouts.app')

@section('title', ' - Admin Dashboard')

@section('content')
<div class="main-content">
    <div class="row mb-4">
        <div class="col-12">
            <h2>Business Rules Compliance</h2>
            <p class="text-muted">Monitor and enforce business rules across the system</p>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            @if($violations->isEmpty())
                <div class="alert alert-success">
                    <h4 class="alert-heading">✓ All Rules Compliant</h4>
                    <p>The system is in compliance with all business rules.</p>
                </div>
            @else
                <div class="alert alert-danger">
                    <h4 class="alert-heading">⚠ Violations Detected</h4>
                    <p>{{ count($violations) }} violation(s) found. See details below.</p>
                </div>
            @endif
        </div>
    </div>

    @if(!$violations->isEmpty())
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Detected Violations</h5>
                    </div>
                    <div class="card-body">
                        @foreach($violations as $violation)
                            <div class="card mb-3" style="border-left: 4px solid #dc3545;">
                                @if($violation['type'] === 'overlapping_appointments')
                                    <div class="card-body">
                                        <h6 class="card-title text-danger">Overlapping Appointments</h6>
                                        <p class="card-text">
                                            <strong>Doctor ID:</strong> {{ $violation['doctor_id'] }}<br>
                                            <strong>Appointment IDs:</strong> {{ implode(', ', $violation['appointments']) }}
                                        </p>
                                        <p class="text-muted">Two or more appointments scheduled at the same time for the same doctor.</p>
                                    </div>
                                @elseif($violation['type'] === 'orphan_appointments')
                                    <div class="card-body">
                                        <h6 class="card-title text-danger">Orphan Appointments</h6>
                                        <p class="card-text">
                                            <strong>Count:</strong> {{ $violation['count'] }} appointment(s)
                                        </p>
                                        <p class="text-muted">Appointments missing patient or doctor references.</p>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center">
                        <p class="text-muted">✓ No business rule violations detected</p>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
