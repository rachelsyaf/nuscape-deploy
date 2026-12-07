@extends('layouts.admin')

@section('page_title', 'Detail & Verifikasi Laporan #' . $report->id)

@section('content')
@php
    $isFinalized = in_array($report->status, ['Diterima', 'Ditolak']);
@endphp

<div class="row g-4">
    <div class="col-lg-7">
        <div class="bg-white p-4 rounded-4 border shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="badge {{ $report->status_badge_class }} fs-6">{{ $report->status }}</span>
                <small class="text-muted">Dikirim pada {{ $report->created_at->format('d M Y, H:i') }} WIB</small>
            </div>

            <h5 class="fw-bold mb-3">Informasi Laporan</h5>
            <table class="table table-bordered mb-0">
                <tr>
                    <th width="180" class="bg-light">Nama Pelapor</th>
                    <td>{{ $report->user->name }} ({{ $report->user->email }})</td>
                </tr>
                <tr>
                    <th class="bg-light">Destinasi Wisata</th>
                    <td>
                        <strong>{{ $report->destination->name }}</strong>
                        <a href="{{ route('admin.destinations.edit', $report->destination) }}" class="btn btn-sm btn-outline-nuscape ms-2">
                            <i class="bi bi-pencil-square me-1"></i> Edit Data Destinasi Ini
                        </a>
                    </td>
                </tr>
                <tr>
                    <th class="bg-light">Jenis Koreksi</th>
                    <td>{{ $report->report_type }}</td>
                </tr>
                <tr>
                    <th class="bg-light">Keterangan Pelapor</th>
                    <td>{{ $report->description }}</td>
                </tr>
            </table>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="bg-white p-4 rounded-4 border shadow-sm">
            <h5 class="fw-bold mb-3">Tindak Lanjut Verifikasi</h5>

            @if($isFinalized)
                <div class="mb-3">
                    <label class="form-label fw-semibold text-muted small">Status Akhir Laporan</label>
                    <div>
                        <span class="badge {{ $report->status_badge_class }} fs-6">{{ $report->status }}</span>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold text-muted small">Catatan Admin untuk Pelapor</label>
                    <div class="p-3 rounded-3 border bg-light text-dark" style="white-space: pre-line;">{{ $report->admin_note ?: 'Tidak ada catatan dari Admin.' }}</div>
                </div>

                <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary">Kembali</a>
            @else
                <form action="{{ route('admin.reports.update', $report) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Ubah Status Laporan</label>
                        <select name="status" class="form-select" required>
                            @foreach(['Menunggu', 'Diproses', 'Diterima', 'Ditolak'] as $st)
                                <option value="{{ $st }}" {{ $report->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Catatan Admin untuk Pelapor</label>
                        <textarea name="admin_note" rows="4" class="form-control" placeholder="Tuliskan hasil verifikasi atau alasan penolakan...">{{ old('admin_note', $report->admin_note) }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-nuscape">Simpan Perubahan</button>
                        <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary">Kembali</a>
                    </div>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
