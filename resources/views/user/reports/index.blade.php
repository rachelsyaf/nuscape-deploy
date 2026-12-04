@extends('layouts.user')

@section('title', 'Riwayat Laporan Saya — NUSCAPE')

@section('user_content')
<div class="bg-white p-4 rounded-4 border shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Riwayat Laporan Koreksi Saya</h5>
        <a href="{{ route('user.reports.create') }}" class="btn btn-nuscape btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Buat Laporan Baru
        </a>
    </div>

    @if($reports->isEmpty())
        <p class="text-muted mb-0">Belum ada riwayat laporan yang Anda kirimkan.</p>
    @else
        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Destinasi</th>
                        <th>Jenis Laporan</th>
                        <th>Keterangan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Catatan Admin</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reports as $report)
                        <tr>
                            <td class="fw-semibold">{{ $report->destination->name }}</td>
                            <td>{{ $report->report_type }}</td>
                            <td class="small">{{ $report->description }}</td>
                            <td class="small text-muted">{{ $report->created_at->format('d/m/Y H:i') }}</td>
                            <td><span class="badge {{ $report->status_badge_class }}">{{ $report->status }}</span></td>
                            <td class="small text-muted">{{ $report->admin_note ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $reports->links() }}</div>
    @endif
</div>
@endsection
