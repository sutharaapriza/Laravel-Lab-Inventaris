@extends('layouts.app')

@section('title', 'Detail Mutasi — ' . $mutation->mutation_code)

@section('content')
@php
    use App\Support\FormatHelper;
@endphp

<div class="mb-3">
    <a href="{{ route('mutations.index') }}" class="btn btn-light border btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat Mutasi
    </a>
</div>

<div class="mb-4">
    <h1 class="h3 fw-bold mb-1">Detail Mutasi {{ $mutation->mutation_code }}</h1>
    <p class="text-muted mb-0">Informasi lengkap perpindahan lokasi barang inventaris</p>
</div>

<div class="card-clean p-4" style="max-width: 780px;">
    <dl class="row small mb-0">
        <dt class="col-sm-4 text-muted mb-3">Kode Mutasi</dt>
        <dd class="col-sm-8 fw-semibold mb-3">{{ $mutation->mutation_code }}</dd>

        <dt class="col-sm-4 text-muted mb-3">Tanggal Mutasi</dt>
        <dd class="col-sm-8 mb-3">{{ FormatHelper::tanggalPanjang($mutation->mutation_date) }}</dd>

        <dt class="col-sm-4 text-muted mb-3">Barang</dt>
        <dd class="col-sm-8 mb-3">
            @if ($mutation->item)
                <a href="{{ route('items.show', $mutation->item) }}" class="fw-semibold text-decoration-none">
                    {{ $mutation->item->item_code }} — {{ $mutation->item->name }}
                </a>
                <div class="text-muted">Kategori: {{ $mutation->item->category?->name ?? '-' }}</div>
            @else
                -
            @endif
        </dd>

        <dt class="col-sm-4 text-muted mb-3">Lokasi Asal</dt>
        <dd class="col-sm-8 mb-3">
            <span class="badge rounded-pill badge-soft-secondary px-3 py-2">
                {{ $mutation->fromLocation?->name ?? '-' }} ({{ $mutation->fromLocation?->code }})
            </span>
        </dd>

        <dt class="col-sm-4 text-muted mb-3">Lokasi Tujuan</dt>
        <dd class="col-sm-8 mb-3">
            <span class="badge rounded-pill badge-soft-primary px-3 py-2">
                {{ $mutation->toLocation?->name ?? '-' }} ({{ $mutation->toLocation?->code }})
            </span>
        </dd>

        <dt class="col-sm-4 text-muted mb-3">Alasan Mutasi</dt>
        <dd class="col-sm-8 mb-3">{{ $mutation->reason }}</dd>

        <dt class="col-sm-4 text-muted mb-3">Catatan Tambahan</dt>
        <dd class="col-sm-8 mb-3">{{ $mutation->notes ?: '-' }}</dd>

        <dt class="col-sm-4 text-muted mb-0">Petugas Pencatat</dt>
        <dd class="col-sm-8 mb-0">
            {{ $mutation->creator?->name ?? '-' }} ({{ FormatHelper::tanggalWaktu($mutation->created_at) }})
        </dd>
    </dl>
</div>
@endsection
