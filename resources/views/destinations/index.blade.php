@extends('layouts.app')

@section('title', 'Katalog Destinasi Wisata Jember — NUSCAPE')

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <h1 class="fw-bold mb-1">Katalog Destinasi Wisata Jember</h1>
        <p class="text-muted">Cari dan saring destinasi wisata berdasarkan nama, kategori, maupun rentang harga tiket masuk.</p>
    </div>

    <!-- Form Pencarian & Filter -->
    <form action="{{ route('destinations.index') }}" method="GET" class="bg-white p-4 rounded-4 shadow-sm border mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-lg-4">
                <label class="form-label small fw-semibold">Cari Nama Destinasi / Kecamatan</label>
                <input type="text" name="search" class="form-control" placeholder="Contoh: Papuma, Rembangan, Ambulu..." value="{{ request('search') }}">
            </div>
            <div class="col-lg-3">
                <label class="form-label small fw-semibold">Kategori Wisata</label>
                <select name="category" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-3">
                <label class="form-label small fw-semibold">Rentang Harga Tiket</label>
                <select name="price_range" class="form-select">
                    <option value="">Semua Harga</option>
                    <option value="free" {{ request('price_range') === 'free' ? 'selected' : '' }}>Gratis (Rp 0)</option>
                    <option value="under_15k" {{ request('price_range') === 'under_15k' ? 'selected' : '' }}>Rp 1 - Rp 15.000</option>
                    <option value="15k_25k" {{ request('price_range') === '15k_25k' ? 'selected' : '' }}>Rp 15.001 - Rp 25.000</option>
                    <option value="above_25k" {{ request('price_range') === 'above_25k' ? 'selected' : '' }}>Di atas Rp 25.000</option>
                </select>
            </div>
            <div class="col-lg-2 d-flex gap-2">
                <button type="submit" class="btn btn-nuscape w-100">
                    <i class="bi bi-search me-1"></i> Cari
                </button>
                @if(request()->hasAny(['search', 'category', 'price_range']))
                    <a href="{{ route('destinations.index') }}" class="btn btn-outline-secondary" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
            </div>
        </div>
    </form>

    <!-- Daftar Card Destinasi -->
    @if($destinations->isEmpty())
        <div class="bg-white rounded-4 p-5 text-center border">
            <i class="bi bi-search display-4 text-muted"></i>
            <h5 class="fw-bold mt-3">Destinasi Tidak Ditemukan</h5>
            <p class="text-muted">Coba ubah kata kunci pencarian atau atur ulang filter kategori dan harga tiket.</p>
            <a href="{{ route('destinations.index') }}" class="btn btn-nuscape">Tampilkan Semua Destinasi</a>
        </div>
    @else
        <div class="row g-4">
            @foreach($destinations as $destination)
                <div class="col-md-6 col-lg-4">
                    <div class="card-destination d-flex flex-column">
                        <img src="{{ $destination->main_image_url }}" alt="{{ $destination->name }}">
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge-category">{{ $destination->category->name }}</span>
                                <span class="fw-bold text-success">{{ $destination->formatted_price }}</span>
                            </div>
                            <h5 class="fw-bold mb-2">{{ $destination->name }}</h5>
                            <p class="text-muted small mb-2">
                                <i class="bi bi-geo-alt text-success me-1"></i>{{ Str::limit($destination->address, 65) }}
                            </p>
                            <p class="text-muted small mb-3 flex-grow-1">{{ Str::limit($destination->description, 100) }}</p>
                            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                <small class="text-muted"><i class="bi bi-clock me-1"></i>{{ $destination->opening_hours }}</small>
                                <a href="{{ route('destinations.show', $destination->slug) }}" class="btn btn-sm btn-nuscape">Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $destinations->links() }}
        </div>
    @endif
</div>
@endsection