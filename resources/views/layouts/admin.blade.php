<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — {{ $currentOrg->name ?? 'GuardApp' }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        :root { --sidebar-width: 260px; --sidebar-bg: #1a1a2e; --sidebar-active: #0d6efd; }
        body { background: #f0f2f5; }
        #sidebar {
            width: var(--sidebar-width); min-height: 100vh; background: var(--sidebar-bg);
            position: fixed; top: 0; left: 0; z-index: 1000; overflow-y: auto;
            transition: transform .25s;
        }
        #sidebar .brand { padding: 1.2rem 1.5rem; border-bottom: 1px solid rgba(255,255,255,.1); }
        #sidebar .brand span { color: #0dcaf0; }
        #sidebar .nav-link { color: rgba(255,255,255,.75); padding: .6rem 1.5rem; border-radius: 0; transition: all .2s; font-size: .9rem; }
        #sidebar .nav-link:hover, #sidebar .nav-link.active { color: #fff; background: var(--sidebar-active); }
        #sidebar .nav-link i { width: 22px; }
        #sidebar .nav-section { font-size: .7rem; text-transform: uppercase; letter-spacing: 1px; color: rgba(255,255,255,.35); padding: .8rem 1.5rem .3rem; }
        #content { margin-left: var(--sidebar-width); min-height: 100vh; display: flex; flex-direction: column; }
        #topbar { background: #fff; border-bottom: 1px solid #dee2e6; padding: .75rem 1.5rem; position: sticky; top: 0; z-index: 999; }
        .page-wrapper { padding: 1.5rem; flex: 1; }
        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.show { transform: translateX(0); }
            #content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- Sidebar --}}
<nav id="sidebar">
    <div class="brand">
        <a href="{{ route('admin.dashboard', $currentOrg->slug) }}" class="text-decoration-none text-white fw-bold fs-5">
            <i class="bi bi-shield-check me-2" style="color:#0dcaf0"></i>Guard<span>App</span>
        </a>
        <div class="text-white-50 small mt-1">{{ $currentOrg->name }}</div>
    </div>

    <div class="mt-2">
        <div class="nav-section">Main</div>
        <a href="{{ route('admin.dashboard', $currentOrg->slug) }}" class="nav-link @if(request()->routeIs('admin.dashboard')) active @endif">
            <i class="bi bi-speedometer2 me-2"></i>Dashboard
        </a>

        <div class="nav-section">Operations</div>
        <a href="{{ route('admin.guards.index', $currentOrg->slug) }}" class="nav-link @if(request()->routeIs('admin.guards.*')) active @endif">
            <i class="bi bi-person-badge me-2"></i>Guards
        </a>
        <a href="{{ route('admin.clients.index', $currentOrg->slug) }}" class="nav-link @if(request()->routeIs('admin.clients.*')) active @endif">
            <i class="bi bi-building me-2"></i>Clients
        </a>
        <a href="{{ route('admin.sites.index', $currentOrg->slug) }}" class="nav-link @if(request()->routeIs('admin.sites.*')) active @endif">
            <i class="bi bi-geo-alt me-2"></i>Sites
        </a>
        <a href="{{ route('admin.shifts.index', $currentOrg->slug) }}" class="nav-link @if(request()->routeIs('admin.shifts.*')) active @endif">
            <i class="bi bi-clock me-2"></i>Shifts
        </a>

        <div class="nav-section">Scheduling</div>
        <a href="{{ route('admin.roster.index', $currentOrg->slug) }}" class="nav-link @if(request()->routeIs('admin.roster.*')) active @endif">
            <i class="bi bi-calendar3 me-2"></i>Roster
        </a>
        <a href="{{ route('admin.attendance.index', $currentOrg->slug) }}" class="nav-link @if(request()->routeIs('admin.attendance.*')) active @endif">
            <i class="bi bi-clock-history me-2"></i>Attendance
        </a>

        <div class="nav-section">Incidents & Reports</div>
        <a href="{{ route('admin.incidents.index', $currentOrg->slug) }}" class="nav-link @if(request()->routeIs('admin.incidents.*')) active @endif">
            <i class="bi bi-exclamation-triangle me-2"></i>Incidents
        </a>
        <a href="{{ route('admin.reports.index', $currentOrg->slug) }}" class="nav-link @if(request()->routeIs('admin.reports.*')) active @endif">
            <i class="bi bi-file-earmark-bar-graph me-2"></i>Reports
        </a>

        <div class="nav-section">Settings</div>
        <a href="{{ route('admin.users.index', $currentOrg->slug) }}" class="nav-link @if(request()->routeIs('admin.users.*')) active @endif">
            <i class="bi bi-people me-2"></i>Users
        </a>
    </div>
</nav>

{{-- Main Content --}}
<div id="content">
    <div id="topbar" class="d-flex align-items-center justify-content-between">
        <button class="btn btn-sm btn-outline-secondary d-md-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
            <i class="bi bi-list"></i>
        </button>
        <div class="text-muted small d-none d-md-block">@yield('breadcrumb', '')</div>
        <div class="d-flex align-items-center gap-3">
            <span class="badge bg-primary py-2 px-3">{{ ucfirst(str_replace('_', ' ', auth()->user()->role)) }}</span>
            <div class="dropdown">
                <button class="btn btn-sm btn-light dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><span class="dropdown-item-text small text-muted">{{ auth()->user()->email }}</span></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="page-wrapper">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
