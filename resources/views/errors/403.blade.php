@extends('layouts.guest')

@section('title', '403 — Akses Ditolak')

@section('content')
<div class="auth-centered-wrap">
    <div class="auth-card text-center">
        <div class="text-danger fs-1 mb-2"><i class="bi bi-shield-exclamation"></i></div>
        <h1 class="h3 fw-bold mb-2">403 — Akses Ditolak</h1>
        <p class="text-muted small mb-4">
            {{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses untuk membuka halaman ini.' }}
        </p>
        <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="btn btn-primary">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection
