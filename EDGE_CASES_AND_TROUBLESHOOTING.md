# Medical Appointment Scheduler - Edge Cases & Troubleshooting

## 🔴 Critical Edge Cases Handled

### Appointment Lifecycle Edge Cases

#### 1. Appointment Scheduled in the Past
**Scenario**: User tries to book appointment for a past date
**Implementation**: 
- Blade forms use `min="today"` on date inputs (HTML5 validation)
- Controller checks: `scheduled_at > now()`
- Error message: "Appointment date must be in the future"
- **File**: [PatientController.php](app/Http/Controllers/PatientController.php#L48-L50)

#### 2. 24-Hour Rule Enforcement
**Scenario**: Patient tries to cancel/reschedule within 24 hours
**Implementation**:
- Model method: `canBeCancelled()` returns false if `scheduled_at < now() + 24h`
- Controller checks before allowing cancel/reschedule
- User sees: "Cannot cancel. Appointment must be 24+ hours away"
- **File**: [Appointment.php](app/Models/Appointment.php#L43-L49)

#### 3. Double Booking Prevention
**Scenario**: Two patients try to book same doctor + date
**Implementation**:
- Unique constraint on `(doctor_id, date)` in DoctorAvailability table
- Before confirming, system queries: `DoctorAvailability::where('doctor_id', $doctor_id)->where('date', $date)->where('is_available', true)`
- If unavailable, patient sees: "This time slot is not available"
- **File**: [PatientController.php](app/Http/Controllers/PatientController.php#L135-L142)

#### 4. Visit Log Missing for Completed Appointment
**Scenario**: Doctor marks appointment complete but doesn't fill out visit log
**Implementation**:
- `confirmAppointment()` requires status='completed' AND `exists(visitLog)`
- Database relationship enforces one-to-one between Appointment and VisitLog
- Error: "Cannot complete appointment without visit log"
- **File**: [DoctorController.php](app/Http/Controllers/DoctorController.php#L110-L112)

#### 5. Orphaned Appointments After User Deletion
**Scenario**: Admin deletes doctor with active appointments
**Implementation**:
- Foreign key constraint on `doctor_id` WITH `cascade` OR `restrict`
- Option 1 (Cascade): Deleting doctor deletes all their appointments (not recommended)
- Option 2 (Restrict): System prevents deletion if appointments exist
- Current: `$table->foreignId('doctor_id')->constrained()->restrictOnDelete();`
- Error on delete: "Cannot delete doctor with active appointments"
- **File**: [AdminController.php](app/Http/Controllers/AdminController.php#L127-L135)

### User & Authentication Edge Cases

#### 6. Patient Registering as Multiple Roles
**Scenario**: User creates account, wants to also be doctor
**Implementation**:
- Registration form hardcodes `role = 'patient'`
- Admin must manually change role in user edit form
- No UI allows self-role-change
- **File**: [RegisteredUserController.php](app/Http/Controllers/Auth/RegisteredUserController.php#L42)

#### 7. Unauthorized Role Access
**Scenario**: Patient URL-hacks to `/doctor/dashboard`
**Implementation**:
- Middleware `EnsureUserIsDoctor` intercepts
- Redirects to `/dashboard` with error: "Unauthorized access"
- Logs attempt to audit log
- **File**: [app/Http/Middleware/EnsureUserIsDoctor.php](app/Http/Middleware/EnsureUserIsDoctor.php)

#### 8. Admin Deleting Self
**Scenario**: Admin tries to delete their own account
**Implementation**:
- Controller checks: `if ($user->id === auth()->id()) return error`
- Prevents account lockout
- Error: "Cannot delete your own account"
- **File**: [AdminController.php](app/Http/Controllers/AdminController.php#L103)

#### 9. Concurrent Login Sessions
**Scenario**: Same user logged in on multiple devices
**Implementation**:
- Laravel session handling allows multiple concurrent sessions
- Last login timestamp updated on each login
- No explicit session termination elsewhere
- Consider adding: `last_login_at` column check for suspicious activity
- **File**: [AuthenticatedSessionController.php](app/Http/Controllers/Auth/AuthenticatedSessionController.php#L29)

### Data Integrity Edge Cases

#### 10. Bulk Appointment Cancellation
**Scenario**: Doctor calls in sick, all appointments that day need cancellation
**Implementation**:
- No automated bulk cancel - only manual per-appointment
- Receptionist must cancel each individually
- Each generates separate audit log entry
- **Improvement**: Could add "Cancel all" feature for receptionist after doctor confirmation
- **File**: [ReceptionistController.php](app/Http/Controllers/ReceptionistController.php#L95)

#### 11. Appointment Status Inconsistency
**Scenario**: Database record shows status='completed' but no visit log exists
**Implementation**:
- Model validation prevents this: `confirmed appointment requires visitLog OR status !== completed`
- Query in controller enforces: `Appointment::with('visitLog')->where('status', 'completed')`
- Audit log shows who created/completed
- **Recovery**: Query for orphaned completed appointments and either remove visitLog requirement or create dummy log
- **File**: [DoctorController.php](app/Http/Controllers/DoctorController.php#L123)

#### 12. Timezone Differences
**Scenario**: Doctor in EST books patient in PST - times show wrong
**Implementation**:
- All times stored in database as UTC (Laravel default in migrations)
- User timezone not captured (currently assumes server timezone)
- **Issue**: No user timezone field implemented
- **Fix Needed**: Add `timezone` column to users table, convert on display with `->setTimezone(auth()->user()->timezone)`
- **File**: [User.php](app/Models/User.php) - Migration would go in `database/migrations/`

### Audit & Compliance Edge Cases

#### 13. Audit Log Tampering
**Scenario**: Attacker modifies audit log after-the-fact
**Implementation**:
- Audit logs are append-only (no DELETE privilege)
- IP address and user agent captured for verification
- Consider adding: Digital signature or hash chain for forensic integrity
- **Current**: Basic logging, suitable for compliance but not forensic security
- **File**: [AuditLog.php](app/Models/AuditLog.php#L30-L40)

#### 14. Automated Reminders Not Sent
**Scenario**: System scheduled to send 24-hour reminder but no notification delivered
**Implementation**:
- Reminder functionality stubbed in [ReceptionistController.php](app/Http/Controllers/ReceptionistController.php#L110)
- Currently returns "Reminder sent" without actually sending
- **Issue**: No queue jobs or scheduled tasks implemented
- **Fix Needed**: Implement Laravel Jobs + Scheduler with mail queue
- **When**: Doctor appointment confirms → Queue job for +24h → Send email reminder

#### 15. Lost Database Connection During Transaction
**Scenario**: Appointment status updated but audit log fails to save
**Implementation**:
- No explicit transactions currently implemented
- **Risk**: Status changes without corresponding audit log
- **Fix Needed**: Wrap in database transaction: `DB::transaction(function() { ... })`
- **Example**: 
  ```php
  DB::transaction(function() {
      $appointment->status = 'confirmed';
      $appointment->save();
      AuditLog::logAction('confirm_appointment', 'Appointment', $appointment->id);
  });
  ```
- **File**: [DoctorController.php](app/Http/Controllers/DoctorController.php#L60-L70)

## 🟡 Known Limitations & Workarounds

| Limitation | Impact | Workaround |
|-----------|--------|-----------|
| No timezone handling | Times may be wrong for remote users | Manually track timezone, implement column later |
| No automated reminders | Users may miss appointments | Send manual reminders via receptionist |
| No payment processing | Cannot charge for appointments | Add Stripe/PayPal later |
| No SMS notifications | Only email/system messages available | Use Twilio API integration |
| No appointment duration | Cannot block back-to-back slots | Add duration_minutes column to appointments |
| No recurring appointments | Each visit must be booked individually | Add recurrence rules in future |
| Single database only | No read replicas | Use connection pooling for high load |
| No soft deletes | Deleted records lost forever | Use SoftDeletes trait if audit required |

## 🔧 Troubleshooting Guide

### Problem: "SQLSTATE[HY000]: General error: 1030"
**Cause**: Database table lock or corrupted index
**Solution**:
```bash
php artisan tinker
DB::statement('REPAIR TABLE appointments');
DB::statement('REPAIR TABLE doctor_availability');
```

### Problem: "Unknown column 'role' in where clause"
**Cause**: Migration didn't run or table not migrated
**Solution**:
```bash
php artisan migrate:status  # Check which migrations ran
php artisan migrate --force  # Force re-run
php artisan cache:clear  # Clear cached schema
```

### Problem: "Undefined variable $errors in view"
**Cause**: Controller didn't pass errors to view
**Solution**: Add to controller:
```php
return back()->withErrors($validator)->withInput();
```

### Problem: "Class 'App\Models\AuditLog' not found"
**Cause**: Model not registered or namespace wrong
**Solution**:
```bash
php artisan tinker
# Check if file exists
file_exists(app_path('Models/AuditLog.php'))
```

### Problem: "CSRF token mismatch"
**Cause**: Form doesn't have `@csrf` or session expired
**Solution**: 
1. Add to form: `@csrf`
2. Check session timeout in `config/session.php`
3. Clear browser cookies and try again

### Problem: "Appointment won't cancel - 24-hour rule not working"
**Cause**: Server time different from appointment time
**Solution**:
```bash
php artisan tinker
# Check server time
echo now();
# Check appointment time
$apt = App\Models\Appointment::find(1);
echo $apt->scheduled_at;
# Calculate difference
echo $apt->scheduled_at->diffInHours(now());
```

### Problem: "Doctor availability slot not blocking double-bookings"
**Cause**: Unique constraint not enforced or slot marked available wrong
**Solution**:
```bash
# Check if constraint exists
SHOW INDEXES FROM doctor_availability;

# Reset availability
php artisan tinker
DoctorAvailability::where('doctor_id', 1)->update(['is_available' => false]);
```

### Problem: "Visit log not saving after appointment completion"
**Cause**: Validation error or missing required field
**Solution**:
```bash
php artisan tinker
# Check appointment state
$apt = Appointment::with('visitLog')->find(1);
dd($apt->status, $apt->visitLog);

# Manually create visit log if missing
VisitLog::create([
    'appointment_id' => 1,
    'diagnosis' => 'Test',
    'treatment' => 'Test',
    'notes' => 'Recovered'
]);
```

## 🛡️ Security Considerations

### Implemented
- ✅ CSRF token on all forms
- ✅ Password hashing (bcrypt)
- ✅ Role-based authorization middleware
- ✅ Input validation on all forms
- ✅ Audit logging of all changes
- ✅ Foreign key constraints prevent orphaned data

### Not Implemented (Consider Adding)
- ❌ SQL injection protection (Laravel escaping helps but use parameterized queries always)
- ❌ Rate limiting on login attempts
- ❌ Two-factor authentication
- ❌ Encryption of sensitive data (diagnosis/treatment notes)
- ❌ HTTPS enforcement
- ❌ API authentication (if exposing API)
- ❌ GDPR compliance tools (data export/deletion)

## 📊 Performance Considerations

### Current Optimization
- ✅ Relationships use eager loading in controllers
- ✅ Pagination on list views (15 per page)
- ✅ Database indexes on foreign keys

### Potential Bottlenecks
- ❌ Audit log queries may slow down with millions of records
- ❌ Doctor availability search O(n) on each booking
- ❌ No caching of doctor/patient lists

### Optimization Ideas
- Cache doctor availability for 5 minutes
- Archive old audit logs to separate table
- Add database indexes on created_at, status columns
- Use raw queries for complex report generation

---

**Last Updated**: December 15, 2025
**Framework**: Laravel 12
**Maintained By**: Development Team
