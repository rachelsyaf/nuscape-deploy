@extends('layouts.app')

@section('title', 'Tentang Kami — NUSCAPE')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="bg-white rounded-4 p-4 p-lg-5 shadow-sm border">
                <span class="badge-category mb-3 d-inline-block">Tentang NUSCAPE</span>
                <h1 class="fw-bold mb-3">Sistem Informasi Eksplorasi Destinasi Wisata Kabupaten Jember</h1>
                <p class="lead text-muted mb-4">
                    NUSCAPE hadir untuk menyediakan pusat informasi pariwisata Kabupaten Jember yang terstruktur, akurat, dan mudah diakses oleh masyarakat luas maupun wisatawan.
                </p>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="p-3 rounded-3" style="background-color: var(--nuscape-cream);">
                            <h6 class="fw-bold text-success"><i class="bi bi-map me-2"></i>Peta Interaktif & Navigasi</h6>
                            <p class="small text-muted mb-0">Setiap destinasi dilengkapi titik koordinat presisi pada peta Leaflet OpenStreetMap serta tautan langsung menuju petunjuk arah Google Maps.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3" style="background-color: var(--nuscape-cream);">
                            <h6 class="fw-bold text-success"><i class="bi bi-shield-check me-2"></i>Informasi Terverifikasi</h6>
                            <p class="small text-muted mb-0">Pengguna terdaftar dapat mengirimkan laporan koreksi harga tiket, jam buka, atau fasilitas yang kemudian diverifikasi langsung oleh Admin.</p>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-3">
                    <a href="{{ route('destinations.index') }}" class="btn btn-nuscape">Jelajahi Katalog Wisata</a>
                    <a href="{{ route('login') }}" class="btn btn-outline-nuscape">Masuk dengan Google</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection