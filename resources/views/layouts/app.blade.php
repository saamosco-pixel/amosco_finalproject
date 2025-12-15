<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Medical Appointment Scheduler')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { background-color: #343a40; min-height: 100vh; }
        .sidebar a { color: #fff; text-decoration: none; padding: 10px 20px; display: block; }
        .sidebar a:hover { background-color: #495057; }
        .main-content { padding: 20px; }
        .card { box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
    </style>
    @yield('styles')
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar">
                <div class="p-3">
                    <h5 class="text-white mb-4">Medical Appointment System</h5>
                </div>
                <nav class="nav flex-column">
                    @auth
                        @if(auth()->user()->isPatient())
                            <a href="{{ route('patient.dashboard') }}" class="nav-link">Dashboard</a>
                            <a href="{{ route('patient.book') }}" class="nav-link">Book Appointment</a>
                            <a href="{{ route('patient.history') }}" class="nav-link">My Appointments</a>
                        @elseif(auth()->user()->isDoctor())
                            <a href="{{ route('doctor.dashboard') }}" class="nav-link">Dashboard</a>
                            <a href="{{ route('doctor.availability') }}" class="nav-link">My Availability</a>
                            <a href="{{ route('doctor.visit-logs') }}" class="nav-link">Visit Logs</a>
                        @elseif(auth()->user()->isReceptionist())
                            <a href="{{ route('receptionist.dashboard') }}" class="nav-link">Dashboard</a>
                            <a href="{{ route('receptionist.manage-appointments') }}" class="nav-link">Manage Appointments</a>
                            <a href="{{ route('receptionist.walk-in-queue') }}" class="nav-link">Walk-in Queue</a>
                            <a href="{{ route('receptionist.book') }}" class="nav-link">Book Appointment</a>
                        @elseif(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard</a>
                            <a href="{{ route('admin.manage-users') }}" class="nav-link">Manage Users</a>
                            <a href="{{ route('admin.audit-logs') }}" class="nav-link">Audit Logs</a>
                            <a href="{{ route('admin.business-rules') }}" class="nav-link">Business Rules</a>
                            <a href="{{ route('admin.system-stats') }}" class="nav-link">System Stats</a>
                        @endif
                        <hr style="border-color: #495057;">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-link btn btn-link">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="nav-link">Login</a>
                        <a href="{{ route('register') }}" class="nav-link">Register</a>
                    @endauth
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Errors:</strong>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
