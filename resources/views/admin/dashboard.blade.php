@extends('layouts.admin')

@section('page_title', 'Dashboard Administrator')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="bg-white p-3 rounded-4 border shadow-sm">
            <small class="text-muted">Total Destinasi Wisata</small>
            <h3 class="fw-bold text-success mb-0 mt-1">{{ $stats['total_destinations'] }}</h3>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="bg-white p-3 rounded-4 border shadow-sm">
            <small class="text-muted">Total Kategori Wisata</small>
            <h3 class="fw-bold text-dark mb-0 mt-1">{{ $stats['total_categories'] }}</h3>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="bg-white p-3 rounded-4 border shadow-sm">
            <small class="text-muted">Total Laporan Masuk</small>
            <h3 class="fw-bold text-primary mb-0 mt-1">{{ $stats['total_reports'] }}</h3>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="bg-white p-3 rounded-4 border shadow-sm">
            <small class="text-muted">Laporan Menunggu</small>
            <h3 class="fw-bold text-warning mb-0 mt-1">{{ $stats['pending_reports'] }}</h3>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="bg-white p-3 rounded-4 border shadow-sm d-flex justify-content-between align-items-center">
            <span class="small fw-semibold">Laporan Diproses</span>
            <span class="badge bg-info text-dark fs-6">{{ $stats['processed_reports'] }}</span>
        </div>
    </div>
    <div class="col-md-4">
        <div class="bg-white p-3 rounded-4 border shadow-sm d-flex justify-content-between align-items-center">
            <span class="small fw-semibold">Laporan Diterima</span>
            <span class="badge bg-success fs-6">{{ $stats['accepted_reports'] }}</span>
        </div>
    </div>
    <div class="col-md-4">
        <div class="bg-white p-3 rounded-4 border shadow-sm d-flex justify-content-between align-items-center">
            <span class="small fw-semibold">Laporan Ditolak</span>
            <span class="badge bg-danger fs-6">{{ $stats['rejected_reports'] }}</span>
        </div>
    </div>
</div>

<div class="bg-white p-4 rounded-4 border shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Daftar Laporan Terbaru</h5>
        <a href="{{ route('admin.reports.index') }}" class="btn btn-sm btn-nuscape">Kelola Semua Laporan</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Pelapor</th>
                    <th>Destinasi</th>
                    <th>Jenis Laporan</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($latestReports as $report)
                    <tr>
                        <td>{{ $report->user->name }}</td>
                        <td class="fw-semibold">{{ $report->destination->name }}</td>
                        <td>{{ $report->report_type }}</td>
                        <td><span class="badge {{ $report->status_badge_class }}">{{ $report->status }}</span></td>
                        <td class="small text-muted">{{ $report->created_at->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('admin.reports.show', $report) }}" class="btn btn-sm btn-outline-nuscape">Periksa</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">Belum ada laporan masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection