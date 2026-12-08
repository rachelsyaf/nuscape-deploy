<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'NUSCAPE — Eksplorasi Wisata Kabupaten Jember')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}?v=1">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo.png') }}?v=1">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" rel="stylesheet">
    @include('layouts.styles')
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100 bg-nuscape-canvas">
    @php $isHome = request()->routeIs('home'); @endphp

    <nav class="navbar navbar-expand-lg navbar-dark {{ $isHome ? 'navbar-glass fixed-top' : 'bg-nuscape sticky-top shadow-sm' }}" id="mainNavbar">
        <div class="container py-1">
            <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="{{ route('home') }}">
                <span class="brand-emblem overflow-hidden p-0">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo NUSCAPE" class="w-100 h-100 rounded-circle object-fit-cover">
                </span>
                <div class="lh-1">
                    <span class="brand-title d-block">NUSCAPE</span>
                    <small class="brand-subtitle">JEMBER TRAVEL</small>
                </div>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPublic">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarPublic">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-3">
                    <li class="nav-item">
                        <a class="nav-link nav-editorial {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-editorial {{ request()->routeIs('destinations.*') ? 'active' : '' }}" href="{{ route('destinations.index') }}">Destinasi Wisata</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-editorial {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Tentang Kami</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('destinations.index') }}" class="btn btn-icon-glass rounded-circle" title="Cari Destinasi">
                        <i class="bi bi-search"></i>
                    </a>

                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-pink-pill btn-sm px-3">
                                <i class="bi bi-speedometer2 me-1"></i> Admin
                            </a>
                        @else
                            <a href="{{ route('user.dashboard') }}" class="btn btn-pink-pill btn-sm px-3">
                                <i class="bi bi-person-circle me-1"></i> Dashboard
                            </a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-blush btn-sm rounded-pill px-3">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-pink-pill btn-sm px-4">
                            <i class="bi bi-person me-1"></i> Masuk
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    @if(session('success') || session('error') || session('status'))
        <div id="floatingAlertContainer" class="position-fixed top-0 end-0 p-3" style="z-index: 1080; margin-top: 76px; max-width: 420px; width: 100%; pointer-events: none;">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-lg mb-2" role="alert" style="pointer-events: auto;">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if(session('status'))
                <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-lg mb-2" role="alert" style="pointer-events: auto;">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-lg mb-2" role="alert" style="pointer-events: auto;">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif
        </div>
    @endif

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <footer class="footer-nuscape text-white pt-5 pb-4 mt-5">
        <div class="container">
            <div class="pb-4 border-bottom border-white border-opacity-10">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="brand-emblem overflow-hidden p-0">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo NUSCAPE" class="w-100 h-100 rounded-circle object-fit-cover">
                    </span>
                    <span class="brand-title fs-5">NUSCAPE</span>
                </div>
                <p class="small text-white-50 mb-0">Kurasi destinasi wisata alam, pantai, edukasi, dan pesona budaya Kabupaten Jember.</p>
            </div>
            <div class="pt-3 d-flex flex-wrap justify-content-between small text-white-50">
                <span>&copy; {{ date('Y') }} NUSCAPE Jember. All rights reserved.</span>
                <span>Harmoni Alam & Budaya Jember</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const alerts = document.querySelectorAll('#floatingAlertContainer .alert');
            alerts.forEach(function (alertEl) {
                setTimeout(function () {
                    bootstrap.Alert.getOrCreateInstance(alertEl).close();
                }, 4000);
            });
        });
    </script>
    @if($isHome)
    <script>
        window.addEventListener('scroll', function () {
            const nav = document.getElementById('mainNavbar');
            if (window.scrollY > 50) {
                nav.classList.add('navbar-scrolled');
            } else {
                nav.classList.remove('navbar-scrolled');
            }
        });
    </script>
    @endif
    @stack('scripts')
</body>
</html>
