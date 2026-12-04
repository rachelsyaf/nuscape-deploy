@extends('layouts.user')

@section('title', 'Buat Laporan Koreksi — NUSCAPE')

@section('user_content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="bg-white p-4 rounded-4 border shadow-sm">
            <h5 class="fw-bold mb-1">Kirim Laporan Koreksi Informasi Wisata</h5>
            <p class="text-muted small mb-4">Bantu kami menjaga keakuratan informasi wisata Kabupaten Jember. Admin akan memverifikasi laporan Anda sebelum memperbarui data.</p>

            <form action="{{ route('user.reports.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Destinasi Wisata <span class="text-danger">*</span></label>
                    <select name="destination_id" class="form-select @error('destination_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Destinasi Wisata --</option>
                        @foreach($destinations as $dest)
                            <option value="{{ $dest->id }}" {{ old('destination_id', $selectedDestinationId) == $dest->id ? 'selected' : '' }}>
                                {{ $dest->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('destination_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Jenis Informasi yang Dikoreksi <span class="text-danger">*</span></label>
                    <select name="report_type" class="form-select @error('report_type') is-invalid @enderror" required>
                        <option value="">-- Pilih Jenis Laporan --</option>
                        @foreach($reportTypes as $type)
                            <option value="{{ $type }}" {{ old('report_type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                        @endforeach
                    </select>
                    @error('report_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Keterangan Detail Koreksi <span class="text-danger">*</span></label>
                    <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror" placeholder="Tuliskan informasi terbaru yang Anda temukan di lapangan..." required>{{ old('description') }}</textarea>
                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-nuscape">
                        <i class="bi bi-send me-1"></i> Kirim Laporan
                    </button>
                    <a href="{{ route('user.reports.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
