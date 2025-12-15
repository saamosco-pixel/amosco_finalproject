# Medical Appointment Scheduler - AI Agent Instructions

## Project Overview

This is a **Laravel 12-based Medical Appointment Scheduler** with multi-role access control (Patient, Doctor, Receptionist, Admin). The system implements a complete appointment lifecycle from request creation to visit logging.

## Architecture & Key Patterns

### Database-Driven Role System
- Single `users` table with `role` enum column: `patient`, `doctor`, `receptionist`, `admin`
- User model includes helper methods: `isPatient()`, `isDoctor()`, `isReceptionist()`, `isAdmin()`
- Models: [User.php](app/Models/User.php), [Appointment.php](app/Models/Appointment.php), [DoctorAvailability.php](app/Models/DoctorAvailability.php), [VisitLog.php](app/Models/VisitLog.php), [AuditLog.php](app/Models/AuditLog.php)

### Route Organization
- Routes grouped by role in [routes/web.php](routes/web.php) using middleware aliases: `patient`, `doctor`, `receptionist`, `admin`
- Middleware registered in [bootstrap/app.php](bootstrap/app.php) line 10-15
- Each role gets its own controller: [PatientController.php](app/Http/Controllers/PatientController.php), [DoctorController.php](app/Http/Controllers/DoctorController.php), [ReceptionistController.php](app/Http/Controllers/ReceptionistController.php), [AdminController.php](app/Http/Controllers/AdminController.php)

### Appointment State Machine
States: `pending` → `confirmed` → `completed` OR `cancelled` (at any point)
- `canBeCancelled()` and `canBeRescheduled()` methods enforce 24-hour rule [Appointment.php#L43-L49](app/Models/Appointment.php#L43-L49)
- Visit logs only created AFTER appointment confirmed [DoctorController.php#L107-L125](app/Http/Controllers/DoctorController.php#L107-L125)

### Audit Trail Pattern
- Every state change logged via `AuditLog::logAction()` with user IP and user agent
- Example: [PatientController.php#L52-L53](app/Http/Controllers/PatientController.php#L52-L53), [DoctorController.php#L65-L66](app/Http/Controllers/DoctorController.php#L65-L66)

## Critical Business Rules (Discoverable)

### 24-Hour Cancellation/Reschedule Rule
- Enforced in model: [Appointment.php#L43-L49](app/Models/Appointment.php#L43-L49)
- Controller checks before allowing: [PatientController.php#L57-L59](app/Http/Controllers/PatientController.php#L57-L59)

### Real-Time Doctor Availability
- Separate table [doctor_availability](database/migrations/2024_12_15_000003_create_doctor_availability_table.php) prevents double bookings
- Unique constraint: `['doctor_id', 'date']`
- Receptionist/Patient verify slots before confirming: [PatientController.php#L135-L142](app/Http/Controllers/PatientController.php#L135-L142)

### Orphan Prevention
- Foreign keys with `constrained` in migrations prevent doctor/patient deletion with active appointments
- Admin enforcement check: [AdminController.php#L127-L135](app/Http/Controllers/AdminController.php#L127-L135)

### Visit Log Linking
- Completed appointments MUST have visit logs: [DoctorController.php#L123](app/Http/Controllers/DoctorController.php#L123)
- One-to-one relationship: [Appointment.php#L33](app/Models/Appointment.php#L33)

## Developer Workflows (Essential Commands)

### Local Development
```bash
# Full setup (see SETUP_INSTRUCTIONS.md for details)
composer install && npm install && php artisan key:generate && php artisan migrate

# Create test users (open tinker)
php artisan tinker

# Run dev server
php artisan serve

# Watch assets
npm run dev
```

### Testing Audit Logs
```bash
php artisan tinker
App\Models\AuditLog::latest()->first(); # View latest log structure
```

### Database Inspection
```bash
php artisan tinker
App\Models\Appointment::with('patient', 'doctor', 'visitLog')->paginate(5);
```

## Critical Integration Points

### Authentication → Role-Based Redirect
[AuthenticatedSessionController.php#L26-L35](app/Http/Controllers/Auth/AuthenticatedSessionController.php#L26-L35) routes users to correct dashboard based on `user->role`. Must match migration enum values exactly.

### Form Validation Cascade
- Patient books → Patient controller validates → Doctor availability checked → Audit logged
- Doctor confirms → Status changed → Visit log template shows [doctor/log-visit.blade.php](resources/views/doctor/log-visit.blade.php)
- Receptionist edits → Old data captured for audit [ReceptionistController.php#L85](app/Http/Controllers/ReceptionistController.php#L85)

### Walk-In Queue System
- Pending appointments created today = queue items [ReceptionistController.php#L120](app/Http/Controllers/ReceptionistController.php#L120)
- Assignment updates doctor_id and status to confirmed [ReceptionistController.php#L132-L133](app/Http/Controllers/ReceptionistController.php#L132-L133)

## Code Patterns Used

**Helper Methods in Models**: [User.php#L35-L54](app/Models/User.php#L35-L54) `isPatient()`, `isDoctor()` etc. used throughout controllers to read role intent

**Relationship Filtering**: [PatientController.php#L26-L33](app/Http/Controllers/PatientController.php#L26-L33) uses `->where('patient_id', auth()->id())` pattern consistently

**Action Logging**: Every POST/PUT/DELETE calls `AuditLog::logAction()` with 4 params: action name, model class, ID, and optional changes array

**View Conditionals**: [resources/views/layouts/app.blade.php#L20-L39](resources/views/layouts/app.blade.php#L20-L39) shows different nav links per role using helper methods

## When Modifying Code

1. **Adding new appointment status**: Update migration enum → Update Appointment model state checks → Update controller validation → Update view badges
2. **Adding new user role**: Add to User enum → Create new middleware in [app/Http/Middleware/](app/Http/Middleware/) → Register in [bootstrap/app.php](bootstrap/app.php) → Create controller and views → Add routes
3. **Changing audit log scope**: Update `AuditLog::logAction()` calls — ensure all mutations are logged or implement Model observer
4. **Adding doctor availability check**: Use pattern from [PatientController.php#L135-L142](app/Http/Controllers/PatientController.php#L135-L142) — query DoctorAvailability, check `is_available`, return validation error if false

## Testing Common Workflows

- **Patient flow**: Login patient → Book appointment → View in dashboard → Doctor confirms → Patient receives notification (mock)
- **Doctor flow**: Login doctor → Set availability → View pending appointments → Confirm → Log visit
- **Receptionist flow**: Login receptionist → Walk-in arrives → Assign to doctor → Monitor completion
- **Admin flow**: Login admin → Review audit logs → Check business rules → Create/edit users

## Files & References

| Purpose | File |
|---------|------|
| Migrations | [database/migrations/2024_12_15_*.php](database/migrations/) |
| Models | [app/Models/](app/Models/) |
| Controllers | [app/Http/Controllers/](app/Http/Controllers/) |
| Routes | [routes/web.php](routes/web.php), [routes/auth.php](routes/auth.php) |
| Views | [resources/views/](resources/views/) by role subdirectory |
| Setup Guide | [SETUP_INSTRUCTIONS.md](SETUP_INSTRUCTIONS.md) |

## Edge Cases to Consider

- Appointment in past cannot be cancelled/rescheduled (use `->where('scheduled_at', '>=', now())`)
- Doctor deleted = appointments orphaned (foreign key prevents this)
- Patient cancels within 24h = error shown [PatientController.php#L57](app/Http/Controllers/PatientController.php#L57)
- Visit log created without completed status = endpoint validates [DoctorController.php#L110-L112](app/Http/Controllers/DoctorController.php#L110-L112)
- Receptionist edit changes doctor mid-stream = old doctor still sees it (consider deleting old before creating new)

---

**Last Updated**: December 15, 2025 | **Framework**: Laravel 12 | **Database**: MySQL
