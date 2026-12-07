@extends('layouts.app')

@section('title', 'Masuk — NUSCAPE Jember')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center align-items-center" style="min-height: 74vh;">
        <div class="col-md-6 col-lg-5">
            <div class="card bg-white p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle overflow-hidden"
                         style="width: 68px; height: 68px; background-color: #fce7f3; border: 2px solid #f9a8d4;">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo NUSCAPE" class="w-100 h-100 object-fit-cover">
                    </div>

                    <span class="badge badge-pink-soft rounded-pill px-3 py-1 mb-2">SELAMAT DATANG KEMBALI</span>
                    <h1 class="h2 fw-bold text-nuscape mb-1">Masuk ke NUSCAPE</h1>
                    <p class="text-muted small mb-0">
                        Masukkan email dan kata sandi akunmu, atau lanjutkan dengan Google.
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

                <form action="{{ url('/login') }}" method="POST" autocomplete="off" class="mb-3">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold text-nuscape">Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0" style="border-radius: 0.7rem 0 0 0.7rem; border-color: rgba(19, 60, 41, 0.16);">
                                <i class="bi bi-envelope text-pink-rose"></i>
                            </span>
                            <input type="email" id="email" name="email"
                                   value="{{ old('email', request()->cookie('nuscape_remember_email')) }}"
                                   autocomplete="off" readonly onfocus="this.removeAttribute('readonly');"
                                   class="form-control border-start-0 ps-1 bg-white"
                                   style="border-radius: 0 0.7rem 0.7rem 0;"
                                   placeholder="nama@gmail.com" required>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label for="loginPassword" class="form-label small fw-semibold text-nuscape">Kata Sandi</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0" style="border-radius: 0.7rem 0 0 0.7rem; border-color: rgba(19, 60, 41, 0.16);">
                                <i class="bi bi-lock text-pink-rose"></i>
                            </span>
                            <input type="password" id="loginPassword" name="password"
                                   autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly');"
                                   class="form-control border-start-0 border-end-0 ps-1 bg-white"
                                   placeholder="Masukkan kata sandi" required>
                            <button type="button"
                                    class="input-group-text bg-white border-start-0 text-muted"
                                    style="border-radius: 0 0.7rem 0.7rem 0; border-color: rgba(19, 60, 41, 0.16); cursor: pointer;"
                                    onclick="togglePassword('loginPassword', this)"
                                    title="Tampilkan / Sembunyikan Kata Sandi">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember"
                                   {{ old('remember', request()->cookie('nuscape_remember_email')) ? 'checked' : '' }}>
                            <label class="form-check-label small text-muted" for="remember">
                                Ingat saya
                            </label>
                        </div>
                        <a href="{{ url('/forgot-password') }}" class="small text-pink-rose text-decoration-none fw-semibold">
                            Lupa kata sandi?
                        </a>
                    </div>

                    <button type="submit" class="btn btn-nuscape w-100 rounded-pill py-2">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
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
                    <span>Lanjutkan dengan Google</span>
                </a>

                <p class="text-center small text-muted mb-3">
                    Belum punya akun?
                    <a href="{{ url('/register') }}" class="text-pink-rose fw-bold text-decoration-none">
                        Daftar sekarang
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
