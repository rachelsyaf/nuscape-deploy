<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Report;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function home()
    {
        $featuredDestinations = Destination::with('category')
            ->latest()
            ->take(6)
            ->get();

        $categories = Category::withCount('destinations')->get();
        $totalDestinations = Destination::count();

        return view('home', compact('featuredDestinations', 'categories', 'totalDestinations'));
    }

    public function about()
    {
        $totalDestinations = Destination::count();
        $totalCategories = Category::count();

        return view('about', compact('totalDestinations', 'totalCategories'));
    }

    public function adminIndex()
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

    public function userIndex()
    {
        $user = Auth::user();

        $totalReports = Report::where('user_id', $user->id)->count();
        $pendingReports = Report::where('user_id', $user->id)->where('status', 'Menunggu')->count();
        $processedReports = Report::where('user_id', $user->id)->where('status', 'Diproses')->count();
        $acceptedReports = Report::where('user_id', $user->id)->where('status', 'Diterima')->count();
        $rejectedReports = Report::where('user_id', $user->id)->where('status', 'Ditolak')->count();

        $recentReports = Report::with('destination')
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('user.dashboard', compact(
            'user',
            'totalReports',
            'pendingReports',
            'processedReports',
            'acceptedReports',
            'rejectedReports',
            'recentReports'
        ));
    }
}
