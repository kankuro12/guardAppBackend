<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Client Portal') — {{ $currentOrg->name ?? 'GuardApp' }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body { background: #f0f2f5; }
        .topnav { background: #1a1a2e; }
        .topnav .brand span { color: #0dcaf0; }
        .topnav .nav-link { color: rgba(255,255,255,.75); }
        .topnav .nav-link:hover, .topnav .nav-link.active { color: #fff; }
        .page-wrapper { padding: 1.5rem; }
    </style>
    @stack('styles')
</head>
<body>

<nav class="topnav navbar navbar-expand-md">
    <div class="container-fluid px-4">
        <a class="navbar-brand text-white fw-bold brand" href="{{ route('client.dashboard', $currentOrg->slug) }}">
            <i class="bi bi-shield-check me-2" style="color:#0dcaf0"></i>Guard<span>App</span>
            <span class="fw-normal small text-white-50 ms-2">{{ $currentOrg->name }}</span>
        </a>
        <button class="navbar-toggler border-secondary text-white" type="button" data-bs-toggle="collapse" data-bs-target="#clientNav">
            <i class="bi bi-list text-white"></i>
        </button>
        <div class="collapse navbar-collapse" id="clientNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link @if(request()->routeIs('client.dashboard')) active @endif"
                       href="{{ route('client.dashboard', $currentOrg->slug) }}">
                        <i class="bi bi-speedometer2 me-1"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if(request()->routeIs('client.sites.*')) active @endif"
                       href="{{ route('client.sites.index', $currentOrg->slug) }}">
                        <i class="bi bi-geo-alt me-1"></i>My Sites
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if(request()->routeIs('client.attendance.*')) active @endif"
                       href="{{ route('client.attendance.index', $currentOrg->slug) }}">
                        <i class="bi bi-clock-history me-1"></i>Attendance
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if(request()->routeIs('client.incidents.*')) active @endif"
                       href="{{ route('client.incidents.index', $currentOrg->slug) }}">
                        <i class="bi bi-exclamation-triangle me-1"></i>Incidents
                    </a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <span class="text-white-50 small">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-outline-light">
                        <i class="bi bi-box-arrow-right me-1"></i>Sign Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<div class="page-wrapper">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
