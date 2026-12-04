@extends('layouts.admin')

@section('page_title', 'Detail Destinasi: ' . $destination->name)

@section('content')
<div class="bg-white p-4 rounded-4 border shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="{{ route('admin.destinations.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <div class="d-flex gap-2">
            <a href="{{ route('destinations.show', $destination->slug) }}" target="_blank" class="btn btn-outline-nuscape btn-sm">Lihat Tampilan Publik</a>
            <a href="{{ route('admin.destinations.edit', $destination) }}" class="btn btn-nuscape btn-sm">Edit Destinasi</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-5">
            <img src="{{ $destination->main_image_url }}" alt="{{ $destination->name }}" class="w-100 rounded-4 border">
        </div>
        <div class="col-md-7">
            <span class="badge-category mb-2 d-inline-block">{{ $destination->category->name }}</span>
            <h3 class="fw-bold">{{ $destination->name }}</h3>
            <p class="text-muted">{{ $destination->description }}</p>
            <table class="table table-sm">
                <tr><th width="160">Alamat</th><td>{{ $destination->address }}</td></tr>
                <tr><th>Harga Tiket</th><td>{{ $destination->formatted_price }}</td></tr>
                <tr><th>Jam Operasional</th><td>{{ $destination->opening_hours }}</td></tr>
                <tr><th>Koordinat</th><td>{{ $destination->latitude }}, {{ $destination->longitude }}</td></tr>
                <tr>
                    <th>Fasilitas</th>
                    <td>{{ $destination->facilities->pluck('name')->join(', ') ?: '-' }}</td>
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection