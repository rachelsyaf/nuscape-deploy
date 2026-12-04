@extends('layouts.admin')

@section('page_title', 'Manajemen Fasilitas')

@section('content')
<div class="bg-white p-4 rounded-4 border shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Daftar Fasilitas Wisata</h5>
        <a href="{{ route('admin.facilities.create') }}" class="btn btn-nuscape btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Fasilitas
        </a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nama Fasilitas</th>
                    <th>Digunakan Pada Destinasi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($facilities as $facility)
                    <tr>
                        <td class="fw-semibold">{{ $facility->name }}</td>
                        <td>{{ $facility->destinations_count }} destinasi</td>
                        <td class="text-end">
                            <a href="{{ route('admin.facilities.edit', $facility) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('admin.facilities.destroy', $facility) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus fasilitas ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $facilities->links() }}</div>
</div>
@endsection