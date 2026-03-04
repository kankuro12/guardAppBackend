<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Guard Portal') — {{ $currentOrg->name ?? 'GuardApp' }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body { background: #f0f2f5; }
        .topnav { background: #0f3460; }
        .topnav .brand span { color: #0dcaf0; }
        .topnav .nav-link { color: rgba(255,255,255,.75); }
        .topnav .nav-link:hover, .topnav .nav-link.active { color: #fff; }
        .page-wrapper { padding: 1.25rem; max-width: 640px; margin: 0 auto; }
    </style>
    @stack('styles')
</head>
<body>

<nav class="topnav navbar navbar-expand-md">
    <div class="container-fluid px-4">
        <a class="navbar-brand text-white fw-bold brand" href="{{ route('guard.dashboard', $currentOrg->slug) }}">
            <i class="bi bi-shield-check me-2" style="color:#0dcaf0"></i>Guard<span>App</span>
        </a>
        <button class="navbar-toggler border-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#guardNav">
            <i class="bi bi-list text-white"></i>
        </button>
        <div class="collapse navbar-collapse" id="guardNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link @if(request()->routeIs('guard.dashboard')) active @endif"
                       href="{{ route('guard.dashboard', $currentOrg->slug) }}">
                        <i class="bi bi-house me-1"></i>My Shifts
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if(request()->routeIs('guard.attendance.*')) active @endif"
                       href="{{ route('guard.attendance.index', $currentOrg->slug) }}">
                        <i class="bi bi-clock-history me-1"></i>My Attendance
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if(request()->routeIs('guard.incidents.*')) active @endif"
                       href="{{ route('guard.incidents.create', $currentOrg->slug) }}">
                        <i class="bi bi-exclamation-triangle me-1"></i>Report Incident
                    </a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <span class="text-white-50 small">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-outline-light">
                        <i class="bi bi-box-arrow-right me-1"></i>Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<div class="page-wrapper">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-2">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mt-2">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
