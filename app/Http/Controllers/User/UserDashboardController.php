<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index()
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
