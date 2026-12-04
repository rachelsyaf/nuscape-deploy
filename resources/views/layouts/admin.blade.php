<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - NUSCAPE')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" rel="stylesheet">
    <link href="{{ asset('css/nuscape.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="bg-light">
    <div class="d-flex min-vh-100">
        <aside class="bg-dark text-white p-3 d-flex flex-column" style="width: 260px;">
            <a href="{{ route('admin.dashboard') }}" class="text-white text-decoration-none fs-5 fw-bold mb-4 d-flex align-items-center gap-2">
                <i class="bi bi-compass-fill text-warning"></i>
                <span>NUSCAPE Admin</span>
            </a>
            <ul class="nav nav-pills flex-column gap-1 mb-auto">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link text-white {{ request()->routeIs('admin.dashboard') ? 'active bg-success' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.destinations.index') }}" class="nav-link text-white {{ request()->routeIs('admin.destinations.*') ? 'active bg-success' : '' }}">
                        <i class="bi bi-geo-alt me-2"></i> Destinasi Wisata
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.categories.index') }}" class="nav-link text-white {{ request()->routeIs('admin.categories.*') ? 'active bg-success' : '' }}">
                        <i class="bi bi-tags me-2"></i> Kategori
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.facilities.index') }}" class="nav-link text-white {{ request()->routeIs('admin.facilities.*') ? 'active bg-success' : '' }}">
                        <i class="bi bi-building-check me-2"></i> Fasilitas
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.galleries.index') }}" class="nav-link text-white {{ request()->routeIs('admin.galleries.*') ? 'active bg-success' : '' }}">
                        <i class="bi bi-images me-2"></i> Galeri Foto
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.reports.index') }}" class="nav-link text-white {{ request()->routeIs('admin.reports.*') ? 'active bg-success' : '' }}">
                        <i class="bi bi-exclamation-triangle me-2"></i> Laporan Pengguna
                    </a>
                </li>
            </ul>
            <hr class="border-secondary">
            <div class="d-grid gap-2">
                <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm">Lihat Situs Publik</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm w-100">Keluar</button>
                </form>
            </div>
        </aside>

        <div class="flex-grow-1 p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    @stack('scripts')
</body>
</html>
