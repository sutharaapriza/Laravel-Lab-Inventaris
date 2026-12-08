@extends('layouts.guest')

@section('title', '404 — Halaman Tidak Ditemukan')

@section('content')
<div class="auth-centered-wrap">
    <div class="auth-card text-center">
        <div class="text-primary fs-1 mb-2"><i class="bi bi-search"></i></div>
        <h1 class="h3 fw-bold mb-2">404 — Halaman Tidak Ditemukan</h1>
        <p class="text-muted small mb-4">
            Halaman atau data yang Anda cari tidak tersedia atau telah dipindahkan.
        </p>
        <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="btn btn-primary">
            <i class="bi bi-house-door me-1"></i> Kembali ke Beranda
        </a>
    </div>
</div>
@endsection
