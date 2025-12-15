<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

class ReceptionistController extends DashboardController
{

    public function dashboard()
    {
        $this->authorize('receptionist');

        $todayAppointments = Appointment::where('scheduled_at', '>=', now()->startOfDay())
            ->where('scheduled_at', '<', now()->endOfDay())
            ->orderBy('scheduled_at')
            ->get();

        $upcomingAppointments = Appointment::where('scheduled_at', '>=', now())
            ->where('status', '!=', 'cancelled')
            ->orderBy('scheduled_at')
            ->limit(10)
            ->get();

        $pendingRequests = Appointment::where('status', 'pending')
            ->where('scheduled_at', '>=', now())
            ->count();

        return view('receptionist.dashboard', compact('todayAppointments', 'upcomingAppointments', 'pendingRequests'));
    }

    public function manageAppointments()
    {
        $this->authorize('receptionist');

        $appointments = Appointment::with('patient', 'doctor')
            ->orderBy('scheduled_at', 'desc')
            ->paginate(20);

        return view('receptionist.manage-appointments', compact('appointments'));
    }

    public function bookAppointment()
    {
        $this->authorize('receptionist');

        $patients = User::where('role', 'patient')->get();
        $doctors = User::where('role', 'doctor')->get();

        return view('receptionist.book-appointment', compact('patients', 'doctors'));
    }

    public function storeAppointment(Request $request)
    {
        $this->authorize('receptionist');

        $validated = $request->validate([
            'patient_id' => 'required|exists:users,id',
            'doctor_id' => 'required|exists:users,id',
            'scheduled_at' => 'required|date|after:now',
            'reason' => 'required|string|max:500',
        ]);

        // Verify slot is available
        $existingAppointment = Appointment::where('doctor_id', $validated['doctor_id'])
            ->where('scheduled_at', $validated['scheduled_at'])
            ->where('status', '!=', 'cancelled')
            ->exists();

        if ($existingAppointment) {
            return back()->with('error', 'Doctor is not available at this time');
        }

        // Check patient has no overlapping appointments
        $patientConflict = Appointment::where('patient_id', $validated['patient_id'])
            ->where('scheduled_at', $validated['scheduled_at'])
            ->where('status', '!=', 'cancelled')
            ->exists();

        if ($patientConflict) {
            return back()->with('error', 'Patient already has an appointment at this time');
        }

        $appointment = Appointment::create([
            'patient_id' => $validated['patient_id'],
            'doctor_id' => $validated['doctor_id'],
            'scheduled_at' => $validated['scheduled_at'],
            'reason' => $validated['reason'],
            'status' => 'confirmed',
        ]);

        AuditLog::logAction('create', 'Appointment', $appointment->id, [
            'created_by' => auth()->user()->name,
            'status' => 'confirmed'
        ]);

        return redirect()->route('receptionist.manage-appointments')->with('success', 'Appointment booked successfully');
    }

    public function editAppointment(Appointment $appointment)
    {
        $this->authorize('receptionist');

        $patients = User::where('role', 'patient')->get();
        $doctors = User::where('role', 'doctor')->get();

        return view('receptionist.edit-appointment', compact('appointment', 'patients', 'doctors'));
    }

    public function updateAppointment(Request $request, Appointment $appointment)
    {
        $this->authorize('receptionist');

        $validated = $request->validate([
            'patient_id' => 'required|exists:users,id',
            'doctor_id' => 'required|exists:users,id',
            'scheduled_at' => 'required|date|after:now',
            'reason' => 'required|string|max:500',
            'status' => 'required|in:pending,confirmed,cancelled',
        ]);

        $oldData = $appointment->toArray();
        
        $appointment->update($validated);

        AuditLog::logAction('update', 'Appointment', $appointment->id, [
            'old' => $oldData,
            'new' => $validated,
            'modified_by' => auth()->user()->name,
        ]);

        return redirect()->route('receptionist.manage-appointments')->with('success', 'Appointment updated successfully');
    }

    public function cancelAppointment(Request $request, Appointment $appointment)
    {
        $this->authorize('receptionist');

        $validated = $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $appointment->status = 'cancelled';
        $appointment->cancellation_reason = $validated['reason'];
        $appointment->cancelled_at = now();
        $appointment->cancelled_by = auth()->user()->name;
        $appointment->save();

        AuditLog::logAction('cancel', 'Appointment', $appointment->id, [
            'cancelled_by' => auth()->user()->name,
            'reason' => $validated['reason'],
        ]);

        return back()->with('success', 'Appointment cancelled successfully');
    }

    public function sendReminder(Appointment $appointment)
    {
        $this->authorize('receptionist');

        // In a real application, this would send an actual notification
        AuditLog::logAction('send_reminder', 'Appointment', $appointment->id, [
            'sent_by' => auth()->user()->name,
        ]);

        return back()->with('success', 'Reminder sent to patient');
    }

    public function walkInQueue()
    {
        $this->authorize('receptionist');

        $walkIns = Appointment::where('status', 'pending')
            ->where('scheduled_at', '>=', now()->startOfDay())
            ->where('scheduled_at', '<=', now()->endOfDay())
            ->orderBy('created_at')
            ->get();

        return view('receptionist.walk-in-queue', compact('walkIns'));
    }

    public function assignWalkIn(Request $request, Appointment $appointment)
    {
        $this->authorize('receptionist');

        $validated = $request->validate([
            'doctor_id' => 'required|exists:users,id',
        ]);

        $appointment->doctor_id = $validated['doctor_id'];
        $appointment->status = 'confirmed';
        $appointment->save();

        AuditLog::logAction('assign_walkin', 'Appointment', $appointment->id, [
            'assigned_to' => User::find($validated['doctor_id'])->name,
            'assigned_by' => auth()->user()->name,
        ]);

        return back()->with('success', 'Walk-in patient assigned to doctor');
    }
}
