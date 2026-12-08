@extends('layouts.app')

@section('title', 'Tambah Pengguna')

@section('content')
<div class="mb-3">
    <a href="{{ route('users.index') }}" class="btn btn-light border btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="mb-4">
    <h1 class="h3 fw-bold mb-1">Tambah Pengguna</h1>
    <p class="text-muted mb-0">Buat akun baru untuk Admin atau Laboran</p>
</div>

<div class="card-clean p-4" style="max-width: 720px;">
    <form action="{{ route('users.store') }}" method="POST">
        @csrf

        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label for="name" class="form-label fw-semibold small">
                    Nama Lengkap <span class="text-danger">*</span>
                </label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name') }}"
                       class="form-control @error('name') is-invalid @enderror"
                       required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="email" class="form-label fw-semibold small">
                    Email <span class="text-danger">*</span>
                </label>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="role" class="form-label fw-semibold small">
                    Role <span class="text-danger">*</span>
                </label>
                <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
                    <option value="laboran" {{ old('role', 'laboran') === 'laboran' ? 'selected' : '' }}>Laboran</option>
                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
                @error('role')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-6 d-flex align-items-end">
                <div class="form-check form-switch mb-2">
                    <input type="hidden" name="is_active" value="0">
                    <input class="form-check-input"
                           type="checkbox"
                           id="is_active"
                           name="is_active"
                           value="1"
                           {{ old('is_active', '1') == '1' ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold small" for="is_active">
                        Akun Aktif
                    </label>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <label for="password" class="form-label fw-semibold small">
                    Password <span class="text-danger">*</span>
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

            <div class="col-12 col-md-6">
                <label for="password_confirmation" class="form-label fw-semibold small">
                    Konfirmasi Password <span class="text-danger">*</span>
                </label>
                <input type="password"
                       id="password_confirmation"
                       name="password_confirmation"
                       class="form-control"
                       required>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <a href="{{ route('users.index') }}" class="btn btn-light border">Batal</a>
            <button type="submit" class="btn btn-primary fw-semibold">
                <i class="bi bi-save me-1"></i> Simpan Pengguna
            </button>
        </div>
    </form>
</div>
@endsection
