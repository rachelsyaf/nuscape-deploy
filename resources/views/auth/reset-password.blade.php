@extends('layouts.app')

@section('title', 'Atur Ulang Kata Sandi — NUSCAPE Jember')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center align-items-center" style="min-height: 72vh;">
        <div class="col-md-6 col-lg-5">
            <div class="card bg-white p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle"
                         style="width: 64px; height: 64px; background-color: #fce7f3; color: #e05279; border: 1.5px solid #f9a8d4;">
                        <i class="bi bi-shield-lock fs-2"></i>
                    </div>
                    <h1 class="h2 fw-bold text-nuscape mb-1">Kata Sandi Baru</h1>
                    <p class="text-muted small mb-0">Silakan buat kata sandi baru untuk akun NUSCAPE milikmu.</p>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger small rounded-4 border-0 py-2 px-3 mb-3">
                        <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ url('/reset-password') }}" method="POST" autocomplete="off">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold text-nuscape">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $email) }}"
                               class="form-control bg-white" placeholder="nama@gmail.com" required>
                    </div>

                    <div class="mb-3">
                        <label for="resetPassword" class="form-label small fw-semibold text-nuscape">Kata Sandi Baru</label>
                        <div class="input-group">
                            <input type="password" id="resetPassword" name="password"
                                   autocomplete="new-password"
                                   class="form-control border-end-0 bg-white"
                                   placeholder="Minimal 8 karakter" required>
                            <button type="button"
                                    class="input-group-text bg-white border-start-0 text-muted"
                                    style="border-radius: 0 0.7rem 0.7rem 0; border-color: rgba(19, 60, 41, 0.16); cursor: pointer;"
                                    onclick="togglePassword('resetPassword', this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="resetPasswordConfirm" class="form-label small fw-semibold text-nuscape">Konfirmasi Kata Sandi Baru</label>
                        <div class="input-group">
                            <input type="password" id="resetPasswordConfirm" name="password_confirmation"
                                   autocomplete="new-password"
                                   class="form-control border-end-0 bg-white"
                                   placeholder="Ulangi kata sandi baru" required>
                            <button type="button"
                                    class="input-group-text bg-white border-start-0 text-muted"
                                    style="border-radius: 0 0.7rem 0.7rem 0; border-color: rgba(19, 60, 41, 0.16); cursor: pointer;"
                                    onclick="togglePassword('resetPasswordConfirm', this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-nuscape w-100 rounded-pill py-2">
                        Simpan Kata Sandi Baru
                    </button>
                </form>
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
