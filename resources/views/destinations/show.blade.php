@extends('layouts.app')

@section('title', $destination->name . ' — NUSCAPE')

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-success text-decoration-none">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('destinations.index') }}" class="text-success text-decoration-none">Katalog Wisata</a></li>
            <li class="breadcrumb-item active">{{ $destination->name }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <!-- Kolom Utama: Foto, Deskripsi, Galeri, Peta -->
        <div class="col-lg-8">
            <div class="bg-white rounded-4 overflow-hidden shadow-sm border mb-4">
                <img src="{{ $destination->main_image_url }}" alt="{{ $destination->name }}" class="w-100" style="max-height: 430px; object-fit: cover;">
                <div class="p-4">
                    <span class="badge-category mb-2 d-inline-block">{{ $destination->category->name }}</span>
                    <h1 class="fw-bold mb-3">{{ $destination->name }}</h1>
                    <p class="text-secondary mb-0" style="white-space: pre-line;">{{ $destination->description }}</p>
                </div>
            </div>

            <!-- Galeri Foto -->
            <div class="bg-white rounded-4 p-4 shadow-sm border mb-4">
                <h4 class="fw-bold mb-3"><i class="bi bi-images text-success me-2"></i>Galeri Foto</h4>
                @if($destination->galleries->isEmpty())
                    <p class="text-muted small mb-0">Belum ada foto tambahan pada galeri destinasi ini.</p>
                @else
                    <div class="row g-3">
                        @foreach($destination->galleries as $photo)
                            <div class="col-md-6">
                                <div class="border rounded-3 overflow-hidden h-100">
                                    <img src="{{ $photo->image_url }}" alt="{{ $photo->caption ?? $destination->name }}" class="w-100" style="height: 200px; object-fit: cover;">
                                    @if($photo->caption)
                                        <div class="p-2 small text-muted bg-light">{{ $photo->caption }}</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Peta Interaktif Leaflet & OpenStreetMap -->
            <div class="bg-white rounded-4 p-4 shadow-sm border">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
                    <div>
                        <h4 class="fw-bold mb-0"><i class="bi bi-map text-success me-2"></i>Peta Interaktif Lokasi</h4>
                        <small class="text-muted">Koordinat: <strong>{{ $destination->latitude }}, {{ $destination->longitude }}</strong></small>
                    </div>
                    <a href="{{ $destination->google_maps_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-nuscape">
                        <i class="bi bi-sign-turn-right-fill me-1"></i> Petunjuk Arah ke Google Maps
                    </a>
                </div>
                <div id="destination-map"></div>
            </div>
        </div>

        <!-- Kolom Informasi Praktis & Fasilitas -->
        <div class="col-lg-4">
            <div class="bg-white rounded-4 p-4 shadow-sm border mb-4">
                <h5 class="fw-bold mb-3">Informasi Wisata</h5>
                <ul class="list-unstyled d-grid gap-3 mb-4">
                    <li class="d-flex gap-3">
                        <i class="bi bi-ticket-perforated fs-5 text-success"></i>
                        <div>
                            <small class="text-muted d-block">Harga Tiket Masuk</small>
                            <span class="fw-bold fs-5 text-success">{{ $destination->formatted_price }}</span>
                        </div>
                    </li>
                    <li class="d-flex gap-3">
                        <i class="bi bi-clock fs-5 text-success"></i>
                        <div>
                            <small class="text-muted d-block">Jam Operasional</small>
                            <span class="fw-semibold">{{ $destination->opening_hours }}</span>
                        </div>
                    </li>
                    <li class="d-flex gap-3">
                        <i class="bi bi-geo-alt fs-5 text-success"></i>
                        <div>
                            <small class="text-muted d-block">Alamat Lengkap</small>
                            <span class="fw-medium">{{ $destination->address }}</span>
                        </div>
                    </li>
                    <li class="d-flex gap-3">
                        <i class="bi bi-pin-map fs-5 text-success"></i>
                        <div>
                            <small class="text-muted d-block">Titik Koordinat</small>
                            <code>{{ $destination->latitude }}, {{ $destination->longitude }}</code>
                        </div>
                    </li>
                </ul>

                <a href="{{ $destination->google_maps_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-nuscape w-100 mb-2">
                    <i class="bi bi-geo-alt-fill me-1"></i> Buka di Google Maps
                </a>

                @auth
                    @if(!Auth::user()->isAdmin())
                        <a href="{{ route('user.reports.create', ['destination_id' => $destination->id]) }}" class="btn btn-outline-nuscape w-100">
                            <i class="bi bi-flag me-1"></i> Laporkan Koreksi Informasi
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-nuscape w-100">
                        <i class="bi bi-google me-1"></i> Login untuk Lapor Koreksi
                    </a>
                @endauth
            </div>

            <!-- Daftar Fasilitas -->
            <div class="bg-white rounded-4 p-4 shadow-sm border">
                <h5 class="fw-bold mb-3">Fasilitas Tersedia</h5>
                @if($destination->facilities->isEmpty())
                    <p class="text-muted small mb-0">Belum ada data fasilitas tercatat.</p>
                @else
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($destination->facilities as $facility)
                            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill fw-normal">
                                <i class="bi bi-check-circle-fill text-success me-1"></i>{{ $facility->name }}
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const lat = {{ (float) $destination->latitude }};
        const lng = {{ (float) $destination->longitude }};

        const map = L.map('destination-map').setView([lat, lng], 14);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        L.marker([lat, lng])
            .addTo(map)
            .bindPopup(`<strong>{{ addslashes($destination->name) }}</strong><br><small>{{ addslashes($destination->address) }}</small>`)
            .openPopup();
    });
</script>
@endpush