@extends('layouts.admin')

@section('page_title', 'Manajemen Destinasi Wisata')

@section('content')
<div class="bg-white p-4 rounded-4 border shadow-sm">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <form action="{{ route('admin.destinations.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="search" class="form-control" placeholder="Cari nama destinasi..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-outline-nuscape">Cari</button>
        </form>
        <a href="{{ route('admin.destinations.create') }}" class="btn btn-nuscape">
            <i class="bi bi-plus-lg me-1"></i> Tambah Destinasi
        </a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>Foto</th>
                    <th>Nama Destinasi</th>
                    <th>Kategori</th>
                    <th>Tiket Masuk</th>
                    <th>Jam Buka</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($destinations as $dest)
                    @php
                        $rawImg = $dest->main_image ?? $dest->image ?? $dest->thumbnail ?? null;
                        $thumbUrl = ($rawImg && \Illuminate\Support\Str::startsWith($rawImg, 'http'))
                            ? $rawImg
                            : (($rawImg && file_exists(public_path('storage/' . $rawImg)))
                                ? asset('storage/' . $rawImg)
                                : ($dest->main_image_url ?? 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=300&q=80'));
                    @endphp
                    <tr>
                        <td>
                            <img src="{{ $thumbUrl }}" alt="{{ $dest->name }}" class="rounded-3" width="68" height="48" style="object-fit: cover;">
                        </td>
                        <td class="fw-semibold">{{ $dest->name }}</td>
                        <td><span class="badge-category">{{ $dest->category->name }}</span></td>
                        <td>{{ $dest->formatted_price }}</td>
                        <td class="small">{{ $dest->opening_hours }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.destinations.show', $dest) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                            <a href="{{ route('admin.destinations.edit', $dest) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('admin.destinations.destroy', $dest) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus destinasi ini beserta foto terkait?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">Belum ada data destinasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $destinations->links() }}</div>
</div>
@endsection
