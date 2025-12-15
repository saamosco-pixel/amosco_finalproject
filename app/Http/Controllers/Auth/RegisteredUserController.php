<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the patient registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Display the staff registration view.
     */
    public function createStaff(): View
    {
        return view('auth.register-staff');
    }

    /**
     * Handle an incoming patient registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'patient', // Default role for new registrations
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('patient.dashboard');
    }

    /**
     * Handle an incoming staff registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function storeStaff(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:doctor,receptionist,admin'],
            'agree' => ['required', 'accepted'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        // Log the staff registration
        AuditLog::logAction('register_staff', 'User', $user->id, [
            'role' => $request->role,
            'registration_type' => 'self_registration',
        ]);

        event(new Registered($user));

        Auth::login($user);

        // Redirect to appropriate dashboard based on role
        return match($request->role) {
            'doctor' => redirect()->route('doctor.dashboard'),
            'receptionist' => redirect()->route('receptionist.dashboard'),
            'admin' => redirect()->route('admin.dashboard'),
            default => redirect()->route('patient.dashboard'),
        };
    }
}
