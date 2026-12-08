@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="mb-4">
    <h1 class="h3 fw-bold mb-1">Profil Pengguna</h1>
    <p class="text-muted mb-0">Informasi akun yang sedang aktif dan pengaturan kata sandi</p>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-5">
        <div class="card-clean p-4 h-100">
            <h2 class="h6 fw-bold mb-3 pb-2 border-bottom">Identitas Akun</h2>
            <dl class="row mb-0 small">
                <dt class="col-sm-4 text-muted mb-2">Nama Lengkap</dt>
                <dd class="col-sm-8 fw-semibold mb-2">{{ $user->name }}</dd>

                <dt class="col-sm-4 text-muted mb-2">Email</dt>
                <dd class="col-sm-8 mb-2">{{ $user->email }}</dd>

                <dt class="col-sm-4 text-muted mb-2">Role</dt>
                <dd class="col-sm-8 mb-2">
                    <span class="badge rounded-pill {{ $user->isAdmin() ? 'badge-soft-primary' : 'badge-soft-success' }}">
                        {{ $user->roleLabel() }}
                    </span>
                </dd>

                <dt class="col-sm-4 text-muted mb-0">Status Akun</dt>
                <dd class="col-sm-8 mb-0">
                    <span class="badge rounded-pill {{ $user->is_active ? 'badge-soft-success' : 'badge-soft-danger' }}">
                        {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </dd>
            </dl>
        </div>
    </div>

    <div class="col-12 col-lg-7">
        <div class="card-clean p-4">
            <h2 class="h6 fw-bold mb-3 pb-2 border-bottom">Ubah Password</h2>
            <form action="{{ route('profile.password') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="current_password" class="form-label fw-semibold small">
                        Password Saat Ini <span class="text-danger">*</span>
                    </label>
                    <input type="password"
                           id="current_password"
                           name="current_password"
                           class="form-control @error('current_password') is-invalid @enderror"
                           required>
                    @error('current_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small">
                        Password Baru <span class="text-danger">*</span>
                    </label>
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label fw-semibold small">
                        Konfirmasi Password Baru <span class="text-danger">*</span>
                    </label>
                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           class="form-control"
                           required>
                </div>

                <button type="submit" class="btn btn-primary fw-semibold">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Password Baru
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
