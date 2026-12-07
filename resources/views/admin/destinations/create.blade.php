@extends('layouts.admin')

@section('page_title', 'Tambah Destinasi Wisata')

@section('content')
<div class="bg-white p-4 rounded-4 border shadow-sm">
    <form action="{{ route('admin.destinations.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nama Destinasi <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Kategori Wisata <span class="text-danger">*</span></label>
                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Harga Tiket Masuk (Rp) <span class="text-danger">*</span></label>
                <input type="number" name="ticket_price" min="0" class="form-control @error('ticket_price') is-invalid @enderror" value="{{ old('ticket_price', 0) }}" required>
                <small class="text-muted">Isi 0 jika destinasi gratis.</small>
                @error('ticket_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Jam Operasional <span class="text-danger">*</span></label>
                <input type="text" name="opening_hours" class="form-control @error('opening_hours') is-invalid @enderror" placeholder="Contoh: 07.00 - 17.00 WIB" value="{{ old('opening_hours') }}" required>
                @error('opening_hours') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Alamat Lengkap (Kabupaten Jember) <span class="text-danger">*</span></label>
                <textarea name="address" rows="2" class="form-control @error('address') is-invalid @enderror" required>{{ old('address') }}</textarea>
                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Deskripsi Destinasi <span class="text-danger">*</span></label>
                <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror" required>{{ old('description') }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Latitude <span class="text-danger">*</span></label>
                <input type="text" id="latInput" name="latitude" class="form-control @error('latitude') is-invalid @enderror" value="{{ old('latitude', '-8.1844859') }}" required>
                @error('latitude') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Longitude <span class="text-danger">*</span></label>
                <input type="text" id="lngInput" name="longitude" class="form-control @error('longitude') is-invalid @enderror" value="{{ old('longitude', '113.6680747') }}" required>
                @error('longitude') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <small class="text-muted d-block mb-2">Klik pada peta Kabupaten Jember di bawah untuk mengisi koordinat otomatis:</small>
                <div id="admin-picker-map" style="height: 280px;"></div>
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Fasilitas Tersedia</label>
                <div class="row g-2">
                    @foreach($facilities as $facility)
                        <div class="col-md-4 col-lg-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="facilities[]" value="{{ $facility->id }}" id="fac_{{ $facility->id }}" {{ in_array($facility->id, old('facilities', [])) ? 'checked' : '' }}>
                                <label class="form-check-label small" for="fac_{{ $facility->id }}">{{ $facility->name }}</label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Foto Utama (JPG, JPEG, PNG, WEBP — Maks. 5MB) <span class="text-danger">*</span></label>
                <input type="file" name="main_image" class="form-control @error('main_image') is-invalid @enderror" accept=".jpg,.jpeg,.png,.webp" required>
                @error('main_image') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-nuscape">Simpan Destinasi</button>
            <a href="{{ route('admin.destinations.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const latInput = document.getElementById('latInput');
        const lngInput = document.getElementById('lngInput');
        const initLat = parseFloat(latInput.value) || -8.1844859;
        const initLng = parseFloat(lngInput.value) || 113.6680747;

        const map = L.map('admin-picker-map').setView([initLat, initLng], 11);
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
    });
</script>
@endpush
