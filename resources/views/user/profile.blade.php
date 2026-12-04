@extends('layouts.user')

@section('title', 'Profil Saya — NUSCAPE')

@section('user_content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="bg-white p-4 rounded-4 border shadow-sm">
            <h5 class="fw-bold mb-3">Informasi Profil Akun</h5>

            <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="d-flex align-items-center gap-3 mb-4">
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="rounded-circle border" width="76" height="76" style="object-fit: cover;">
                    <div>
                        <label class="form-label small fw-semibold mb-1">Perbarui Foto Profil (Opsional)</label>
                        <input type="file" name="avatar" class="form-control form-control-sm @error('avatar') is-invalid @enderror" accept=".jpg,.jpeg,.png,.webp">
                        @error('avatar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Alamat Email Google</label>
                    <input type="email" class="form-control bg-light" value="{{ $user->email }}" readonly>
                    <small class="text-muted">Email terhubung dengan akun Google OAuth dan tidak dapat diubah.</small>
                </div>

                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-nuscape">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>

            <hr class="my-4">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i> Keluar dari Akun
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
