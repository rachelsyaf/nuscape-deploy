@extends('layouts.admin')

@section('page_title', 'Kelola Kategori Wisata')

@section('content')
<div class="bg-white p-4 rounded-4 border shadow-sm">
    <div class="d-flex justify-content-between align-items-center gap-3 mb-4">
        <h5 class="fw-bold mb-0">Daftar Kategori</h5>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-nuscape btn-sm px-3 py-2 rounded-3 fw-semibold text-nowrap">
            + Tambah Kategori
        </a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr style="background-color: #fdf2f6;">
                    <th class="text-uppercase small fw-bold py-3 px-3" style="width: 24%;">Nama Kategori</th>
                    <th class="text-uppercase small fw-bold py-3 px-3">Deskripsi</th>
                    <th class="text-uppercase small fw-bold py-3 px-3 text-nowrap" style="width: 165px;">Jumlah Destinasi</th>
                    <th class="text-uppercase small fw-bold py-3 px-3 text-end text-nowrap" style="width: 145px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td class="fw-bold text-dark py-3 px-3">
                            {{ $category->name }}
                        </td>
                        <td class="text-muted py-3 px-3">
                            {{ $category->description ?? '-' }}
                        </td>
                        <td class="py-3 px-3 text-nowrap">
                            <span class="badge bg-secondary rounded-pill px-2 py-1">
                                {{ $category->destinations_count ?? $category->destinations->count() }}
                            </span>
                        </td>
                        <td class="py-3 px-3 text-end text-nowrap">
                            <div class="d-inline-flex flex-nowrap align-items-center gap-1">
                                <a href="{{ route('admin.categories.edit', $category) }}"
                                   class="btn btn-outline-primary btn-sm px-2">
                                    Edit
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category) }}"
                                      method="POST"
                                      class="d-inline m-0"
                                      onsubmit="return confirm('Yakin ingin menghapus kategori {{ addslashes($category->name) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm px-2">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            Belum ada data kategori wisata.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
