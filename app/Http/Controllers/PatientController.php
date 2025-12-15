<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\DoctorAvailability;
use App\Models\User;
use Illuminate\Http\Request;

class PatientController extends DashboardController
{

    public function dashboard()
    {
        $this->authorize('patient');
        
        $user = auth()->user();
        $upcomingAppointments = Appointment::where('patient_id', $user->id)
            ->where('scheduled_at', '>=', now())
            ->where('status', '!=', 'cancelled')
            ->orderBy('scheduled_at')
            ->get();

        $pastAppointments = Appointment::where('patient_id', $user->id)
            ->where('scheduled_at', '<', now())
            ->orderBy('scheduled_at', 'desc')
            ->get();

        return view('patient.dashboard', compact('upcomingAppointments', 'pastAppointments'));
    }

    public function bookAppointment()
    {
        $this->authorize('patient');
        
        $doctors = User::where('role', 'doctor')->get();
        return view('patient.book-appointment', compact('doctors'));
    }

    public function storeAppointment(Request $request)
    {
        $this->authorize('patient');

        $validated = $request->validate([
            'doctor_id' => 'required|exists:users,id',
            'scheduled_at' => 'required|date|after:now',
            'reason' => 'required|string|max:500',
        ]);

        // Check if doctor exists and is available
        $doctor = User::findOrFail($validated['doctor_id']);
        if ($doctor->role !== 'doctor') {
            return back()->with('error', 'Selected user is not a doctor');
        }

        // Check for overlapping appointments
        $exists = Appointment::where('patient_id', auth()->id())
            ->where('scheduled_at', $validated['scheduled_at'])
            ->where('status', '!=', 'cancelled')
            ->exists();

        if ($exists) {
            return back()->with('error', 'You already have an appointment at this time');
        }

        $appointment = Appointment::create([
            'patient_id' => auth()->id(),
            'doctor_id' => $validated['doctor_id'],
            'scheduled_at' => $validated['scheduled_at'],
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

        AuditLog::logAction('create', 'Appointment', $appointment->id, ['status' => 'pending']);

        return redirect()->route('patient.dashboard')->with('success', 'Appointment request created successfully');
    }

    public function cancelAppointment(Appointment $appointment)
    {
        $this->authorize('patient');

        if ($appointment->patient_id !== auth()->id()) {
            abort(403);
        }

        if (!$appointment->canBeCancelled()) {
            return back()->with('error', 'Cannot cancel appointment within 24 hours of scheduled time');
        }

        $appointment->status = 'cancelled';
        $appointment->cancelled_at = now();
        $appointment->cancelled_by = auth()->user()->name;
        $appointment->save();

        AuditLog::logAction('cancel', 'Appointment', $appointment->id, ['previous_status' => 'confirmed']);

        return back()->with('success', 'Appointment cancelled successfully');
    }

    public function rescheduleAppointment(Appointment $appointment)
    {
        $this->authorize('patient');

        if ($appointment->patient_id !== auth()->id()) {
            abort(403);
        }

        if (!$appointment->canBeRescheduled()) {
            return back()->with('error', 'Cannot reschedule appointment within 24 hours of scheduled time');
        }

        $doctors = User::where('role', 'doctor')->get();
        return view('patient.reschedule-appointment', compact('appointment', 'doctors'));
    }

    public function updateRescheduleAppointment(Request $request, Appointment $appointment)
    {
        $this->authorize('patient');

        if ($appointment->patient_id !== auth()->id()) {
            abort(403);
        }

        if (!$appointment->canBeRescheduled()) {
            return back()->with('error', 'Cannot reschedule appointment within 24 hours of scheduled time');
        }

        $validated = $request->validate([
            'doctor_id' => 'required|exists:users,id',
            'scheduled_at' => 'required|date|after:now',
        ]);

        $oldSchedule = $appointment->scheduled_at;
        $appointment->doctor_id = $validated['doctor_id'];
        $appointment->scheduled_at = $validated['scheduled_at'];
        $appointment->status = 'pending';
        $appointment->save();

        AuditLog::logAction('reschedule', 'Appointment', $appointment->id, [
            'old_schedule' => $oldSchedule,
            'new_schedule' => $validated['scheduled_at'],
        ]);

        return redirect()->route('patient.dashboard')->with('success', 'Appointment rescheduled successfully');
    }

    public function viewAppointmentHistory()
    {
        $this->authorize('patient');

        $appointments = Appointment::where('patient_id', auth()->id())
            ->orderBy('scheduled_at', 'desc')
            ->paginate(15);

        return view('patient.appointment-history', compact('appointments'));
    }

    public function getAvailableSlots(Request $request)
    {
        $doctorId = $request->query('doctor_id');
        $date = $request->query('date');

        $availability = DoctorAvailability::where('doctor_id', $doctorId)
            ->where('date', $date)
            ->where('is_available', true)
            ->first();

        if (!$availability) {
            return response()->json(['available' => false]);
        }

        return response()->json([
            'available' => true,
            'start_time' => $availability->start_time,
            'end_time' => $availability->end_time,
        ]);
    }
}
