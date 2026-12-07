@extends('layouts.user')

@section('title', 'Dashboard User — NUSCAPE')

@section('content')
@php
    $userId = auth()->id();
    $total = \App\Models\Report::where('user_id', $userId)->count();
    $pending = \App\Models\Report::where('user_id', $userId)
        ->whereIn('status', ['Menunggu', 'pending'])
        ->count();
    $resolved = \App\Models\Report::where('user_id', $userId)
        ->whereIn('status', ['Diproses', 'Diterima', 'Ditolak', 'resolved', 'approved', 'selesai'])
        ->count();
    $latestReports = \App\Models\Report::with('destination')
        ->where('user_id', $userId)
        ->latest()
        ->take(5)
        ->get();
@endphp

<div class="bg-white p-4 rounded-4 border shadow-sm mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h4 class="fw-bold mb-1">Selamat datang, {{ auth()->user()->name }}!</h4>
            <p class="text-muted mb-0">Kelola profil dan pantau status laporan kondisi destinasi wisata Jember yang kamu kirim.</p>
        </div>
        <a href="{{ route('user.reports.create') }}" class="btn btn-success rounded-3">
            <i class="bi bi-plus-circle me-1"></i> Buat Laporan Baru
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="bg-white p-4 rounded-4 border shadow-sm h-100">
            <div class="small text-muted mb-1">Total Laporan</div>
            <div class="fs-2 fw-bold text-dark">{{ $total }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="bg-white p-4 rounded-4 border shadow-sm h-100">
            <div class="small text-muted mb-1">Menunggu Tinjauan</div>
            <div class="fs-2 fw-bold text-warning">{{ $pending }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="bg-white p-4 rounded-4 border shadow-sm h-100">
            <div class="small text-muted mb-1">Ditindaklanjuti</div>
            <div class="fs-2 fw-bold text-success">{{ $resolved }}</div>
        </div>
    </div>
</div>

<div class="bg-white p-4 rounded-4 border shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Laporan Terbaru Saya</h5>
        <a href="{{ route('user.reports.index') }}" class="text-success text-decoration-none small fw-semibold">Lihat Semua</a>
    </div>

    @if($latestReports->isEmpty())
        <div class="text-center py-4 text-muted">
            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
            Belum ada laporan wisata yang kamu kirim.
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Destinasi</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($latestReports as $report)
                        @php
                            $badgeClass = $report->status_badge_class ?? match($report->status) {
                                'Menunggu' => 'bg-warning text-dark',
                                'Diproses' => 'bg-info text-dark',
                                'Diterima' => 'bg-success',
                                'Ditolak'  => 'bg-danger',
                                default    => 'bg-secondary',
                            };
                        @endphp
                        <tr>
                            <td class="fw-semibold">{{ $report->destination->name ?? '-' }}</td>
                            <td>{{ $report->title ?? $report->subject ?? \Illuminate\Support\Str::limit($report->description ?? $report->message ?? '-', 50) }}</td>
                            <td>
                                <span class="badge {{ $badgeClass }}">
                                    {{ $report->status ?? 'Menunggu' }}
                                </span>
                            </td>
                            <td class="small text-muted">{{ $report->created_at?->format('d M Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
