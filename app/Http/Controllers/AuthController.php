<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.login');
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            // Mengatasi masalah sertifikat SSL lokal pada Laragon Windows jika terjadi
            $driver = Socialite::driver('google');
            if (app()->environment('local')) {
                $driver->setHttpClient(new Client(['verify' => false]));
            }

            $googleUser = $driver->user();

            // Cek apakah email atau google_id sudah terdaftar
            $user = User::where('google_id', $googleUser->getId())
                ->orWhere('email', $googleUser->getEmail())
                ->first();

            if ($user) {
                // Kaitkan akun secara aman tanpa mengubah role yang sudah ditetapkan (misal admin)
                $user->update([
                    'google_id' => $googleUser->getId(),
                    'avatar' => $user->avatar ?: $googleUser->getAvatar(),
                ]);
            } else {
                // Pengguna baru otomatis mendapatkan role 'user' (bukan admin)
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                    'role' => 'user',
                    'password' => null,
                ]);
            }

            Auth::login($user, true);
            request()->session()->regenerate();

            return $this->redirectBasedOnRole($user)
                ->with('success', 'Selamat datang di NUSCAPE, ' . $user->name . '!');
        } catch (Exception $e) {
            return redirect()->route('login')
                ->with('error', 'Autentikasi Google gagal. Pastikan konfigurasi Google OAuth di .env sudah sesuai.');
        }
    }

    public function loginAdmin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->role !== 'admin') {
                Auth::logout();
                return redirect()->route('login')
                    ->with('error', 'Akun tersebut bukan akun Administrator. Silakan masuk menggunakan Google.');
            }

            return redirect()->route('admin.dashboard')
                ->with('success', 'Berhasil masuk sebagai Administrator NUSCAPE.');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi Administrator tidak sesuai.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Anda telah berhasil keluar dari sistem.');
    }

    protected function redirectBasedOnRole(User $user)
    {
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('user.dashboard');
    }
}
