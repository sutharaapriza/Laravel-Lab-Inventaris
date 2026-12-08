@extends('layouts.app')

@section('title', 'Mutasi Barang')

@section('content')
@php
    use App\Support\FormatHelper;
@endphp

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Mutasi Barang</h1>
        <p class="text-muted mb-0">Riwayat perpindahan lokasi barang inventaris antarlaboratorium / ruangan</p>
    </div>
    <a href="{{ route('mutations.create') }}" class="btn btn-primary fw-semibold">
        <i class="bi bi-arrow-left-right me-1"></i> Catat Mutasi Baru
    </a>
</div>

<div class="card-clean p-4">
    <form method="GET" action="{{ route('mutations.index') }}" class="row g-2 mb-4">
        <div class="col-12 col-lg-3">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       class="form-control"
                       placeholder="Cari kode mutasi, barang, alasan...">
            </div>
        </div>
        <div class="col-6 col-lg-2">
            <select name="from_location_id" class="form-select">
                <option value="">Lokasi Asal</option>
                @foreach ($locations as $location)
                    <option value="{{ $location->id }}" {{ (string) $fromLocationId === (string) $location->id ? 'selected' : '' }}>
                        {{ $location->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-lg-2">
            <select name="to_location_id" class="form-select">
                <option value="">Lokasi Tujuan</option>
                @foreach ($locations as $location)
                    <option value="{{ $location->id }}" {{ (string) $toLocationId === (string) $location->id ? 'selected' : '' }}>
                        {{ $location->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-lg-2">
            <input type="date" name="date_from" value="{{ $dateFrom }}" class="form-control" title="Dari tanggal">
        </div>
        <div class="col-6 col-lg-2">
            <input type="date" name="date_to" value="{{ $dateTo }}" class="form-control" title="Sampai tanggal">
        </div>
        <div class="col-12 col-lg-1 d-flex gap-1">
            <button type="submit" class="btn btn-primary flex-grow-1" title="Filter">
                <i class="bi bi-funnel"></i>
            </button>
            <a href="{{ route('mutations.index') }}" class="btn btn-outline-secondary" title="Reset">
                <i class="bi bi-arrow-clockwise"></i>
            </a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-clean align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 55px;">No</th>
                    <th>Kode Mutasi</th>
                    <th>Tanggal</th>
                    <th>Barang</th>
                    <th>Lokasi Asal</th>
                    <th>Lokasi Tujuan</th>
                    <th>Alasan</th>
                    <th>Petugas</th>
                    <th class="text-end" style="width: 80px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($mutations as $index => $mutation)
                    <tr>
                        <td>{{ $mutations->firstItem() + $index }}</td>
                        <td class="fw-semibold text-nowrap">{{ $mutation->mutation_code }}</td>
                        <td class="text-nowrap">{{ FormatHelper::tanggal($mutation->mutation_date) }}</td>
                        <td>
                            <div class="fw-semibold">{{ $mutation->item?->name ?? '-' }}</div>
                            <div class="text-muted small">{{ $mutation->item?->item_code }}</div>
                        </td>
                        <td>
                            <span class="badge rounded-pill badge-soft-secondary">{{ $mutation->fromLocation?->name ?? '-' }}</span>
                        </td>
                        <td>
                            <span class="badge rounded-pill badge-soft-primary">{{ $mutation->toLocation?->name ?? '-' }}</span>
                        </td>
                        <td class="small">{{ \Illuminate\Support\Str::limit($mutation->reason, 50) }}</td>
                        <td class="small">{{ $mutation->creator?->name ?? '-' }}</td>
                        <td class="text-end">
                            <a href="{{ route('mutations.show', $mutation) }}"
                               class="btn btn-outline-primary btn-action-icon"
                               title="Detail Mutasi">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            Belum ada riwayat mutasi barang yang sesuai filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($mutations->hasPages())
        <div class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="small text-muted">
                Menampilkan {{ $mutations->firstItem() }}–{{ $mutations->lastItem() }} dari {{ $mutations->total() }} mutasi
            </div>
            <div>{{ $mutations->links() }}</div>
        </div>
    @endif
</div>
@endsection
