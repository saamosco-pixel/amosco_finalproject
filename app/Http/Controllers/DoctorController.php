<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\DoctorAvailability;
use App\Models\VisitLog;
use Illuminate\Http\Request;

class DoctorController extends DashboardController
{

    public function dashboard()
    {
        $this->authorize('doctor');

        $user = auth()->user();
        $pendingAppointments = Appointment::where('doctor_id', $user->id)
            ->where('status', 'pending')
            ->where('scheduled_at', '>=', now())
            ->orderBy('scheduled_at')
            ->get();

        $confirmedAppointments = Appointment::where('doctor_id', $user->id)
            ->where('status', 'confirmed')
            ->where('scheduled_at', '>=', now())
            ->orderBy('scheduled_at')
            ->get();

        $completedAppointments = Appointment::where('doctor_id', $user->id)
            ->where('status', 'completed')
            ->orderBy('scheduled_at', 'desc')
            ->limit(5)
            ->get();

        return view('doctor.dashboard', compact('pendingAppointments', 'confirmedAppointments', 'completedAppointments'));
    }

    public function manageAvailability()
    {
        $this->authorize('doctor');

        $user = auth()->user();
        $availability = DoctorAvailability::where('doctor_id', $user->id)
            ->orderBy('date', 'desc')
            ->paginate(20);

        return view('doctor.manage-availability', compact('availability'));
    }

    public function storeAvailability(Request $request)
    {
        $this->authorize('doctor');

        $validated = $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'is_available' => 'sometimes|boolean',
            'notes' => 'nullable|string|max:500',
        ]);

        $existingAvailability = DoctorAvailability::where('doctor_id', auth()->id())
            ->where('date', $validated['date'])
            ->first();

        if ($existingAvailability) {
            $existingAvailability->update($validated);
            AuditLog::logAction('update', 'DoctorAvailability', $existingAvailability->id, $validated);
        } else {
            $availability = DoctorAvailability::create([
                'doctor_id' => auth()->id(),
                ...$validated,
            ]);
            AuditLog::logAction('create', 'DoctorAvailability', $availability->id, $validated);
        }

        return back()->with('success', 'Availability schedule updated');
    }

    public function editAvailability($id)
    {
        $this->authorize('doctor');

        $availability = DoctorAvailability::findOrFail($id);

        if ($availability->doctor_id !== auth()->id()) {
            abort(403);
        }

        return view('doctor.edit-availability', compact('availability'));
    }

    public function updateAvailability(Request $request, $id)
    {
        $this->authorize('doctor');

        $availability = DoctorAvailability::findOrFail($id);

        if ($availability->doctor_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'is_available' => 'sometimes|boolean',
            'notes' => 'nullable|string|max:500',
        ]);

        $oldData = $availability->toArray();
        $availability->update($validated);

        AuditLog::logAction('update', 'DoctorAvailability', $availability->id, [
            'old' => $oldData,
            'new' => $validated,
        ]);

        return redirect()->route('doctor.availability')->with('success', 'Availability schedule updated successfully');
    }

    public function deleteAvailability($id)
    {
        $this->authorize('doctor');

        $availability = DoctorAvailability::findOrFail($id);

        if ($availability->doctor_id !== auth()->id()) {
            abort(403);
        }

        $availabilityId = $availability->id;
        $availability->delete();

        AuditLog::logAction('delete', 'DoctorAvailability', $availabilityId, ['date' => $availability->date]);

        return back()->with('success', 'Availability schedule deleted successfully');
    }


    public function confirmAppointment(Appointment $appointment)
    {
        $this->authorize('doctor');

        if ($appointment->doctor_id !== auth()->id()) {
            abort(403);
        }

        if ($appointment->status !== 'pending') {
            return back()->with('error', 'Only pending appointments can be confirmed');
        }

        $appointment->status = 'confirmed';
        $appointment->save();

        AuditLog::logAction('confirm', 'Appointment', $appointment->id, ['status' => 'confirmed']);

        return back()->with('success', 'Appointment confirmed');
    }

    public function declineAppointment(Request $request, Appointment $appointment)
    {
        $this->authorize('doctor');

        if ($appointment->doctor_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $appointment->status = 'cancelled';
        $appointment->cancellation_reason = $validated['reason'];
        $appointment->cancelled_at = now();
        $appointment->cancelled_by = auth()->user()->name;
        $appointment->save();

        AuditLog::logAction('decline', 'Appointment', $appointment->id, ['reason' => $validated['reason']]);

        return back()->with('success', 'Appointment declined');
    }

    public function logVisit(Appointment $appointment)
    {
        $this->authorize('doctor');

        if ($appointment->doctor_id !== auth()->id()) {
            abort(403);
        }

        if ($appointment->status !== 'confirmed') {
            return back()->with('error', 'Only confirmed appointments can be logged');
        }

        return view('doctor.log-visit', compact('appointment'));
    }

    public function storeVisitLog(Request $request, Appointment $appointment)
    {
        $this->authorize('doctor');

        if ($appointment->doctor_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'diagnosis' => 'required|string|max:1000',
            'treatment' => 'required|string|max:1000',
            'notes' => 'nullable|string|max:500',
        ]);

        // Check if visit log already exists
        $visitLog = VisitLog::where('appointment_id', $appointment->id)->first();
        
        if ($visitLog) {
            $visitLog->update($validated);
            AuditLog::logAction('update', 'VisitLog', $visitLog->id, $validated);
        } else {
            $visitLog = VisitLog::create([
                'appointment_id' => $appointment->id,
                'doctor_id' => auth()->id(),
                ...$validated,
            ]);
            AuditLog::logAction('create', 'VisitLog', $visitLog->id, $validated);
        }

        // Mark appointment as completed
        $appointment->status = 'completed';
        $appointment->save();

        return redirect()->route('doctor.dashboard')->with('success', 'Visit log created and appointment marked as completed');
    }

    public function viewVisitLogs()
    {
        $this->authorize('doctor');

        $user = auth()->user();
        $visitLogs = VisitLog::where('doctor_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('doctor.visit-logs', compact('visitLogs'));
    }
}
