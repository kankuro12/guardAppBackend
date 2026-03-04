<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'GuardApp') — Manpower Security</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); min-height: 100vh; }
        .auth-card { border-radius: 1rem; border: none; box-shadow: 0 20px 60px rgba(0,0,0,.4); }
        .brand-title { font-weight: 800; letter-spacing: -1px; }
        .brand-title span { color: #0dcaf0; }
    </style>
    @stack('styles')
</head>
<body class="d-flex align-items-center justify-content-center py-5">
    <div class="container" style="max-width:960px">
        @yield('content')
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
