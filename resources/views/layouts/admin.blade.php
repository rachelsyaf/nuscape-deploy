<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel — NUSCAPE')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" rel="stylesheet">
    <link href="{{ asset('css/nuscape.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="bg-nuscape-canvas">
    <div class="d-flex min-vh-100">
        <!-- Sidebar Admin Forest Green & Rose Pink -->
        <aside class="admin-sidebar text-white p-3 d-flex flex-column flex-shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none mb-4 px-2 pt-1">
                <span class="brand-emblem"><i class="bi bi-compass"></i></span>
                <div class="lh-1">
                    <span class="brand-title d-block">NUSCAPE</span>
                    <small class="brand-subtitle">ADMIN CONSOLE</small>
                </div>
            </a>

            <ul class="nav nav-pills flex-column gap-1 mb-auto">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.destinations.index') }}" class="nav-link admin-nav-link {{ request()->routeIs('admin.destinations.*') ? 'active' : '' }}">
                        <i class="bi bi-geo-alt me-2"></i> Destinasi Wisata
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.categories.index') }}" class="nav-link admin-nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                        <i class="bi bi-tags me-2"></i> Kategori
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.facilities.index') }}" class="nav-link admin-nav-link {{ request()->routeIs('admin.facilities.*') ? 'active' : '' }}">
                        <i class="bi bi-building-check me-2"></i> Fasilitas
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.galleries.index') }}" class="nav-link admin-nav-link {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}">
                        <i class="bi bi-images me-2"></i> Galeri Foto
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.reports.index') }}" class="nav-link admin-nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                        <i class="bi bi-exclamation-triangle me-2"></i> Laporan Pengguna
                    </a>
                </li>
            </ul>

            <hr style="border-color: rgba(252, 231, 243, 0.2);">
            <div class="d-grid gap-2 px-1">
                <a href="{{ route('home') }}" class="btn btn-outline-blush btn-sm rounded-pill">
                    <i class="bi bi-globe2 me-1"></i> Lihat Situs Publik
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-pink-pill btn-sm w-100">
                        <i class="bi bi-box-arrow-right me-1"></i> Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Konten Utama Admin -->
        <div class="flex-grow-1 d-flex flex-column min-w-0">
            <header class="admin-topbar px-4 py-3 d-flex justify-content-between align-items-center">
                <div>
                    <span class="badge badge-pink-soft rounded-pill px-3 py-1">Panel Pengelola Pariwisata Jember</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="small fw-semibold text-nuscape">{{ auth()->user()->name ?? 'Administrator' }}</span>
                    <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?background=fce7f3&color=e05279&bold=true&name=' . urlencode(auth()->user()->name ?? 'Admin') }}"
                         alt="Admin" class="rounded-circle" style="border: 2px solid #f9a8d4;" width="34" height="34">
                </div>
            </header>

            <div class="p-4 flex-grow-1">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    @stack('scripts')
</body>
</html>
