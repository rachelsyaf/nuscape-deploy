@extends('layouts.app')

@section('title', 'Tentang Kami — NUSCAPE Jember')

@section('content')
<div class="container py-5">
    <div class="card bg-white p-4 p-md-5 shadow-sm">
        <span class="badge badge-pink-soft rounded-pill px-3 py-2 mb-3" style="width: fit-content;">
            TENTANG NUSCAPE
        </span>
        <h1 class="display-5 fw-bold text-nuscape mb-3" style="font-family: var(--font-serif);">
            Sistem Informasi Eksplorasi Destinasi Wisata Kabupaten Jember
        </h1>
        <p class="text-muted fs-6 lh-lg mb-4" style="max-width: 780px;">
            NUSCAPE hadir untuk menyediakan pusat informasi pariwisata Kabupaten Jember yang terstruktur, akurat, dan mudah diakses oleh masyarakat luas maupun wisatawan.
        </p>

        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="p-4 rounded-4 h-100" style="background: #fdf2f6; border: 1px solid rgba(224, 82, 121, 0.16);">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-map text-pink-rose fs-4"></i>
                        <h3 class="h5 fw-bold text-nuscape mb-0">Peta Interaktif & Navigasi</h3>
                    </div>
                    <p class="small text-secondary mb-0">
                        Setiap destinasi dilengkapi titik koordinat presisi pada peta Leaflet OpenStreetMap serta tautan langsung menuju petunjuk arah Google Maps.
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-4 rounded-4 h-100" style="background: #e8f3ed;">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-patch-check text-nuscape fs-4"></i>
                        <h3 class="h5 fw-bold text-nuscape mb-0">Informasi Terverifikasi</h3>
                    </div>
                    <p class="small text-secondary mb-0">
                        Pengguna terdaftar dapat mengirimkan laporan koreksi harga tiket, jam buka, atau fasilitas yang kemudian diverifikasi langsung oleh Admin.
                    </p>
                </div>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-3">
            <a href="{{ route('destinations.index') }}" class="btn btn-pink-pill px-4 py-2">
                Jelajahi Katalog Wisata
            </a>
            @guest
                <a href="{{ route('login') }}" class="btn btn-outline-nuscape rounded-pill px-4 py-2">
                    Masuk dengan Google
                </a>
            @endguest
        </div>
    </div>
</div>
@endsection
