# Medical Appointment Scheduler - Quick Reference Guide

## 🚀 Quick Start (5 Minutes)

```bash
# 1. Install & setup
composer install && npm install
php artisan key:generate && php artisan migrate

# 2. Create test users (in php artisan tinker)
$admin = App\Models\User::create(['name' => 'Admin', 'email' => 'admin@test.com', 'password' => bcrypt('password'), 'role' => 'admin']);
$doctor = App\Models\User::create(['name' => 'Dr. John', 'email' => 'doctor@test.com', 'password' => bcrypt('password'), 'role' => 'doctor']);
$patient = App\Models\User::create(['name' => 'Jane Patient', 'email' => 'patient@test.com', 'password' => bcrypt('password'), 'role' => 'patient']);

# 3. Run server
php artisan serve    # Server runs on http://localhost:8000
npm run dev          # Compile assets
```

## 🔐 Demo Account Credentials

| Role | Email | Password |
|------|-------|----------|
| **Admin** | admin@test.com | password |
| **Doctor** | doctor@test.com | password |
| **Patient** | patient@test.com | password |
| **Receptionist** | receptionist@test.com | password |

## 📱 Simplified Login & Registration

### Login Page
- **URL:** `http://localhost:8000/login`
- No role selection needed
- Auto-redirects to correct dashboard
- Demo credentials visible

### Patient Registration Page  
- **URL:** `http://localhost:8000/register`
- 3 fields: Name, Email, Password
- Self-register as Patient only

### Staff Registration Page ✨ NEW
- **URL:** `http://localhost:8000/register-staff`
- 4 fields: Name, Email, Password, Role Selection
- Self-register as: **Doctor**, **Receptionist**, or **Admin**
- Auto-redirects to role dashboard

### Welcome Page
- **URL:** `http://localhost:8000`
- Shows all demo credentials
- Quick buttons for all registration types
- "Sign In" button for existing users

## 👥 User Roles & Permissions Matrix

| Feature | Patient | Doctor | Receptionist | Admin |
|---------|---------|--------|--------------|-------|
| Book Appointment | ✅ (Own) | - | ✅ (All) | ✅ (All) |
| View Appointments | ✅ (Own) | ✅ (Assigned) | ✅ (All) | ✅ (All) |
| Confirm/Decline | - | ✅ (Own) | ✅ (All) | ✅ (All) |
| Set Availability | - | ✅ (Own) | - | - |
| Log Visit | - | ✅ (Own) | - | - |
| Cancel Appointment | ✅ (Own, 24h) | - | ✅ (Any) | ✅ (Any) |
| Manage Users | - | - | - | ✅ |
| View Audit Logs | - | - | - | ✅ |
| Check Business Rules | - | - | - | ✅ |

## 📊 Appointment Status Flow

```
┌─────────────┐
│   Pending   │ (Patient/Receptionist creates)
└──────┬──────┘
       │
       ├─→ Confirmed (Doctor confirms)
       │        │
       │        └─→ Completed (Doctor logs visit)
       │
       └─→ Cancelled (Any role can cancel)
```

## 🔑 Key Routes Cheat Sheet

### Patient
```
GET  /patient/dashboard              # Main dashboard
GET  /patient/book-appointment       # Booking form
POST /patient/appointments           # Create booking
POST /patient/appointments/{id}/cancel
GET  /patient/appointment-history
```

### Doctor
```
GET  /doctor/dashboard              # Main dashboard
POST /doctor/availability           # Save schedule
POST /doctor/appointments/{id}/confirm
GET  /doctor/appointments/{id}/log-visit
POST /doctor/appointments/{id}/visit-log
```

### Receptionist
```
GET  /receptionist/dashboard
GET  /receptionist/appointments
POST /receptionist/appointments
GET  /receptionist/walk-in-queue
POST /receptionist/walk-in/{id}/assign
```

### Admin
```
GET  /admin/dashboard
GET  /admin/users
POST /admin/users
GET  /admin/audit-logs
GET  /admin/business-rules
```

## 🗂️ Model Relationships

```php
// User relationships
User::with('appointmentsAsPatient', 'appointmentsAsDoctor', 'availability');

// Appointment relationships
Appointment::with('patient', 'doctor', 'visitLog');

// Get all appointments for logged-in patient
auth()->user()->appointmentsAsPatient;

// Get all appointments for logged-in doctor
auth()->user()->appointmentsAsDoctor;
```

## 💾 Common Database Queries

```php
// View latest audit logs
App\Models\AuditLog::latest()->limit(20)->get();

// Find pending appointments
App\Models\Appointment::where('status', 'pending')->get();

// Get doctor's schedule
App\Models\DoctorAvailability::where('doctor_id', $doctorId)->get();

// Find appointment by patient
App\Models\Appointment::where('patient_id', auth()->id())->get();
```

## 🔐 Authentication

### Login Flow
```
User visits /login
↓
Submits credentials
↓
AuthenticatedSessionController::store()
↓
Authenticates user
↓
Redirects based on role:
  - Patient → /patient/dashboard
  - Doctor → /doctor/dashboard
  - Receptionist → /receptionist/dashboard
  - Admin → /admin/dashboard
```

### Register Flow
```
User visits /register
↓
Submits registration form
↓
RegisteredUserController::store()
↓
Creates User with role='patient'
↓
Auto-logs in and redirects to /patient/dashboard
```

## 🛡️ Middleware Protection

```php
// Routes protected by middleware
Route::middleware(['auth', 'patient'])->group(function () {
    // Patient only routes
});

Route::middleware(['auth', 'doctor'])->group(function () {
    // Doctor only routes
});

Route::middleware(['auth', 'receptionist'])->group(function () {
    // Receptionist only routes
});

Route::middleware(['auth', 'admin'])->group(function () {
    // Admin only routes
});
```

## ✔️ Business Rules Validation

```php
// 24-hour rule enforcement
if (!$appointment->canBeCancelled()) {
    return back()->with('error', 'Cannot cancel within 24 hours');
}

// Check doctor availability
$available = DoctorAvailability::where('doctor_id', $doctorId)
    ->where('date', $date)
    ->where('is_available', true)
    ->exists();

// Prevent double-booking
$exists = Appointment::where('doctor_id', $doctorId)
    ->where('scheduled_at', $appointmentTime)
    ->where('status', '!=', 'cancelled')
    ->exists();
```

## 📝 Audit Logging Pattern

Every action that modifies data should log:
```php
AuditLog::logAction(
    'action_name',              // 'create', 'update', 'cancel', etc.
    'Model',                    // 'Appointment', 'User', etc.
    $modelId,                   // ID of the affected record
    ['field' => 'newValue']     // Optional: array of changes
);
```

Example:
```php
AuditLog::logAction('create', 'Appointment', $appointment->id, [
    'status' => 'pending'
]);
```

## 🧪 Testing Common Scenarios

### Test Patient Booking
```
1. Login as patient
2. Click "Book New Appointment"
3. Select doctor, date/time, reason
4. Submit → View in dashboard
```

### Test 24-Hour Rule
```
1. Create appointment for tomorrow
2. Try to cancel → Should fail with error
3. Create appointment for 26 hours from now
4. Try to cancel → Should succeed
```

### Test Doctor Availability
```
1. Login as doctor
2. Add availability: 2025-01-15, 09:00-17:00
3. Logout, login as patient
4. Only see that doctor/date as available
```

### Test Walk-In Queue
```
1. Create pending appointment for today
2. Login as receptionist
3. Go to Walk-in Queue
4. Assign to available doctor
5. Verify status changed to 'confirmed'
```

## 🐛 Quick Debugging

### Check User Roles
```bash
php artisan tinker
App\Models\User::all(['id', 'email', 'role']);
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:cache
php artisan route:cache
```

### View Latest Log
```php
// In tinker
App\Models\AuditLog::latest()->first();
```

### Reset Database
```bash
php artisan migrate:refresh      # Drop and recreate
php artisan migrate:refresh --seed  # With seeders
```

## 📱 UI Components Reference

### Button Classes (Bootstrap 5)
```html
<button class="btn btn-primary">Primary</button>
<button class="btn btn-success">Success</button>
<button class="btn btn-danger">Danger</button>
<button class="btn btn-warning">Warning</button>
<button class="btn btn-info">Info</button>
```

### Alert Classes
```html
<div class="alert alert-success">Success message</div>
<div class="alert alert-danger">Error message</div>
<div class="alert alert-warning">Warning message</div>
<div class="alert alert-info">Info message</div>
```

### Badge Classes
```html
<span class="badge bg-success">Confirmed</span>
<span class="badge bg-warning">Pending</span>
<span class="badge bg-danger">Cancelled</span>
<span class="badge bg-primary">Completed</span>
```

## 🔗 Important Files

| File | Purpose |
|------|---------|
| `routes/web.php` | All route definitions |
| `app/Http/Controllers/*` | Business logic |
| `app/Models/*` | Data models & relationships |
| `resources/views/*/` | User interface |
| `database/migrations/*` | Database structure |
| `bootstrap/app.php` | Middleware registration |

## 📞 Common Commands

```bash
# Artisan commands
php artisan serve                    # Start dev server
php artisan tinker                   # Interactive shell
php artisan migrate                  # Run migrations
php artisan migrate:refresh          # Reset database
php artisan cache:clear              # Clear cache
php artisan route:list               # Show all routes

# Composer
composer install                     # Install dependencies
composer update                      # Update packages
composer require package/name        # Add package

# NPM
npm install                          # Install JS dependencies
npm run dev                          # Watch assets
npm run build                        # Build for production
```

## 🎯 Development Workflow

1. **Make changes** → Create/edit files
2. **Test changes** → Browse to affected page
3. **Log actions** → Add AuditLog calls
4. **Update routes** → Add to routes/web.php
5. **Create view** → Add Blade template
6. **Deploy** → Push to production

---

**Last Updated**: December 15, 2025 | Quick Reference v1.0
