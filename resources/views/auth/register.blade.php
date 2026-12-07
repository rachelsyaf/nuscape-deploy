@extends('layouts.app')

@section('title', 'Daftar Akun — NUSCAPE Jember')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center align-items-center" style="min-height: 76vh;">
        <div class="col-md-6 col-lg-5">
            <div class="card bg-white p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle"
                         style="width: 64px; height: 64px; background-color: #fce7f3; color: #e05279; border: 1.5px solid #f9a8d4;">
                        <i class="bi bi-person-plus fs-2"></i>
                    </div>

                    <span class="badge badge-pink-soft rounded-pill px-3 py-1 mb-2">BERGABUNG DENGAN NUSCAPE</span>
                    <h1 class="h2 fw-bold text-nuscape mb-1">Buat Akun Baru</h1>
                    <p class="text-muted small mb-0">
                        Daftar untuk berkontribusi melaporkan informasi terbaru wisata Jember.
                    </p>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger small rounded-4 border-0 py-2 px-3 mb-3">
                        <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ url('/register') }}" method="POST" autocomplete="off" class="mb-3">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label small fw-semibold text-nuscape">Nama Lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0" style="border-radius: 0.7rem 0 0 0.7rem; border-color: rgba(19, 60, 41, 0.16);">
                                <i class="bi bi-person text-pink-rose"></i>
                            </span>
                            <input type="text" id="name" name="name" value="{{ old('name') }}"
                                   autocomplete="off"
                                   class="form-control border-start-0 ps-1 bg-white"
                                   style="border-radius: 0 0.7rem 0.7rem 0;"
                                   placeholder="Nama lengkap kamu" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold text-nuscape">Email</label>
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

                    <div class="mb-3">
                        <label for="regPassword" class="form-label small fw-semibold text-nuscape">Kata Sandi</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0" style="border-radius: 0.7rem 0 0 0.7rem; border-color: rgba(19, 60, 41, 0.16);">
                                <i class="bi bi-lock text-pink-rose"></i>
                            </span>
                            <input type="password" id="regPassword" name="password"
                                   autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly');"
                                   class="form-control border-start-0 border-end-0 ps-1 bg-white"
                                   placeholder="Minimal 8 karakter" required>
                            <button type="button"
                                    class="input-group-text bg-white border-start-0 text-muted"
                                    style="border-radius: 0 0.7rem 0.7rem 0; border-color: rgba(19, 60, 41, 0.16); cursor: pointer;"
                                    onclick="togglePassword('regPassword', this)"
                                    title="Tampilkan / Sembunyikan Kata Sandi">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="regPasswordConfirm" class="form-label small fw-semibold text-nuscape">Konfirmasi Kata Sandi</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0" style="border-radius: 0.7rem 0 0 0.7rem; border-color: rgba(19, 60, 41, 0.16);">
                                <i class="bi bi-shield-check text-pink-rose"></i>
                            </span>
                            <input type="password" id="regPasswordConfirm" name="password_confirmation"
                                   autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly');"
                                   class="form-control border-start-0 border-end-0 ps-1 bg-white"
                                   placeholder="Ulangi kata sandi" required>
                            <button type="button"
                                    class="input-group-text bg-white border-start-0 text-muted"
                                    style="border-radius: 0 0.7rem 0.7rem 0; border-color: rgba(19, 60, 41, 0.16); cursor: pointer;"
                                    onclick="togglePassword('regPasswordConfirm', this)"
                                    title="Tampilkan / Sembunyikan Kata Sandi">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-nuscape w-100 rounded-pill py-2">
                        <i class="bi bi-person-check me-1"></i> Daftar Akun
                    </button>
                </form>

                <div class="my-3 d-flex align-items-center gap-2">
                    <hr class="flex-grow-1 m-0" style="border-color: rgba(224, 82, 121, 0.2);">
                    <span class="small text-muted text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.08em;">atau</span>
                    <hr class="flex-grow-1 m-0" style="border-color: rgba(224, 82, 121, 0.2);">
                </div>

                <a href="{{ Route::has('google.login') ? route('google.login') : url('/auth/google') }}"
                   class="btn btn-pink-pill w-100 py-2 d-flex align-items-center justify-content-center gap-2 mb-3">
                    <i class="bi bi-google"></i>
                    <span>Daftar dengan Google</span>
                </a>

                <p class="text-center small text-muted mb-3">
                    Sudah punya akun?
                    <a href="{{ url('/login') }}" class="text-pink-rose fw-bold text-decoration-none">
                        Masuk di sini
                    </a>
                </p>

                <div class="text-center pt-3" style="border-top: 1px solid rgba(224, 82, 121, 0.15);">
                    <a href="{{ route('home') }}" class="small text-nuscape text-decoration-none fw-semibold">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }
</script>
@endpush
