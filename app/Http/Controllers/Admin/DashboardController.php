<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Report;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_destinations' => Destination::count(),
            'total_categories'   => Category::count(),
            'total_reports'      => Report::count(),
            'pending_reports'    => Report::where('status', 'Menunggu')->count(),
            'processed_reports'  => Report::where('status', 'Diproses')->count(),
            'accepted_reports'   => Report::where('status', 'Diterima')->count(),
            'rejected_reports'   => Report::where('status', 'Ditolak')->count(),
        ];

        $latestReports = Report::with(['user', 'destination'])
            ->latest()
            ->take(6)
            ->get();

        $latestDestinations = Destination::with('category')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'latestReports', 'latestDestinations'));
    }
}