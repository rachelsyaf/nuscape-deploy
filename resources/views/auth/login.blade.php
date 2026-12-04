@extends('layouts.app')

@section('title', 'Masuk — NUSCAPE')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm border text-center">
                <div class="brand-icon mx-auto mb-3" style="width: 54px; height: 54px; font-size: 1.5rem;">
                    <i class="bi bi-compass"></i>
                </div>
                <h2 class="fw-bold mb-2">Selamat Datang di NUSCAPE</h2>
                <p class="text-muted small mb-4">
                    Masuk menggunakan akun Google Anda untuk mengakses dashboard pengguna, mengelola profil, dan mengirimkan laporan pembaruan informasi wisata Jember.
                </p>

                <a href="{{ route('auth.google') }}" class="btn btn-nuscape w-100 py-2.5 d-flex align-items-center justify-content-center gap-2 mb-3">
                    <i class="bi bi-google"></i>
                    <span>Login dengan Google</span>
                </a>

                <div class="alert alert-light border small text-start text-muted mb-4">
                    <i class="bi bi-shield-lock text-success me-1"></i>
                    Autentikasi menggunakan Google OAuth 2.0 resmi. Kami tidak pernah meminta atau menyimpan kata sandi akun Google Anda.
                </div>

                <!-- Opsi Masuk Administrator Terdaftar (untuk pengujian/pengelolaan lokal) -->
                <div class="border-top pt-3 text-start">
                    <button class="btn btn-link btn-sm text-muted text-decoration-none p-0" type="button" data-bs-toggle="collapse" data-bs-target="#adminLoginCollapse">
                        <i class="bi bi-key me-1"></i> Masuk sebagai Administrator
                    </button>

                    <div class="collapse {{ $errors->any() ? 'show' : '' }} mt-3" id="adminLoginCollapse">
                        <form action="{{ route('login.admin') }}" method="POST" class="p-3 rounded-3 bg-light border">
                            @csrf
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">Email Admin</label>
                                <input type="email" name="email" class="form-control form-control-sm @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Kata Sandi</label>
                                <input type="password" name="password" class="form-control form-control-sm" required>
                            </div>
                            <button type="submit" class="btn btn-dark btn-sm w-100">Masuk Dashboard Admin</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
