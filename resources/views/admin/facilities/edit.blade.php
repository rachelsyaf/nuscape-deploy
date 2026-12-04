@extends('layouts.admin')

@section('page_title', 'Edit Fasilitas')

@section('content')
<div class="col-lg-6 bg-white p-4 rounded-4 border shadow-sm">
    <form action="{{ route('admin.facilities.update', $facility) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Fasilitas <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $facility->name) }}" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <button type="submit" class="btn btn-nuscape">Perbarui Fasilitas</button>
        <a href="{{ route('admin.facilities.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div>
@endsection