<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Report::with(['user', 'destination']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $reports = $query->latest()->paginate(10)->withQueryString();

        return view('admin.reports.index', compact('reports'));
    }

    public function show(Report $report)
    {
        $report->load(['user', 'destination.category']);
        return view('admin.reports.show', compact('report'));
    }

    public function update(Request $request, Report $report)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Menunggu,Diproses,Diterima,Ditolak'],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $report->update($validated);

        return redirect()->route('admin.reports.show', $report)
            ->with('success', 'Status laporan dan catatan Admin berhasil disimpan.');
    }
}
