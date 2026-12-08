@extends('layouts.guest')

@section('title', 'Masuk Sistem')

@section('content')
<main class="auth-split">
    {{-- Panel Kiri (50%): Sambutan --}}
    <section class="auth-split-left">
        <div class="auth-decor-circle auth-decor-circle-1" aria-hidden="true"></div>
        <div class="auth-decor-circle auth-decor-circle-2" aria-hidden="true"></div>

        <div class="auth-welcome-content">
            <h1 class="auth-welcome-title mb-3">
                Selamat Datang di<br class="d-none d-xl-inline">
                <span class="auth-welcome-highlight">Inventaris Barang Universitas Pamulang</span>
            </h1>

            <p class="auth-welcome-subtitle mb-0">
                Sistem Informasi Inventaris Barang Kampus &amp; Laboratorium
            </p>
        </div>
    </section>

    {{-- Panel Kanan (50%): Form Login --}}
    <section class="auth-split-right">
        <div class="auth-form-card">
            <div class="mb-4">
                <h2 class="h4 fw-bold text-dark mb-1">Masuk ke Sistem</h2>
                <p class="text-muted small mb-0">
                    Masukkan email dan password akun Anda untuk melanjutkan.
                </p>
            </div>

            @if (session('success'))
                <div class="alert alert-success small py-2 px-3 rounded-3 mb-3">
                    <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger small py-2 px-3 rounded-3 mb-3">
                    <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.attempt') }}" method="POST" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small text-dark">
                        Email <span class="text-danger">*</span>
                    </label>
                    <div class="input-group auth-input-group">
                        <span class="input-group-text">
                            <i class="bi bi-envelope"></i>
                        </span>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="nama@inventaris.test"
                               autocomplete="email"
                               required
                               autofocus>
                    </div>
                    @error('email')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small text-dark">
                        Password <span class="text-danger">*</span>
                    </label>
                    <div class="input-group auth-input-group">
                        <span class="input-group-text">
                            <i class="bi bi-key"></i>
                        </span>
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Masukkan password"
                               autocomplete="current-password"
                               required>
                        <button type="button"
                                class="btn btn-outline-secondary auth-toggle-password"
                                data-toggle-password="password"
                                aria-label="Tampilkan atau sembunyikan password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label small text-muted" for="remember">
                            Ingat saya
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary auth-submit-btn w-100 py-2 fw-semibold">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                </button>
            </form>

            <div class="mt-4 pt-3 border-top text-center">
                <p class="text-muted mb-0" style="font-size: 0.78rem;">
                    Hanya akun Admin dan Laboran aktif yang dapat masuk ke sistem.
                </p>
            </div>
        </div>
    </section>
</main>
@endsection
