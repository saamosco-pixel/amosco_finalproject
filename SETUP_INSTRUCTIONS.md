# Medical Appointment Scheduler System - Setup & Implementation Guide

## Overview

This is a comprehensive Medical Appointment Scheduler system built with Laravel 12, designed to manage appointments for patients, doctors, receptionists, and administrators with complete CRUD functionality for each role.

## System Architecture

### Database Models

1. **User Model** - Enhanced with role-based access (patient, doctor, receptionist, admin)
2. **Appointment Model** - Manages appointment requests, confirmations, and scheduling
3. **DoctorAvailability Model** - Tracks doctor availability schedules
4. **VisitLog Model** - Records completed appointment outcomes
5. **AuditLog Model** - Tracks all system changes for compliance

### Role-Based Features

#### Patient Dashboard
- View upcoming and past appointments
- Book new appointments with doctors
- Reschedule appointments (24 hours before scheduled time)
- Cancel appointments (24 hours before scheduled time)
- View appointment history

#### Doctor Dashboard
- View pending appointment requests
- Confirm or decline appointment requests
- Manage availability schedule
- Log visit outcomes after appointments
- View all visit logs

#### Receptionist Dashboard
- View and manage all appointments
- Book appointments on behalf of patients
- Edit existing appointments
- Cancel appointments with reasons
- Send appointment reminders
- Manage walk-in patient queue

#### Admin Dashboard
- Manage system users (CRUD)
- View audit logs of all system activities
- Monitor business rules enforcement
- View system statistics and metrics

## Installation Steps

### 1. Environment Setup

```bash
cd c:\xampp\htdocs\amosco_finalproject
cp .env.example .env
```

Update `.env` file with your database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=amosco_finalproject
DB_USERNAME=root
DB_PASSWORD=
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Generate Application Key

```bash
php artisan key:generate
```

### 4. Run Migrations

```bash
php artisan migrate
```

This will create all necessary tables:
- users (with role column)
- appointments
- doctor_availability
- visit_logs
- audit_logs
- password_reset_tokens
- sessions

### 5. Create Test Data (Optional)

```bash
php artisan tinker
```

Then in tinker console:
```php
// Create admin user
$admin = App\Models\User::create([
    'name' => 'Admin User',
    'email' => 'admin@example.com',
    'password' => bcrypt('password'),
    'role' => 'admin'
]);

// Create doctor user
$doctor = App\Models\User::create([
    'name' => 'Dr. John Smith',
    'email' => 'doctor@example.com',
    'password' => bcrypt('password'),
    'role' => 'doctor'
]);

// Create receptionist user
$receptionist = App\Models\User::create([
    'name' => 'Jane Receptionist',
    'email' => 'receptionist@example.com',
    'password' => bcrypt('password'),
    'role' => 'receptionist'
]);

// Create patient user
$patient = App\Models\User::create([
    'name' => 'John Patient',
    'email' => 'patient@example.com',
    'password' => bcrypt('password'),
    'role' => 'patient'
]);

exit
```

### 6. Start Development Server

```bash
php artisan serve
```

Access the application at `http://localhost:8000`

## Login Credentials (After Setup)

| Role | Email | Password |
|------|-------|----------|
| **Admin** | admin@example.com | password |
| **Doctor** | doctor@example.com | password |
| **Receptionist** | receptionist@example.com | password |
| **Patient** | patient@example.com | password |

### Easy Registration Methods

**Option 1: Self-Registration (Recommended)**
- **Patients:** Visit `http://localhost:8000/register`
- **Doctors/Staff:** Visit `http://localhost:8000/register-staff`

**Option 2: Admin Creates Users**
1. Login as admin
2. Go to `/admin/users/create`
3. Fill form with role selection
4. New user gets credentials

**Option 3: Quick Demo Access**
- Visit `http://localhost:8000`
- Use demo credentials shown on page
- No registration needed!

### Quick Login Links
- Welcome: [http://localhost:8000](http://localhost:8000)
- Patient Dashboard: [http://localhost:8000/patient/dashboard](http://localhost:8000/patient/dashboard)
- Doctor Dashboard: [http://localhost:8000/doctor/dashboard](http://localhost:8000/doctor/dashboard)
- Receptionist Dashboard: [http://localhost:8000/receptionist/dashboard](http://localhost:8000/receptionist/dashboard)
- Admin Dashboard: [http://localhost:8000/admin/dashboard](http://localhost:8000/admin/dashboard)
- Register as Staff: [http://localhost:8000/register-staff](http://localhost:8000/register-staff)

## File Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/
│   │   │   ├── AuthenticatedSessionController.php
│   │   │   ├── RegisteredUserController.php
│   │   │   └── ... (other auth controllers)
│   │   ├── AdminController.php
│   │   ├── DoctorController.php
│   │   ├── PatientController.php
│   │   ├── ReceptionistController.php
│   │   └── DashboardController.php
│   └── Middleware/
│       ├── EnsureUserIsPatient.php
│       ├── EnsureUserIsDoctor.php
│       ├── EnsureUserIsReceptionist.php
│       └── EnsureUserIsAdmin.php
├── Models/
│   ├── User.php
│   ├── Appointment.php
│   ├── DoctorAvailability.php
│   ├── VisitLog.php
│   └── AuditLog.php
database/
├── migrations/
│   ├── 2024_12_15_000001_add_role_to_users_table.php
│   ├── 2024_12_15_000002_create_appointments_table.php
│   ├── 2024_12_15_000003_create_doctor_availability_table.php
│   ├── 2024_12_15_000004_create_visit_logs_table.php
│   └── 2024_12_15_000005_create_audit_logs_table.php
resources/
└── views/
    ├── layouts/
    │   └── app.blade.php
    ├── auth/
    │   ├── login.blade.php
    │   ├── register.blade.php
    │   └── ...
    ├── patient/
    │   ├── dashboard.blade.php
    │   ├── book-appointment.blade.php
    │   ├── reschedule-appointment.blade.php
    │   └── appointment-history.blade.php
    ├── doctor/
    │   ├── dashboard.blade.php
    │   ├── manage-availability.blade.php
    │   ├── log-visit.blade.php
    │   └── visit-logs.blade.php
    ├── receptionist/
    │   ├── dashboard.blade.php
    │   ├── manage-appointments.blade.php
    │   ├── book-appointment.blade.php
    │   ├── edit-appointment.blade.php
    │   └── walk-in-queue.blade.php
    └── admin/
        ├── dashboard.blade.php
        ├── manage-users.blade.php
        ├── create-user.blade.php
        ├── edit-user.blade.php
        ├── audit-logs.blade.php
        ├── business-rules.blade.php
        └── system-stats.blade.php
routes/
├── web.php          # Main application routes
├── auth.php         # Authentication routes
└── console.php
```

## Business Rules Implemented

### For Patients
✓ Can create new appointment requests by selecting available date, time, and doctor
✓ Cannot book overlapping appointments for the same patient
✓ Can cancel or reschedule appointments up to 24 hours before scheduled time
✓ Must provide reason for appointment cancellations or rescheduling
✓ Can view their appointment history with status (confirmed, pending, cancelled, completed)

### For Doctors
✓ Can update their own availability schedules including consultation hours and days off
✓ Can confirm, reschedule, or decline appointment requests assigned to them
✓ Must log the outcome of each appointment in the visit record after consultation
✓ Can view all their visit logs for historical tracking

### For Receptionists
✓ Can book, modify, or cancel appointments on behalf of patients
✓ Must verify that the chosen slot is available before confirming the booking
✓ Can assign walk-in patients to available doctors, adjusting expected wait times
✓ Can send manual reminders via system notifications if automatic reminders fail

### For System Administrators
✓ Must maintain logs of all appointment changes, including timestamps and responsible users
✓ Must enforce that no appointment is created without a linked patient and doctor record
✓ Can create, edit, and delete user accounts for all roles
✓ Can view comprehensive audit logs of all system activities

### System-Level Rules
✓ Automatic appointment reminders 24 hours before scheduled time (configurable)
✓ Doctor availability updated in real-time to prevent double bookings
✓ Completed appointments linked to visit logs for historical tracking
✓ Cancelled appointments retained in records for auditing purposes
✓ All changes logged with user information and IP address

## Key Features

### Appointment Management
- Request-based system for patients
- Approval workflow for doctors
- Real-time availability updates
- Status tracking (pending, confirmed, completed, cancelled, rescheduled)

### Doctor Availability
- Date and time-based scheduling
- Mark dates as available/unavailable
- Add notes for special hours (e.g., lunch breaks)

### Visit Logging
- Record diagnosis and treatment information
- Add additional medical notes
- Automatic appointment completion on visit log creation

### Audit Trail
- Track all user actions
- Record IP addresses and user agents
- Log changes with before/after data

### Role-Based Access Control
- Middleware-based protection
- Route groups organized by role
- Permission checks in controllers

## API/Route Examples

### Patient Routes
```
GET    /patient/dashboard                           # View dashboard
GET    /patient/book-appointment                    # Show booking form
POST   /patient/appointments                        # Create appointment
POST   /patient/appointments/{id}/cancel            # Cancel appointment
GET    /patient/appointments/{id}/reschedule       # Show reschedule form
PUT    /patient/appointments/{id}/reschedule       # Update rescheduled appointment
GET    /patient/appointment-history                 # View all appointments
```

### Doctor Routes
```
GET    /doctor/dashboard                            # View dashboard
GET    /doctor/availability                         # Show availability form
POST   /doctor/availability                         # Save availability
POST   /doctor/appointments/{id}/confirm            # Confirm appointment
POST   /doctor/appointments/{id}/decline            # Decline appointment
GET    /doctor/appointments/{id}/log-visit         # Show visit log form
POST   /doctor/appointments/{id}/visit-log         # Save visit log
GET    /doctor/visit-logs                           # View visit logs
```

### Receptionist Routes
```
GET    /receptionist/dashboard                      # View dashboard
GET    /receptionist/appointments                   # View all appointments
GET    /receptionist/book-appointment               # Show booking form
POST   /receptionist/appointments                   # Create appointment
GET    /receptionist/appointments/{id}/edit        # Edit appointment
PUT    /receptionist/appointments/{id}             # Update appointment
POST   /receptionist/appointments/{id}/cancel      # Cancel appointment
POST   /receptionist/appointments/{id}/send-reminder # Send reminder
GET    /receptionist/walk-in-queue                 # View walk-in queue
POST   /receptionist/walk-in/{id}/assign           # Assign walk-in to doctor
```

### Admin Routes
```
GET    /admin/dashboard                             # View dashboard
GET    /admin/users                                 # Manage users
GET    /admin/users/create                          # Create user form
POST   /admin/users                                 # Store user
GET    /admin/users/{id}/edit                      # Edit user form
PUT    /admin/users/{id}                           # Update user
DELETE /admin/users/{id}                           # Delete user
GET    /admin/audit-logs                            # View audit logs
GET    /admin/business-rules                        # Check business rules
GET    /admin/system-stats                          # View statistics
```

## Development Tips

### Adding a New Feature
1. Create migration if database changes needed: `php artisan make:migration`
2. Update Model relationships
3. Create Controller method
4. Add route in `routes/web.php`
5. Create/update Blade template
6. Log actions with `AuditLog::logAction()`

### Testing Audit Logs
```bash
php artisan tinker
App\Models\AuditLog::latest()->paginate(10);
```

### Clearing Cache
```bash
php artisan cache:clear
php artisan config:cache
php artisan route:cache
```

## Troubleshooting

### 1. "View not found" Error
- Ensure all view files are created in `resources/views/`
- Check file path matches route naming conventions

### 2. "Route not defined" Error
- Verify routes are defined in `routes/web.php`
- Check route names match the `route()` helper calls

### 3. "CSRF Token Mismatch"
- Ensure all forms include `@csrf` directive
- Clear browser cookies and try again

### 4. "Unauthorized" Error
- Verify middleware is properly registered in `bootstrap/app.php`
- Check user role is correctly assigned in database

## Future Enhancements

- [ ] Email/SMS appointment reminders
- [ ] Calendar view for appointments
- [ ] Patient medical history integration
- [ ] Appointment rating and feedback system
- [ ] Doctor specialization filters
- [ ] Multi-language support
- [ ] Mobile application
- [ ] Video consultation integration
- [ ] Payment processing for premium services
- [ ] Analytics and reporting dashboard

## Support & Contribution

For issues or questions, please refer to the Laravel documentation:
https://laravel.com/docs/12.x

## License

This project is part of the AMOSCO Final Project and is intended for educational purposes.
