<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Your Role - Medical Appointment Scheduler</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .role-selection-container {
            width: 100%;
            max-width: 1200px;
            padding: 20px;
        }

        .role-header {
            text-align: center;
            color: white;
            margin-bottom: 50px;
        }

        .role-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .role-header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .role-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }

        .role-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
            padding: 40px 30px;
            text-align: center;
        }

        .role-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .role-icon {
            font-size: 3.5rem;
            margin-bottom: 20px;
            line-height: 1;
        }

        .role-card h2 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 15px;
            color: #333;
        }

        .role-card p {
            color: #666;
            font-size: 0.95rem;
            margin-bottom: 25px;
            flex-grow: 1;
        }

        .role-button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            transition: opacity 0.3s ease;
            cursor: pointer;
        }

        .role-button:hover {
            opacity: 0.9;
            color: white;
            text-decoration: none;
        }

        .role-card.patient .role-button {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        }

        .role-card.doctor .role-button {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }

        .role-card.receptionist .role-button {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        }

        .role-card.admin .role-button {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        }

        .role-badge {
            display: inline-block;
            background: #f0f0f0;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            color: #666;
            margin-top: 10px;
        }

        .footer-text {
            text-align: center;
            color: white;
            margin-top: 30px;
            font-size: 0.95rem;
        }

        .footer-text a {
            color: white;
            font-weight: 600;
            text-decoration: none;
        }

        .footer-text a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .role-header h1 {
                font-size: 1.8rem;
            }

            .role-header p {
                font-size: 1rem;
            }

            .role-cards {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="role-selection-container">
        <div class="role-header">
            <h1>🏥 Medical Appointment Scheduler</h1>
            <p>Select your role to continue</p>
        </div>

        <div class="role-cards">
            <!-- Patient Card -->
            <div class="role-card patient">
                <div class="role-icon">👤</div>
                <h2>Patient</h2>
                <p>Book appointments, manage your medical visits, and track appointment history</p>
                <a href="{{ route('login', ['role' => 'patient']) }}" class="role-button">Login as Patient</a>
                <span class="role-badge">New? <a href="{{ route('register', ['role' => 'patient']) }}" style="color: #2563eb;">Register</a></span>
            </div>

            <!-- Doctor Card -->
            <div class="role-card doctor">
                <div class="role-icon">👨‍⚕️</div>
                <h2>Doctor</h2>
                <p>Manage your schedule, confirm appointments, and log patient visits</p>
                <a href="{{ route('login', ['role' => 'doctor']) }}" class="role-button">Login as Doctor</a>
                <span class="role-badge">Staff Account</span>
            </div>

            <!-- Receptionist Card -->
            <div class="role-card receptionist">
                <div class="role-icon">📋</div>
                <h2>Receptionist</h2>
                <p>Book appointments for patients, manage walk-ins, and send reminders</p>
                <a href="{{ route('login', ['role' => 'receptionist']) }}" class="role-button">Login as Receptionist</a>
                <span class="role-badge">Staff Account</span>
            </div>

            <!-- Admin Card -->
            <div class="role-card admin">
                <div class="role-icon">⚙️</div>
                <h2>System Administrator</h2>
                <p>Manage users, monitor system health, and review audit logs</p>
                <a href="{{ route('login', ['role' => 'admin']) }}" class="role-button">Login as Admin</a>
                <span class="role-badge">Staff Account</span>
            </div>
        </div>

        <div class="footer-text">
            <p>Don't have an account? <a href="{{ route('register', ['role' => 'patient']) }}">Register as a Patient</a></p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
