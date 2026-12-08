<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        return view('user.profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'name.required' => 'Nama lengkap tidak boleh kosong.',
            'name.max' => 'Nama maksimal 100 karakter.',
            'avatar.image' => 'File harus berupa gambar.',
            'avatar.mimes' => 'Format foto profil harus JPG, JPEG, PNG, atau WEBP.',
            'avatar.max' => 'Ukuran foto profil maksimal 5 MB.',
        ]);

        $data = ['name' => $validated['name']];

        if ($request->hasFile('avatar')) {
            if ($user->avatar && !str_starts_with($user->avatar, 'http')) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);

        return redirect()->route('user.profile.edit')
            ->with('success', 'Informasi profil berhasil diperbarui.');
    }

    public function checkPassword(Request $request)
    {
        $user = Auth::user();

        if (is_null($user->password)) {
            return response()->json(['valid' => true]);
        }

        $valid = Hash::check((string) $request->input('password'), $user->password);

        return response()->json([
            'valid' => $valid,
            'message' => $valid ? '' : 'Kata sandi yang Anda masukkan tidak sesuai.',
        ]);
    }

    public function destroy(Request $request)
    {
        $user = Auth::user();

        if (!is_null($user->password)) {
            $request->validate([
                'password' => ['required', 'current_password'],
            ], [
                'password.required' => 'Masukkan kata sandi untuk mengonfirmasi penghapusan akun.',
                'password.current_password' => 'Kata sandi yang Anda masukkan tidak sesuai.',
            ]);
        }

        if ($user->avatar && !str_starts_with($user->avatar, 'http')) {
            Storage::disk('public')->delete($user->avatar);
        }

        DB::table('reports')->where('user_id', $user->id)->delete();

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Cookie::queue(Cookie::forget('nuscape_user_name'));
        Cookie::queue(Cookie::forget('nuscape_last_active'));
        Cookie::queue(Cookie::forget('nuscape_remember_email'));

        return redirect()->route('home')
            ->with('success', 'Akun dan seluruh data pribadi Anda telah berhasil dihapus dari sistem.');
    }
}
