@extends('layouts.admin')

@section('page_title', 'Manajemen Galeri Foto')

@section('content')
<div class="bg-white p-4 rounded-4 border shadow-sm">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <form action="{{ route('admin.galleries.index') }}" method="GET" class="d-flex gap-2">
            <select name="destination_id" class="form-select">
                <option value="">Semua Destinasi</option>
                @foreach($destinations as $dest)
                    <option value="{{ $dest->id }}" {{ request('destination_id') == $dest->id ? 'selected' : '' }}>{{ $dest->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-outline-nuscape">Filter</button>
        </form>

        <a href="{{ route('admin.galleries.create') }}" class="btn btn-nuscape">
            <i class="bi bi-cloud-upload me-1"></i> Unggah Foto Galeri
        </a>
    </div>

    <div class="row g-3">
        @forelse($galleries as $item)
            <div class="col-md-6 col-lg-3">
                <div class="border rounded-4 overflow-hidden h-100 d-flex flex-column">
                    <img src="{{ $item->image_url }}" alt="{{ $item->caption }}" style="height: 170px; object-fit: cover;">
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <span class="badge-category mb-1 align-self-start">{{ $item->destination->name }}</span>
                        <p class="small text-muted flex-grow-1 mb-2">{{ $item->caption ?? 'Tanpa keterangan' }}</p>
                        <form action="{{ route('admin.galleries.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus foto galeri ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger w-100">Hapus Foto</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center text-muted py-4">Belum ada foto galeri.</div>
        @endforelse
    </div>
    <div class="mt-4">{{ $galleries->links() }}</div>
</div>
@endsection