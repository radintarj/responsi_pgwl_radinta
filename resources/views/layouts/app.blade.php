<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'WebGIS Kebencanaan Cilacap')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --primary: #b71c1c; }
        .navbar { background: linear-gradient(135deg, #b71c1c 0%, #7f0000 100%); box-shadow: 0 2px 8px rgba(0,0,0,0.3); }
        .navbar-brand { font-weight: 800; font-size: 1.1rem; }
        .nav-link { color: rgba(255,255,255,0.85) !important; font-weight: 500; }
        .nav-link:hover, .nav-link.active { color: #fff !important; }
        .badge-cilacap { background: rgba(255,255,255,0.2); color: white; font-size: 10px; padding: 2px 7px; border-radius: 20px; }
    </style>
    @yield('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid px-3">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('peta') }}">
            <div>
                <div>🗺️ GeoRisk</div>
                <span class="badge-cilacap">WebGIS Risiko Bencana Alam</span>
            </div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navmenu">
            <ul class="navbar-nav me-auto ms-3">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('peta') ? 'active fw-bold' : '' }}" href="{{ route('peta') }}">
                        <i class="bi bi-map-fill"></i> Peta Interaktif
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <i class="bi bi-database-fill"></i> Data
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('lokasi.index') }}">
                            <i class="bi bi-geo-alt-fill text-danger"></i> Titik Bencana (Point)
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('jalur.index') }}">
                            <i class="bi bi-signpost-2-fill text-primary"></i> Jalur Evakuasi (Line)
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('wilayah.index') }}">
                            <i class="bi bi-pentagon-fill text-success"></i> Wilayah Risiko (Polygon)
                        </a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-bold' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-bar-chart-fill"></i> Dashboard
                    </a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-3">
    <span class="navbar-text text-white-50 small">
        <i class="bi bi-shield-exclamation"></i> Sistem Informasi Risiko Bencana Alam
    </span>
    @auth
    <div class="dropdown">
        <button class="btn btn-sm btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
            <li>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>
    @endauth
</div>
        </div>
    </div>
</nav>
<main>
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show m-0 rounded-0">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @yield('content')
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
