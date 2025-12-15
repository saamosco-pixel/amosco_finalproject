<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register as Doctor, Receptionist or Admin - Medical Appointment Scheduler</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
            min-height: 100vh; 
            display: flex; 
            align-items: center; 
        }
        .register-card { 
            background: white; 
            border-radius: 15px; 
            box-shadow: 0 15px 40px rgba(0,0,0,0.2); 
            max-width: 500px;
            width: 100%;
            overflow: hidden;
        }
        .register-header { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
            color: white; 
            padding: 40px 30px; 
            text-align: center; 
        }
        .register-header h2 {
            font-size: 1.8rem;
            margin-bottom: 5px;
        }
        .register-header p {
            font-size: 0.95rem;
            opacity: 0.9;
            margin: 0;
        }
        .register-body { 
            padding: 40px; 
        }
        .form-control, .form-select {
            border-radius: 8px;
            padding: 12px 15px;
            border: 1px solid #ddd;
            font-size: 0.95rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-register {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px;
            font-weight: 600;
            border-radius: 8px;
            font-size: 1rem;
            color: white;
        }
        .btn-register:hover {
            opacity: 0.9;
            color: white;
        }
        .register-footer {
            text-align: center;
            margin-top: 20px;
        }
        .register-footer a {
            color: #667eea;
            text-decoration: none;
        }
        .register-footer a:hover {
            text-decoration: underline;
        }
        .info-box {
            background: #e3f2fd;
            color: #1565c0;
            padding: 15px;
            border-radius: 8px;
            font-size: 0.9rem;
            margin-bottom: 20px;
            border-left: 4px solid #1565c0;
        }
        .form-text {
            font-size: 0.8rem;
            color: #666;
        }
        .role-help {
            background: #f5f5f5;
            padding: 12px;
            border-radius: 6px;
            font-size: 0.85rem;
            margin-top: 8px;
            color: #555;
        }
        .role-info-doctor {
            border-left: 4px solid #28a745;
        }
        .role-info-receptionist {
            border-left: 4px solid #007bff;
        }
        .role-info-admin {
            border-left: 4px solid #dc3545;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5">
                <div class="register-card">
                    <div class="register-header">
                        <h2>Register</h2>
                        <p>Staff Account</p>
                    </div>
                    <div class="register-body">
                        <div class="info-box">
                            📋 Create an account as Doctor, Receptionist, or Administrator
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                @foreach ($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif

                        <form method="POST" action="{{ route('register.staff') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name') }}" placeholder="Dr. John Smith" required>
                                @error('name')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email') }}" placeholder="john@hospital.com" required>
                                @error('email')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="role" class="form-label">Select Your Role</label>
                                <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
                                    <option value="">-- Choose Role --</option>
                                    <option value="doctor" {{ old('role') === 'doctor' ? 'selected' : '' }}>👨‍⚕️ Doctor</option>
                                    <option value="receptionist" {{ old('role') === 'receptionist' ? 'selected' : '' }}>👨‍💼 Receptionist</option>
                                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>🔐 Administrator</option>
                                </select>
                                @error('role')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                                <div id="roleInfo" class="role-help" style="display:none;"></div>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                       id="password" name="password" placeholder="••••••••" required>
                                <small class="form-text">At least 8 characters, with uppercase and numbers</small>
                                @error('password')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">Confirm Password</label>
                                <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" 
                                       id="password_confirmation" name="password_confirmation" placeholder="••••••••" required>
                                @error('password_confirmation')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input @error('agree') is-invalid @enderror" 
                                       id="agree" name="agree" required>
                                <label class="form-check-label" for="agree">
                                    I confirm this registration is authorized by the hospital
                                </label>
                                @error('agree')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-register w-100 mb-3">Create Account</button>
                        </form>

                        <div class="register-footer">
                            Already have an account? <a href="{{ route('login') }}">Sign in here</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const roleInfo = {
            doctor: '<strong>🩺 Doctor</strong><br>Manage appointments, confirm consultations, log visit outcomes',
            receptionist: '<strong>📞 Receptionist</strong><br>Handle patient calls, manage appointments, support doctor scheduling',
            admin: '<strong>⚙️ Administrator</strong><br>Manage users, system settings, audit logs, and business rules'
        };

        document.getElementById('role').addEventListener('change', function() {
            const info = document.getElementById('roleInfo');
            if (this.value && roleInfo[this.value]) {
                info.innerHTML = roleInfo[this.value];
                info.style.display = 'block';
            } else {
                info.style.display = 'none';
            }
        });

        // Show info if role was pre-selected
        if (document.getElementById('role').value) {
            document.getElementById('role').dispatchEvent(new Event('change'));
        }
    </script>
</body>
</html>
