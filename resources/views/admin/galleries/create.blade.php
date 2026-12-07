@extends('layouts.admin')

@section('page_title', 'Unggah Foto Galeri')

@section('content')
<div class="col-lg-6 bg-white p-4 rounded-4 border shadow-sm">
    <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold">Destinasi Wisata <span class="text-danger">*</span></label>
            <select name="destination_id" class="form-select @error('destination_id') is-invalid @enderror" required>
                <option value="">-- Pilih Destinasi --</option>
                @foreach($destinations as $dest)
                    <option value="{{ $dest->id }}" {{ old('destination_id') == $dest->id ? 'selected' : '' }}>{{ $dest->name }}</option>
                @endforeach
            </select>
            @error('destination_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Pilih Foto (JPG, JPEG, PNG, WEBP — Maks. 5MB) <span class="text-danger">*</span></label>
            <input type="file" name="image" id="galleryImageInput" class="form-control @error('image') is-invalid @enderror" accept=".jpg,.jpeg,.png,.webp" required>
            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <img id="galleryPreview" src="#" alt="Preview" class="img-fluid rounded-3 mt-3 d-none border" style="max-height: 220px;">
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Keterangan / Caption Foto</label>
            <input type="text" name="caption" class="form-control" value="{{ old('caption') }}" placeholder="Contoh: Panorama matahari terbit di pantai">
        </div>

        <button type="submit" class="btn btn-nuscape">Unggah Foto</button>
        <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('galleryImageInput').addEventListener('change', function (e) {
        const file = e.target.files[0];
        const preview = document.getElementById('galleryPreview');
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
        }
    });
</script>
@endpush
