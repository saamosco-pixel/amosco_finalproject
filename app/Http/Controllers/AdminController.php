<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends DashboardController
{

    public function dashboard()
    {
        $this->authorize('admin');

        $totalUsers = User::count();
        $totalAppointments = Appointment::count();
        $completedAppointments = Appointment::where('status', 'completed')->count();
        $cancelledAppointments = Appointment::where('status', 'cancelled')->count();

        $usersByRole = User::selectRaw('role, count(*) as count')
            ->groupBy('role')
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalAppointments',
            'completedAppointments',
            'cancelledAppointments',
            'usersByRole'
        ));
    }

    public function manageUsers()
    {
        $this->authorize('admin');

        $users = User::paginate(20);
        return view('admin.manage-users', compact('users'));
    }

    public function createUser()
    {
        $this->authorize('admin');

        return view('admin.create-user');
    }

    public function storeUser(Request $request)
    {
        $this->authorize('admin');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:patient,doctor,receptionist,admin',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
        ]);

        AuditLog::logAction('create_user', 'User', $user->id, [
            'role' => $validated['role'],
            'created_by' => auth()->user()->name,
        ]);

        return redirect()->route('admin.manage-users')->with('success', 'User created successfully');
    }

    public function editUser(User $user)
    {
        $this->authorize('admin');

        return view('admin.edit-user', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $this->authorize('admin');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:patient,doctor,receptionist,admin',
        ]);

        $oldData = $user->toArray();
        $user->update($validated);

        AuditLog::logAction('update_user', 'User', $user->id, [
            'old' => $oldData,
            'new' => $validated,
            'updated_by' => auth()->user()->name,
        ]);

        return redirect()->route('admin.manage-users')->with('success', 'User updated successfully');
    }

    public function deleteUser(User $user)
    {
        $this->authorize('admin');

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Cannot delete your own account');
        }

        AuditLog::logAction('delete_user', 'User', $user->id, [
            'deleted_by' => auth()->user()->name,
        ]);

        $user->delete();

        return redirect()->route('admin.manage-users')->with('success', 'User deleted successfully');
    }

    public function viewAuditLogs()
    {
        $this->authorize('admin');

        $auditLogs = AuditLog::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return view('admin.audit-logs', compact('auditLogs'));
    }

    public function enforceBusinessRules()
    {
        $this->authorize('admin');

        // Check for overlapping appointments
        $violations = [];

        $appointments = Appointment::where('status', '!=', 'cancelled')
            ->get()
            ->groupBy('doctor_id')
            ->filter(function ($group) {
                return $group->count() > 1;
            });

        foreach ($appointments as $doctorId => $doctorAppointments) {
            $sorted = $doctorAppointments->sortBy('scheduled_at');
            for ($i = 0; $i < $sorted->count() - 1; $i++) {
                if ($sorted[$i]->scheduled_at == $sorted[$i + 1]->scheduled_at) {
                    $violations[] = [
                        'type' => 'overlapping_appointments',
                        'doctor_id' => $doctorId,
                        'appointments' => [$sorted[$i]->id, $sorted[$i + 1]->id],
                    ];
                }
            }
        }

        // Ensure all appointments have linked patient and doctor records
        $orphanAppointments = Appointment::whereNull('patient_id')
            ->orWhereNull('doctor_id')
            ->count();

        if ($orphanAppointments > 0) {
            $violations[] = [
                'type' => 'orphan_appointments',
                'count' => $orphanAppointments,
            ];
        }

        // Convert to collection for blade compatibility
        $violations = collect($violations);

        return view('admin.business-rules', compact('violations'));
    }

    public function getSystemStats()
    {
        $this->authorize('admin');

        $stats = [
            'total_users' => User::count(),
            'users_by_role' => User::selectRaw('role, count(*) as count')->groupBy('role')->pluck('count', 'role'),
            'total_appointments' => Appointment::count(),
            'appointments_by_status' => Appointment::selectRaw('status, count(*) as count')->groupBy('status')->pluck('count', 'status'),
            'today_appointments' => Appointment::where('scheduled_at', '>=', now()->startOfDay())
                ->where('scheduled_at', '<=', now()->endOfDay())
                ->count(),
            'pending_appointments' => Appointment::where('status', 'pending')->count(),
            'total_audit_logs' => AuditLog::count(),
            'recent_logs' => AuditLog::orderBy('created_at', 'desc')->limit(10)->get(),
        ];

        return view('admin.system-stats', compact('stats'));
    }
}
