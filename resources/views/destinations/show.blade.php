@extends('layouts.app')

@section('title', ($destination->name ?? 'Detail Destinasi') . ' — NUSCAPE')

@section('content')
@php
    $raw = $destination->main_image ?? $destination->image ?? $destination->thumbnail ?? null;
    $heroImg = ($raw && \Illuminate\Support\Str::startsWith($raw, 'http'))
        ? $raw
        : (($raw && file_exists(public_path('storage/' . $raw)))
            ? asset('storage/' . $raw)
            : 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1600&q=85');
    $price = $destination->ticket_price ?? $destination->price ?? 0;
    $lat = $destination->latitude ?? -8.4278;
    $lng = $destination->longitude ?? 113.5553;
    $mapsDestination = urlencode($destination->name . ', ' . ($destination->address ?? 'Kabupaten Jember'));
@endphp

<section class="position-relative text-white py-5"
         style="min-height: 400px; background: linear-gradient(180deg, rgba(19,60,41,0.45) 0%, rgba(19,60,41,0.92) 100%), url('{{ $heroImg }}') center/cover no-repeat; display: flex; align-items: flex-end;">
    <div class="container py-3">
        <a href="{{ route('destinations.index') }}" class="btn btn-outline-blush btn-sm rounded-pill px-3 mb-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
        </a>
        <div class="mb-2">
            <span class="badge rounded-pill px-3 py-2" style="background: #fce7f3; color: #e05279; font-weight: 600;">
                {{ $destination->category->name ?? 'Wisata Jember' }}
            </span>
        </div>
        <h1 class="display-4 fw-bold mb-2" style="font-family: var(--font-serif);">
            {{ $destination->name }}
        </h1>
        <p class="mb-0" style="color: #fbcfe8;">
            <i class="bi bi-geo-alt-fill me-1"></i> {{ $destination->address ?? 'Kabupaten Jember, Jawa Timur' }}
        </p>
    </div>
</section>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card bg-white p-4 p-md-5 mb-4">
                <span class="badge badge-pink-soft rounded-pill px-3 py-1 mb-2" style="width: fit-content;">TENTANG DESTINASI</span>
                <h2 class="h3 fw-bold text-nuscape mb-3">Deskripsi & Daya Tarik</h2>
                <p class="text-secondary lh-lg mb-4" style="white-space: pre-line;">
                    {{ $destination->description }}
                </p>

                @if(isset($destination->facilities) && $destination->facilities->isNotEmpty())
                    <hr style="border-color: rgba(224, 82, 121, 0.16);">
                    <h3 class="h4 fw-bold text-nuscape mb-3">Fasilitas Tersedia</h3>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($destination->facilities as $facility)
                            <span class="badge badge-green-soft rounded-pill px-3 py-2 fs-6 fw-normal">
                                <i class="bi bi-check-circle-fill text-pink-rose me-1"></i> {{ $facility->name }}
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>

            @if(isset($destination->galleries) && $destination->galleries->isNotEmpty())
                <div class="card bg-white p-4 mb-4">
                    <h3 class="h4 fw-bold text-nuscape mb-3">Galeri Foto</h3>
                    <div class="row g-3">
                        @foreach($destination->galleries as $gallery)
                            @php
                                $gPath = $gallery->image_path ?? $gallery->image ?? '';
                                $gUrl = \Illuminate\Support\Str::startsWith($gPath, 'http') ? $gPath : asset('storage/' . $gPath);
                            @endphp
                            <div class="col-6 col-md-4">
                                <img src="{{ $gUrl }}" alt="{{ $gallery->caption ?? $destination->name }}"
                                     class="w-100 rounded-4 object-fit-cover" style="height: 170px;">
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="card bg-white p-4">
                <h3 class="h4 fw-bold text-nuscape mb-3">Peta Lokasi</h3>
                <div id="detail-map"></div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card bg-white p-4 sticky-top" style="top: 90px;">
                <span class="badge badge-pink-soft rounded-pill px-3 py-1 mb-2" style="width: fit-content;">INFORMASI KUNJUNGAN</span>
                <h3 class="h4 fw-bold text-nuscape mb-4">Detail Tiket & Jam Buka</h3>

                <div class="p-3 rounded-4 mb-3" style="background: #fdf2f6; border: 1px solid rgba(224, 82, 121, 0.18);">
                    <div class="small text-muted">Harga Tiket Masuk</div>
                    <div class="fs-4 fw-bold text-pink-rose">
                        {{ $price > 0 ? 'Rp ' . number_format($price, 0, ',', '.') : 'Gratis' }}
                    </div>
                </div>

                <div class="p-3 rounded-4 mb-4" style="background: #e8f3ed;">
                    <div class="small text-muted">Jam Operasional</div>
                    <div class="fw-bold text-nuscape">
                        <i class="bi bi-clock me-1"></i>
                        {{ $destination->opening_hours ?? $destination->open_hours ?? '07.00 - 17.00 WIB' }}
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <a href="https://www.google.com/maps/dir/?api=1&destination={{ $mapsDestination }}"
                       target="_blank" rel="noopener noreferrer" class="btn btn-nuscape py-2 rounded-pill">
                        <i class="bi bi-cursor-fill me-1"></i> Petunjuk Arah
                    </a>

                    @auth
                        <a href="{{ route('user.reports.create', ['destination_id' => $destination->id]) }}"
                           class="btn btn-outline-blush text-pink-rose py-2 rounded-pill"
                           style="border-color: #f9a8d4; color: #e05279 !important;">
                            <i class="bi bi-flag me-1"></i> Laporkan Pembaruan Info
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="btn btn-outline-secondary py-2 rounded-pill small">
                            Masuk untuk Melaporkan Koreksi Info
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const lat = {{ $lat }};
        const lng = {{ $lng }};
        const map = L.map('detail-map').setView([lat, lng], 14);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        L.marker([lat, lng]).addTo(map)
            .bindPopup(@json($destination->name))
            .openPopup();
    });
</script>
@endpush
