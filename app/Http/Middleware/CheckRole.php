<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $timeoutSeconds = config('session.lifetime', 120) * 60;
        $lastActivity = $request->session()->get('last_activity_time');

        if ($lastActivity && (time() - $lastActivity > $timeoutSeconds)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            Cookie::queue(Cookie::forget('nuscape_user_name'));
            Cookie::queue(Cookie::forget('nuscape_last_active'));

            return redirect()->route('login')
                ->with('error', 'Sesi Anda telah berakhir karena tidak ada aktivitas.');
        }

        $request->session()->put('last_activity_time', time());
        Cookie::queue('nuscape_last_active', now()->toDateTimeString(), config('session.lifetime', 120));

        if (!in_array(Auth::user()->role, $roles)) {
            abort(403, 'Akses ditolak.');
        }

        return $next($request);
    }
}
