@extends('layouts.app')

@section('title', 'NUSCAPE — Jelajahi Pesona Alam & Budaya Kabupaten Jember')

@section('content')
@php
    $heroDestinations = ($featuredDestinations ?? $destinations ?? \App\Models\Destination::with('category')->latest()->take(6)->get());
    $allCategories = ($categories ?? \App\Models\Category::all());
    $fallbackPhotos = [
        'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1432405972618-c60b0225b8f9?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&w=600&q=80',
    ];
@endphp

<!-- HERO SECTION (Gaya Referensi + Tema Pink & Hijau) -->
<section class="hero-elevate">
    <div class="container text-center my-auto pt-3">
        <span class="badge rounded-pill px-3 py-2 mb-3" style="background: rgba(252, 231, 243, 0.16); color: #fbcfe8; border: 1px solid rgba(252, 231, 243, 0.3); letter-spacing: 0.08em;">
            <i class="bi bi-geo-alt-fill me-1"></i> KABUPATEN JEMBER, JAWA TIMUR
        </span>

        <h1 class="hero-elevate-title mb-3">
            Ke Mana Langkahmu Berikutnya?
        </h1>

        <p class="hero-elevate-subtitle mb-4">
            Alamnya luas, memukau, dan menanti untuk dijelajahi. Temukan pesona pantai selatan, air terjun, dan wisata edukasi terbaik di Jember.
        </p>

        <div class="mb-5">
            <a href="{{ route('destinations.index') }}" class="btn btn-blush-pill">
                Jelajahi Destinasi
            </a>
        </div>

        <!-- Floating Glass Search Bar -->
        <form action="{{ route('destinations.index') }}" method="GET" class="glass-search-bar text-start mb-5">
            <div class="row g-2 align-items-center">
                <div class="col-md-5 search-divider">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-geo-alt text-white-50 fs-4"></i>
                        <div class="w-100">
                            <label class="glass-search-label">Destinasi</label>
                            <input type="text" name="search" spellcheck="false" autocomplete="off"
                                   class="form-control glass-search-input" placeholder="Mau wisata ke mana?">
                        </div>
                    </div>
                </div>

                <div class="col-md-4 ps-md-4">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-tags text-white-50 fs-4"></i>
                        <div class="w-100">
                            <label class="glass-search-label">Kategori Wisata</label>
                            <select name="category" class="form-select glass-search-select">
                                <option value="">Semua Kategori</option>
                                @foreach($allCategories as $cat)
                                    <option value="{{ $cat->slug ?? $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 text-md-end">
                    <button type="submit" class="btn btn-pink-pill w-100">
                        <i class="bi bi-search me-2"></i> Cari
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Baris 6 Kartu Destinasi di Bawah Hero -->
    <div class="container">
        <div class="row g-3">
            @forelse($heroDestinations as $index => $dest)
                @php
                    $rawImg = $dest->main_image ?? $dest->image ?? $dest->thumbnail ?? $dest->cover_image ?? null;
                    $imgUrl = ($rawImg && \Illuminate\Support\Str::startsWith($rawImg, 'http'))
                        ? $rawImg
                        : (($rawImg && file_exists(public_path('storage/' . $rawImg)))
                            ? asset('storage/' . $rawImg)
                            : $fallbackPhotos[$index % count($fallbackPhotos)]);
                @endphp
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('destinations.show', $dest->slug ?? $dest->id) }}" class="hero-dest-card">
                        <img src="{{ $imgUrl }}" alt="{{ $dest->name }}">
                        <div class="hero-dest-overlay" style="justify-content: flex-end;">
                            <div>
                                <div class="hero-dest-title text-truncate">{{ $dest->name }}</div>
                                <span class="hero-dest-loc text-truncate">{{ $dest->category->name ?? 'Wisata Jember' }}</span>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                @foreach(['Pantai Tanjung Papuma', 'Teluk Love Payangan', 'Puncak Rembangan', 'Air Terjun Tancak', 'Pantai Watu Ulo', 'Taman Botani'] as $i => $sampleName)
                    <div class="col-6 col-md-4 col-lg-2">
                        <a href="{{ route('destinations.index') }}" class="hero-dest-card">
                            <img src="{{ $fallbackPhotos[$i] }}" alt="{{ $sampleName }}">
                            <div class="hero-dest-overlay" style="justify-content: flex-end;">
                                <div>
                                    <div class="hero-dest-title text-truncate">{{ $sampleName }}</div>
                                    <span class="hero-dest-loc">Kabupaten Jember</span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            @endforelse
        </div>
    </div>
</section>

<!-- SECTION KATEGORI & REKOMENDASI -->
<section class="container py-5 mt-3">
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
        <div>
            <span class="badge badge-pink-soft rounded-pill px-3 py-2 mb-2">KATEGORI PILIHAN</span>
            <h2 class="fw-bold display-6 text-nuscape mb-0">Temukan Gaya Liburanmu</h2>
        </div>
        <a href="{{ route('destinations.index') }}" class="btn btn-outline-success rounded-pill px-4 mt-2 mt-md-0">
            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="row g-3">
        @foreach($allCategories as $cat)
            <div class="col-6 col-md-4 col-lg-3">
                <a href="{{ route('destinations.index', ['category' => $cat->slug ?? $cat->id]) }}"
                   class="card border-0 shadow-sm rounded-4 p-3 text-decoration-none h-100 card-destination bg-white">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width: 46px; height: 46px; background-color: #fce7f3; color: #e05279;">
                            <i class="bi bi-compass fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-nuscape mb-0">{{ $cat->name }}</h6>
                            <small class="text-muted">Eksplorasi Jember</small>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</section>
@endsection
