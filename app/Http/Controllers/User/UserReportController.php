<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserReportController extends Controller
{
    public function index()
    {
        $reports = Report::with('destination')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('user.reports.index', compact('reports'));
    }

    public function create(Request $request)
    {
        $destinations = Destination::orderBy('name')->get();
        $selectedDestinationId = $request->query('destination_id');

        $reportTypes = [
            'Harga tiket',
            'Jam operasional',
            'Fasilitas',
            'Alamat atau lokasi',
            'Informasi lainnya',
        ];

        return view('user.reports.create', compact('destinations', 'selectedDestinationId', 'reportTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'destination_id' => ['required', 'exists:destinations,id'],
            'report_type' => [
                'required',
                'in:Harga tiket,Jam operasional,Fasilitas,Alamat atau lokasi,Informasi lainnya',
            ],
            'description' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'destination_id.required' => 'Silakan pilih destinasi wisata yang ingin dilaporkan.',
            'destination_id.exists' => 'Destinasi wisata tidak valid.',
            'report_type.required' => 'Silakan pilih jenis informasi yang dikoreksi.',
            'description.required' => 'Keterangan laporan wajib diisi.',
            'description.min' => 'Keterangan laporan minimal 10 karakter agar jelas diverifikasi Admin.',
        ]);

        Report::create([
            'user_id' => Auth::id(),
            'destination_id' => $validated['destination_id'],
            'report_type' => $validated['report_type'],
            'description' => $validated['description'],
            'status' => 'Menunggu',
        ]);

        return redirect()->route('user.reports.index')
            ->with('success', 'Laporan koreksi informasi berhasil dikirim dan sedang menunggu verifikasi Admin.');
    }
}
