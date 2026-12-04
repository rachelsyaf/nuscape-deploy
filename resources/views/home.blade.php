@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Hero Section -->
    <section class="hero-nuscape p-4 p-lg-5 mb-5 shadow-sm">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge bg-light text-success px-3 py-2 rounded-pill mb-3 fw-semibold">
                    <i class="bi bi-geo-alt-fill me-1"></i> Kabupaten Jember, Jawa Timur
                </span>
                <h1 class="display-5 fw-bold text-white mb-3">
                    Jelajahi Pesona Alam & Budaya Kabupaten Jember
                </h1>
                <p class="lead text-white-50 mb-4">
                    NUSCAPE menyajikan informasi destinasi wisata Kabupaten Jember secara terpusat, lengkap dengan galeri foto, rincian fasilitas, peta interaktif, dan navigasi lokasi.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('destinations.index') }}" class="btn btn-light text-success fw-bold px-4 py-2 rounded-3">
                        <i class="bi bi-compass me-1"></i> Jelajahi Wisata
                    </a>
                    <a href="{{ route('about') }}" class="btn btn-outline-light px-4 py-2 rounded-3">
                        Pelajari NUSCAPE
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                @if($featuredDestinations->isNotEmpty())
                    <div class="card border-0 rounded-4 overflow-hidden shadow">
                        <img src="{{ $featuredDestinations->first()->main_image_url }}" alt="{{ $featuredDestinations->first()->name }}" style="height: 290px; object-fit: cover;">
                        <div class="card-body bg-white text-dark p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <small class="text-success fw-bold">{{ $featuredDestinations->first()->category->name }}</small>
                                    <h6 class="fw-bold mb-0">{{ $featuredDestinations->first()->name }}</h6>
                                </div>
                                <a href="{{ route('destinations.show', $featuredDestinations->first()->slug) }}" class="btn btn-sm btn-nuscape">Lihat</a>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Kategori Wisata -->
    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="fw-bold mb-1">Kategori Wisata</h2>
                <p class="text-muted mb-0">Temukan ragam pilihan destinasi sesuai minat perjalanan Anda di Jember.</p>
            </div>
        </div>
        <div class="row g-3">
            @foreach($categories as $category)
                <div class="col-md-6 col-lg-3">
                    <a href="{{ route('destinations.index', ['category' => $category->id]) }}" class="text-decoration-none">
                        <div class="card h-100 border-0 shadow-sm rounded-4 p-3 bg-white">
                            <div class="card-body">
                                <span class="badge-category mb-2 d-inline-block">{{ $category->destinations_count }} Destinasi</span>
                                <h5 class="fw-bold text-dark mt-1">{{ $category->name }}</h5>
                                <p class="text-muted small mb-0">{{ Str::limit($category->description, 90) }}</p>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Destinasi Wisata Unggulan -->
    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="fw-bold mb-1">Destinasi Wisata Unggulan</h2>
                <p class="text-muted mb-0">Rekomendasi destinasi populer di Kabupaten Jember yang siap dikunjungi.</p>
            </div>
            <a href="{{ route('destinations.index') }}" class="btn btn-outline-nuscape btn-sm">Lihat Semua</a>
        </div>

        <div class="row g-4">
            @foreach($featuredDestinations as $dest)
                <div class="col-md-6 col-lg-4">
                    <div class="card-destination d-flex flex-column">
                        <img src="{{ $dest->main_image_url }}" alt="{{ $dest->name }}">
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge-category">{{ $dest->category->name }}</span>
                                <span class="fw-bold text-success small">{{ $dest->formatted_price }}</span>
                            </div>
                            <h5 class="fw-bold mb-2">{{ $dest->name }}</h5>
                            <p class="text-muted small mb-3 flex-grow-1">{{ Str::limit($dest->description, 110) }}</p>
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <small class="text-muted"><i class="bi bi-clock me-1"></i>{{ $dest->opening_hours }}</small>
                                <a href="{{ route('destinations.show', $dest->slug) }}" class="btn btn-sm btn-nuscape">Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Pengenalan Potensi Wisata Jember -->
    <section class="bg-white rounded-4 p-4 p-lg-5 border shadow-sm">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="text-success fw-bold small text-uppercase">Potensi Pariwisata Daerah</span>
                <h2 class="fw-bold mt-1 mb-3">Mengapa Menjelajahi Kabupaten Jember?</h2>
                <p class="text-muted mb-3">
                    Kabupaten Jember memiliki bentang alam yang lengkap mulai dari gugusan pantai selatan di pesisir Samudra Hindia, lereng Pegunungan Argopuro yang sejuk, agrowisata perkebunan kopi dan kakao bersejarah, hingga kekayaan budaya masyarakat Pandhalungan.
                </p>
                <p class="text-muted mb-0">
                    Melalui <strong>NUSCAPE</strong>, wisatawan dapat memeriksa informasi tiket, jam operasional, fasilitas, serta lokasi geografis yang terus diperbarui secara kolaboratif melalui laporan pengunjung dan verifikasi Administrator.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="p-4 rounded-4" style="background-color: var(--nuscape-sand);">
                    <div class="display-5 fw-bold text-success">{{ $totalDestinations }}</div>
                    <div class="fw-semibold text-dark mb-3">Destinasi Terdata di Jember</div>
                    <a href="{{ route('destinations.index') }}" class="btn btn-nuscape w-100">Mulai Eksplorasi</a>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection