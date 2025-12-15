<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ReceptionistController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    // Patient Routes
    Route::middleware(['auth', 'patient'])->group(function () {
        Route::get('/patient/dashboard', [PatientController::class, 'dashboard'])->name('patient.dashboard');
        Route::get('/patient/book-appointment', [PatientController::class, 'bookAppointment'])->name('patient.book');
        Route::post('/patient/appointments', [PatientController::class, 'storeAppointment'])->name('patient.store');
        Route::post('/patient/appointments/{appointment}/cancel', [PatientController::class, 'cancelAppointment'])->name('patient.cancel');
        Route::get('/patient/appointments/{appointment}/reschedule', [PatientController::class, 'rescheduleAppointment'])->name('patient.reschedule');
        Route::put('/patient/appointments/{appointment}/reschedule', [PatientController::class, 'updateRescheduleAppointment'])->name('patient.update-reschedule');
        Route::get('/patient/appointment-history', [PatientController::class, 'viewAppointmentHistory'])->name('patient.history');
        Route::get('/api/available-slots', [PatientController::class, 'getAvailableSlots']);
    });

    // Doctor Routes
    Route::middleware(['auth', 'doctor'])->group(function () {
        Route::get('/doctor/dashboard', [DoctorController::class, 'dashboard'])->name('doctor.dashboard');
        Route::get('/doctor/availability', [DoctorController::class, 'manageAvailability'])->name('doctor.availability');
        Route::post('/doctor/availability', [DoctorController::class, 'storeAvailability'])->name('doctor.store-availability');
        Route::get('/doctor/availability/{id}/edit', [DoctorController::class, 'editAvailability'])->name('doctor.edit-availability');
        Route::put('/doctor/availability/{id}', [DoctorController::class, 'updateAvailability'])->name('doctor.update-availability');
        Route::delete('/doctor/availability/{id}', [DoctorController::class, 'deleteAvailability'])->name('doctor.delete-availability');
        Route::post('/doctor/appointments/{appointment}/confirm', [DoctorController::class, 'confirmAppointment'])->name('doctor.confirm');
        Route::post('/doctor/appointments/{appointment}/decline', [DoctorController::class, 'declineAppointment'])->name('doctor.decline');
        Route::get('/doctor/appointments/{appointment}/log-visit', [DoctorController::class, 'logVisit'])->name('doctor.log-visit');
        Route::post('/doctor/appointments/{appointment}/visit-log', [DoctorController::class, 'storeVisitLog'])->name('doctor.store-visit-log');
        Route::get('/doctor/visit-logs', [DoctorController::class, 'viewVisitLogs'])->name('doctor.visit-logs');
    });

    // Receptionist Routes
    Route::middleware(['auth', 'receptionist'])->group(function () {
        Route::get('/receptionist/dashboard', [ReceptionistController::class, 'dashboard'])->name('receptionist.dashboard');
        Route::get('/receptionist/appointments', [ReceptionistController::class, 'manageAppointments'])->name('receptionist.manage-appointments');
        Route::get('/receptionist/book-appointment', [ReceptionistController::class, 'bookAppointment'])->name('receptionist.book');
        Route::post('/receptionist/appointments', [ReceptionistController::class, 'storeAppointment'])->name('receptionist.store');
        Route::get('/receptionist/appointments/{appointment}/edit', [ReceptionistController::class, 'editAppointment'])->name('receptionist.edit');
        Route::put('/receptionist/appointments/{appointment}', [ReceptionistController::class, 'updateAppointment'])->name('receptionist.update');
        Route::post('/receptionist/appointments/{appointment}/cancel', [ReceptionistController::class, 'cancelAppointment'])->name('receptionist.cancel');
        Route::post('/receptionist/appointments/{appointment}/send-reminder', [ReceptionistController::class, 'sendReminder'])->name('receptionist.send-reminder');
        Route::get('/receptionist/walk-in-queue', [ReceptionistController::class, 'walkInQueue'])->name('receptionist.walk-in-queue');
        Route::post('/receptionist/walk-in/{appointment}/assign', [ReceptionistController::class, 'assignWalkIn'])->name('receptionist.assign-walkin');
    });

    // Admin Routes
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/admin/users', [AdminController::class, 'manageUsers'])->name('admin.manage-users');
        Route::get('/admin/users/create', [AdminController::class, 'createUser'])->name('admin.create-user');
        Route::post('/admin/users', [AdminController::class, 'storeUser'])->name('admin.store-user');
        Route::get('/admin/users/{user}/edit', [AdminController::class, 'editUser'])->name('admin.edit-user');
        Route::put('/admin/users/{user}', [AdminController::class, 'updateUser'])->name('admin.update-user');
        Route::delete('/admin/users/{user}', [AdminController::class, 'deleteUser'])->name('admin.delete-user');
        Route::get('/admin/audit-logs', [AdminController::class, 'viewAuditLogs'])->name('admin.audit-logs');
        Route::get('/admin/business-rules', [AdminController::class, 'enforceBusinessRules'])->name('admin.business-rules');
        Route::get('/admin/system-stats', [AdminController::class, 'getSystemStats'])->name('admin.system-stats');
    });
});

require __DIR__.'/auth.php';
