@extends('layouts.admin')

@section('page_title', 'Detail Destinasi Wisata')

@section('content')
@php
    $mainImageUrl = ($destination->main_image && !str_ends_with($destination->main_image, '.svg'))
        ? asset('storage/' . $destination->main_image)
        : asset('images/default-wisata.jpg');
@endphp

<div class="bg-white p-4 rounded-4 border shadow-sm mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 pb-3 mb-4 border-bottom">
        <div>
            <a href="{{ route('admin.destinations.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill mb-2">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Destinasi
            </a>
            <h4 class="fw-bold text-nuscape mb-1">{{ $destination->name }}</h4>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="badge badge-green-soft rounded-pill">
                    {{ $destination->category->name ?? 'Tanpa Kategori' }}
                </span>
                <span class="small text-muted">
                    <i class="bi bi-geo-alt me-1"></i>{{ $destination->address }}
                </span>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('destinations.show', $destination->slug) }}"
               target="_blank" rel="noopener noreferrer"
               class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Halaman Publik
            </a>
            <a href="{{ route('admin.galleries.index', ['destination_id' => $destination->id]) }}"
               class="btn btn-sm btn-outline-nuscape">
                <i class="bi bi-images me-1"></i> Kelola Galeri ({{ $destination->galleries->count() }})
            </a>
            <a href="{{ route('admin.destinations.edit', $destination) }}"
               class="btn btn-sm btn-nuscape">
                <i class="bi bi-pencil-square me-1"></i> Edit Destinasi
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="rounded-4 overflow-hidden border mb-3" style="height: 280px;">
                <img src="{{ $mainImageUrl }}"
                     onerror="this.onerror=null;this.src='{{ asset('images/default-wisata.jpg') }}';"
                     alt="{{ $destination->name }}"
                     class="w-100 h-100 object-fit-cover">
            </div>

            <div class="row g-2">
                <div class="col-6">
                    <div class="p-3 rounded-4 border bg-light h-100">
                        <div class="small text-muted mb-1">Harga Tiket Masuk</div>
                        <div class="fw-bold text-nuscape">
                            {{ $destination->ticket_price > 0 ? 'Rp ' . number_format($destination->ticket_price, 0, ',', '.') : 'Gratis' }}
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3 rounded-4 border bg-light h-100">
                        <div class="small text-muted mb-1">Jam Operasional</div>
                        <div class="fw-bold text-nuscape">{{ $destination->opening_hours ?? '-' }}</div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="p-3 rounded-4 border bg-light">
                        <div class="small text-muted mb-1">Koordinat Lokasi (Latitude, Longitude)</div>
                        <div class="fw-semibold text-dark small">
                            {{ $destination->latitude }}, {{ $destination->longitude }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="mb-4">
                <h6 class="fw-bold text-nuscape mb-2">Deskripsi Destinasi</h6>
                <p class="text-secondary lh-lg mb-0" style="white-space: pre-line;">{{ $destination->description }}</p>
            </div>

            <div class="mb-4">
                <h6 class="fw-bold text-nuscape mb-2">Fasilitas Tersedia</h6>
                @if($destination->facilities->isNotEmpty())
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($destination->facilities as $facility)
                            <span class="badge badge-green-soft rounded-pill px-3 py-2 fw-normal">
                                <i class="bi bi-check-circle me-1"></i>{{ $facility->name }}
                            </span>
                        @endforeach
                    </div>
                @else
                    <p class="small text-muted mb-0">Belum ada fasilitas yang dipilih.</p>
                @endif
            </div>

            <div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold text-nuscape mb-0">Galeri Foto Destinasi</h6>
                    <a href="{{ route('admin.galleries.index', ['destination_id' => $destination->id]) }}" class="small text-decoration-none">
                        Tambah / Hapus Foto &rarr;
                    </a>
                </div>

                @if($destination->galleries->isNotEmpty())
                    <div class="row g-2">
                        @foreach($destination->galleries as $gallery)
                            @php
                                $thumbUrl = ($gallery->image && !str_ends_with($gallery->image, '.svg') && $gallery->image !== 'default-wisata.jpg')
                                    ? asset('storage/' . $gallery->image)
                                    : asset('images/default-wisata.jpg');
                            @endphp
                            <div class="col-6 col-md-4">
                                <div class="border rounded-3 overflow-hidden h-100 bg-light">
                                    <img src="{{ $thumbUrl }}"
                                         onerror="this.onerror=null;this.src='{{ asset('images/default-wisata.jpg') }}';"
                                         alt="{{ $gallery->caption ?? $destination->name }}"
                                         class="w-100 object-fit-cover"
                                         style="height: 110px;">
                                    <div class="p-2 bg-white border-top">
                                        <small class="text-muted d-block text-truncate">
                                            {{ $gallery->caption ?? 'Tanpa keterangan' }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-3 rounded-4 border bg-light text-center small text-muted">
                        Belum ada foto pada galeri destinasi ini.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
