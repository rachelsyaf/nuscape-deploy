@extends('layouts.admin')

@section('page_title', 'Manajemen Laporan Pengguna')

@section('content')
<div class="bg-white p-4 rounded-4 border shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <form action="{{ route('admin.reports.index') }}" method="GET" class="d-flex gap-2">
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                @foreach(['Menunggu', 'Diproses', 'Diterima', 'Ditolak'] as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-outline-nuscape">Filter Status</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>Pelapor</th>
                    <th>Destinasi</th>
                    <th>Jenis Laporan</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reports as $report)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $report->user->name }}</div>
                            <small class="text-muted">{{ $report->user->email }}</small>
                        </td>
                        <td class="fw-semibold">{{ $report->destination->name }}</td>
                        <td>{{ $report->report_type }}</td>
                        <td class="small text-muted">{{ $report->created_at->format('d/m/Y H:i') }}</td>
                        <td><span class="badge {{ $report->status_badge_class }}">{{ $report->status }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.reports.show', $report) }}" class="btn btn-sm btn-nuscape">Detail & Verifikasi</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">Tidak ada laporan pada filter ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $reports->links() }}</div>
</div>
@endsection