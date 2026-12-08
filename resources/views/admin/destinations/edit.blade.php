@extends('layouts.admin')

@section('page_title', 'Edit Destinasi Wisata')

@section('content')
<div class="bg-white p-4 rounded-4 border shadow-sm">
    <form action="{{ route('admin.destinations.update', $destination) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nama Destinasi <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $destination->name) }}" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Kategori Wisata <span class="text-danger">*</span></label>
                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $destination->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Harga Tiket Masuk (Rp) <span class="text-danger">*</span></label>
                <input type="number" name="ticket_price" min="0" class="form-control" value="{{ old('ticket_price', $destination->ticket_price) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Jam Operasional <span class="text-danger">*</span></label>
                <input type="text" name="opening_hours" class="form-control" value="{{ old('opening_hours', $destination->opening_hours) }}" required>
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                <textarea name="address" rows="2" class="form-control" required>{{ old('address', $destination->address) }}</textarea>
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Deskripsi Destinasi <span class="text-danger">*</span></label>
                <textarea name="description" rows="4" class="form-control" required>{{ old('description', $destination->description) }}</textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Latitude <span class="text-danger">*</span></label>
                <input type="text" id="latInput" name="latitude" class="form-control" value="{{ old('latitude', $destination->latitude) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Longitude <span class="text-danger">*</span></label>
                <input type="text" id="lngInput" name="longitude" class="form-control" value="{{ old('longitude', $destination->longitude) }}" required>
            </div>

            <div class="col-12">
                <div id="admin-picker-map" style="height: 260px;"></div>
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Fasilitas Tersedia</label>
                <div class="row g-2">
                    @foreach($facilities as $facility)
                        <div class="col-md-4 col-lg-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="facilities[]" value="{{ $facility->id }}" id="fac_{{ $facility->id }}"
                                    {{ in_array($facility->id, old('facilities', $selectedFacilities)) ? 'checked' : '' }}>
                                <label class="form-check-label small" for="fac_{{ $facility->id }}">{{ $facility->name }}</label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">
                    Ganti Foto Utama (Opsional)
                    <span id="previewBadge" class="badge bg-success-subtle text-success border border-success-subtle ms-2 d-none">
                        Pratinjau Foto Baru
                    </span>
                </label>
                <div class="mb-2">
                    <img id="mainImagePreview"
                         src="{{ $destination->main_image_url }}"
                         alt="{{ $destination->name }}"
                         class="rounded-3 border object-fit-cover"
                         style="height: 130px; min-width: 180px; max-width: 100%;">
                </div>
                <input type="file"
                       id="mainImageInput"
                       name="main_image"
                       class="form-control @error('main_image') is-invalid @enderror"
                       accept=".jpg,.jpeg,.png,.webp">
                @error('main_image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text">Format: JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.</div>
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-nuscape">Perbarui Destinasi</button>
            <a href="{{ route('admin.destinations.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Peta pemilihan koordinat
        const latInput = document.getElementById('latInput');
        const lngInput = document.getElementById('lngInput');
        const initLat = parseFloat(latInput.value);
        const initLng = parseFloat(lngInput.value);

        const map = L.map('admin-picker-map').setView([initLat, initLng], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        let marker = L.marker([initLat, initLng]).addTo(map);

        map.on('click', function (e) {
            const lat = e.latlng.lat.toFixed(7);
            const lng = e.latlng.lng.toFixed(7);
            latInput.value = lat;
            lngInput.value = lng;
            marker.setLatLng([lat, lng]);
        });

        // Live preview foto utama saat Choose File
        const mainImageInput = document.getElementById('mainImageInput');
        const mainImagePreview = document.getElementById('mainImagePreview');
        const previewBadge = document.getElementById('previewBadge');

        if (mainImageInput && mainImagePreview) {
            mainImageInput.addEventListener('change', function (e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (ev) {
                        mainImagePreview.src = ev.target.result;
                        if (previewBadge) {
                            previewBadge.classList.remove('d-none');
                        }
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    });
</script>
@endpush
