@extends('layouts.user')

@section('title', 'Dashboard User — NUSCAPE')

@section('user_content')
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="bg-white p-3 rounded-4 border shadow-sm">
            <small class="text-muted">Total Laporan Saya</small>
            <h3 class="fw-bold mb-0 mt-1">{{ $totalReports }}</h3>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="bg-white p-3 rounded-4 border shadow-sm">
            <small class="text-muted">Menunggu Verifikasi</small>
            <h3 class="fw-bold text-warning mb-0 mt-1">{{ $pendingReports }}</h3>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="bg-white p-3 rounded-4 border shadow-sm">
            <small class="text-muted">Sedang Diproses</small>
            <h3 class="fw-bold text-info mb-0 mt-1">{{ $processedReports }}</h3>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="bg-white p-3 rounded-4 border shadow-sm">
            <small class="text-muted">Laporan Diterima</small>
            <h3 class="fw-bold text-success mb-0 mt-1">{{ $acceptedReports }}</h3>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="bg-white p-4 rounded-4 border shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Laporan Terbaru Anda</h5>
                <a href="{{ route('user.reports.index') }}" class="btn btn-sm btn-outline-nuscape">Lihat Semua</a>
            </div>
            @if($recentReports->isEmpty())
                <p class="text-muted small mb-0">Anda belum pernah mengirimkan laporan koreksi informasi wisata.</p>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Destinasi</th>
                                <th>Jenis Laporan</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentReports as $report)
                                <tr>
                                    <td class="fw-semibold">{{ $report->destination->name }}</td>
                                    <td>{{ $report->report_type }}</td>
                                    <td><span class="badge {{ $report->status_badge_class }}">{{ $report->status }}</span></td>
                                    <td class="small text-muted">{{ $report->created_at->format('d M Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
    <div class="col-lg-4">
        <div class="bg-white p-4 rounded-4 border shadow-sm">
            <h5 class="fw-bold mb-3">Aksi Cepat</h5>
            <div class="d-grid gap-2">
                <a href="{{ route('destinations.index') }}" class="btn btn-nuscape">
                    <i class="bi bi-compass me-1"></i> Jelajahi Katalog Wisata
                </a>
                <a href="{{ route('user.reports.create') }}" class="btn btn-outline-nuscape">
                    <i class="bi bi-flag me-1"></i> Kirim Laporan Koreksi
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
