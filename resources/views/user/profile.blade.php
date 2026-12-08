@extends('layouts.user')

@section('title', 'Profil Saya — NUSCAPE')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="bg-white p-4 rounded-4 border shadow-sm">
            <h5 class="fw-bold mb-3">Informasi Profil Akun</h5>

            <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="d-flex align-items-center gap-3 mb-4">
                    <img id="avatarPreview"
                         src="{{ $user->avatar_url }}"
                         alt="{{ $user->name }}"
                         class="rounded-circle border flex-shrink-0"
                         width="76" height="76"
                         style="object-fit: cover;">
                    <div class="w-100">
                        <label for="avatarInput" class="form-label small fw-semibold mb-1">Perbarui Foto Profil (Opsional)</label>
                        <input type="file"
                               id="avatarInput"
                               name="avatar"
                               class="form-control form-control-sm @error('avatar') is-invalid @enderror"
                               accept=".jpg,.jpeg,.png,.webp"
                               onchange="previewAvatar(event)">
                        <small class="text-muted d-block mt-1">Format JPG, JPEG, PNG, atau WEBP (Maks. 5 MB).</small>
                        <div id="avatarClientError" class="text-danger small mt-1 d-none"></div>
                        @error('avatar') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Alamat Email Akun</label>
                    <input type="email" class="form-control bg-light" value="{{ $user->email }}" readonly>
                    <small class="text-muted">Alamat email terdaftar pada sistem dan tidak dapat diubah.</small>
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
                <button type="submit" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i> Keluar dari Akun
                </button>
            </form>
        </div>

        <div id="hapus-akun" class="bg-white p-4 rounded-4 border border-danger-subtle shadow-sm mt-4">
            <h6 class="fw-bold text-danger mb-1">
                <i class="bi bi-exclamation-octagon me-1"></i> Hapus Akun Permanen
            </h6>
            <p class="small text-muted mb-3">
                Menghapus akun akan menghapus seluruh data profil, foto, dan riwayat laporan Anda secara permanen dari sistem NUSCAPE.
            </p>

            <div id="deletePasswordError" class="alert alert-danger py-2 px-3 small mb-3 {{ $errors->has('password') ? '' : 'd-none' }}">
                {{ $errors->first('password') }}
            </div>

            <form id="deleteAccountForm" action="{{ route('user.profile.destroy') }}#hapus-akun" method="POST">
                @csrf
                @method('DELETE')

                @if(!is_null($user->password))
                    <div class="mb-3" style="max-width: 340px;">
                        <label for="deleteAccountPassword" class="form-label small fw-semibold">Konfirmasi Kata Sandi</label>
                        <div class="input-group input-group-sm">
                            <input type="password"
                                   id="deleteAccountPassword"
                                   name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Masukkan kata sandi Anda"
                                   required>
                            <button type="button"
                                    class="btn btn-outline-secondary"
                                    id="toggleDeletePassword"
                                    tabindex="-1">
                                <i class="bi bi-eye" id="toggleDeletePasswordIcon"></i>
                            </button>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                @endif

                <button type="submit" id="deleteAccountBtn" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-trash3 me-1"></i> Hapus Akun Saya
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function previewAvatar(event) {
        const input = event.target;
        const file = input.files[0];
        const errorBox = document.getElementById('avatarClientError');
        const preview = document.getElementById('avatarPreview');
        const maxSize = 5 * 1024 * 1024;

        errorBox.classList.add('d-none');
        errorBox.textContent = '';

        if (!file) return;

        if (file.size > maxSize) {
            errorBox.textContent = 'Ukuran foto terlalu besar. Maksimal 5 MB.';
            errorBox.classList.remove('d-none');
            input.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    const togglePasswordBtn = document.getElementById('toggleDeletePassword');
    if (togglePasswordBtn) {
        togglePasswordBtn.addEventListener('click', function() {
            const passwordInput = document.getElementById('deleteAccountPassword');
            const icon = document.getElementById('toggleDeletePasswordIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        });
    }

    const deleteForm = document.getElementById('deleteAccountForm');
    if (deleteForm) {
        deleteForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const passwordInput = document.getElementById('deleteAccountPassword');
            const errorAlert = document.getElementById('deletePasswordError');
            const submitBtn = document.getElementById('deleteAccountBtn');

            if (errorAlert) {
                errorAlert.classList.add('d-none');
                errorAlert.textContent = '';
            }
            if (passwordInput) {
                passwordInput.classList.remove('is-invalid');
            }

            submitBtn.disabled = true;

            try {
                const response = await fetch("{{ route('user.profile.check-password') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        password: passwordInput ? passwordInput.value : ''
                    })
                });

                const result = await response.json();

                if (!result.valid) {
                    if (passwordInput) {
                        passwordInput.classList.add('is-invalid');
                        passwordInput.focus();
                    }
                    if (errorAlert) {
                        errorAlert.textContent = result.message || 'Kata sandi yang Anda masukkan tidak sesuai.';
                        errorAlert.classList.remove('d-none');
                    }
                    submitBtn.disabled = false;
                    return;
                }

                if (confirm('Apakah Anda yakin ingin menghapus akun ini secara permanen? Tindakan ini tidak dapat dibatalkan.')) {
                    deleteForm.submit();
                } else {
                    submitBtn.disabled = false;
                }
            } catch (err) {
                submitBtn.disabled = false;
            }
        });
    }
</script>
@endsection
