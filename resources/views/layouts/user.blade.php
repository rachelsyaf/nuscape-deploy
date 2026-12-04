<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Pengguna - NUSCAPE')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/nuscape.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-nuscape shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                <i class="bi bi-compass-fill text-warning me-1"></i> NUSCAPE
            </a>
            <div class="ms-auto d-flex align-items-center gap-3">
                <a href="{{ route('home') }}" class="text-white text-decoration-none small">Lihat Beranda</a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Keluar</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <div class="row g-4">
            <div class="col-lg-3">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                            <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) }}"
                                 alt="Avatar" class="rounded-circle object-fit-cover" width="48" height="48">
                            <div class="overflow-hidden">
                                <div class="fw-bold text-truncate">{{ auth()->user()->name }}</div>
                                <div class="small text-muted text-truncate">{{ auth()->user()->email }}</div>
                            </div>
                        </div>
                        <div class="list-group list-group-flush">
                            <a href="{{ route('user.dashboard') }}" class="list-group-item list-group-item-action border-0 rounded-3 {{ request()->routeIs('user.dashboard') ? 'active bg-success' : '' }}">
                                <i class="bi bi-grid me-2"></i> Ringkasan
                            </a>
                            <a href="{{ route('user.reports.index') }}" class="list-group-item list-group-item-action border-0 rounded-3 {{ request()->routeIs('user.reports.*') ? 'active bg-success' : '' }}">
                                <i class="bi bi-flag me-2"></i> Laporan Saya
                            </a>
                            <a href="{{ route('user.profile.edit') }}" class="list-group-item list-group-item-action border-0 rounded-3 {{ request()->routeIs('user.profile.*') ? 'active bg-success' : '' }}">
                                <i class="bi bi-person me-2"></i> Edit Profil
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-9">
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
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
