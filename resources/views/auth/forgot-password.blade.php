@extends('layouts.app')

@section('title', 'Lupa Kata Sandi — NUSCAPE Jember')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center align-items-center" style="min-height: 70vh;">
        <div class="col-md-6 col-lg-5">
            <div class="card bg-white p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle"
                         style="width: 64px; height: 64px; background-color: #fce7f3; color: #e05279; border: 1.5px solid #f9a8d4;">
                        <i class="bi bi-key fs-2"></i>
                    </div>

                    <span class="badge badge-pink-soft rounded-pill px-3 py-1 mb-2">PEMULIHAN AKUN</span>
                    <h1 class="h2 fw-bold text-nuscape mb-1">Lupa Kata Sandi?</h1>
                    <p class="text-muted small mb-0">
                        Masukkan alamat email akunmu, kami akan mengirimkan tautan untuk mengatur ulang kata sandi.
                    </p>
                </div>

                @if(session('status'))
                    <div class="alert alert-success small rounded-4 border-0 py-2 px-3 mb-3">
                        <i class="bi bi-check-circle me-1"></i> {{ session('status') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger small rounded-4 border-0 py-2 px-3 mb-3">
                        <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ url('/forgot-password') }}" method="POST" autocomplete="off" class="mb-3">
                    @csrf
                    <div class="mb-4">
                        <label for="email" class="form-label small fw-semibold text-nuscape">Email Terdaftar</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0" style="border-radius: 0.7rem 0 0 0.7rem; border-color: rgba(19, 60, 41, 0.16);">
                                <i class="bi bi-envelope text-pink-rose"></i>
                            </span>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                   autocomplete="off" readonly onfocus="this.removeAttribute('readonly');"
                                   class="form-control border-start-0 ps-1 bg-white"
                                   style="border-radius: 0 0.7rem 0.7rem 0;"
                                   placeholder="nama@gmail.com" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-pink-pill w-100 py-2">
                        <i class="bi bi-send me-1"></i> Kirim Tautan Reset Sandi
                    </button>
                </form>

                <div class="text-center pt-3 mt-2" style="border-top: 1px solid rgba(224, 82, 121, 0.15);">
                    <a href="{{ url('/login') }}" class="small text-nuscape text-decoration-none fw-semibold">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Halaman Masuk
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
