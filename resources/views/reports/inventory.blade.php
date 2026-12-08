@extends('layouts.app')

@section('title', 'Laporan Daftar Inventaris')

@section('content')
@php
    use App\Models\Item;
    use App\Support\FormatHelper;
@endphp

@include('reports.partials.nav', [
    'reportType' => 'inventory',
    'subtitle' => 'Laporan daftar seluruh barang inventaris beserta kondisi, lokasi, dan status terkini',
])

@include('reports.partials.print-header', ['reportTitle' => 'LAPORAN DAFTAR INVENTARIS BARANG'])

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-card-blue">
            <div class="small text-muted">Total Barang (Sesuai Filter)</div>
            <div class="fs-4 fw-bold">{{ number_format($summary['total'], 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-card-green">
            <div class="small text-muted">Tersedia</div>
            <div class="fs-4 fw-bold">{{ number_format($summary['available'], 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-card-purple">
            <div class="small text-muted">Sedang Dipinjam</div>
            <div class="fs-4 fw-bold">{{ number_format($summary['borrowed'], 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-card-amber">
            <div class="small text-muted">Total Nilai Perolehan</div>
            <div class="fs-5 fw-bold">{{ FormatHelper::rupiah($summary['total_value']) }}</div>
        </div>
    </div>
</div>

<div class="card-clean p-4">
    <form method="GET" action="{{ route('reports.index') }}" class="row g-2 mb-4 no-print">
        <div class="col-12 col-lg-3">
            <input type="text"
                   name="search"
                   value="{{ $filters['search'] ?? '' }}"
                   class="form-control"
                   placeholder="Cari kode, nama, merek...">
        </div>
        <div class="col-6 col-lg-2">
            <select name="category_id" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ (string) ($filters['category_id'] ?? '') === (string) $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-lg-2">
            <select name="location_id" class="form-select">
                <option value="">Semua Lokasi</option>
                @foreach ($locations as $location)
                    <option value="{{ $location->id }}" {{ (string) ($filters['location_id'] ?? '') === (string) $location->id ? 'selected' : '' }}>
                        {{ $location->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-lg-2">
            <select name="condition" class="form-select">
                <option value="">Semua Kondisi</option>
                @foreach (Item::conditionOptions() as $key => $label)
                    <option value="{{ $key }}" {{ ($filters['condition'] ?? '') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-lg-2">
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                <option value="available" {{ ($filters['status'] ?? '') === 'available' ? 'selected' : '' }}>Tersedia</option>
                <option value="borrowed" {{ ($filters['status'] ?? '') === 'borrowed' ? 'selected' : '' }}>Dipinjam</option>
                <option value="maintenance" {{ ($filters['status'] ?? '') === 'maintenance' ? 'selected' : '' }}>Dalam Perbaikan</option>
                <option value="lost" {{ ($filters['status'] ?? '') === 'lost' ? 'selected' : '' }}>Hilang</option>
                <option value="disposed" {{ ($filters['status'] ?? '') === 'disposed' ? 'selected' : '' }}>Dihapuskan</option>
            </select>
        </div>
        <div class="col-12 col-lg-1 d-flex gap-1">
            <button type="submit" class="btn btn-primary flex-grow-1" title="Terapkan Filter"><i class="bi bi-funnel"></i></button>
            <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-arrow-clockwise"></i></a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-clean align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Kondisi</th>
                    <th>Status</th>
                    <th class="text-end">Nilai Perolehan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $index => $item)
                    <tr>
                        <td>{{ $items->firstItem() + $index }}</td>
                        <td class="fw-semibold text-nowrap">{{ $item->item_code }}</td>
                        <td>
                            <div class="fw-semibold">{{ $item->name }}</div>
                            @if ($item->brand || $item->model)
                                <div class="small text-muted">{{ trim(($item->brand ?? '') . ' ' . ($item->model ?? '')) }}</div>
                            @endif
                        </td>
                        <td>{{ $item->category?->name ?? '-' }}</td>
                        <td>{{ $item->currentLocation?->name ?? '-' }}</td>
                        <td>{{ $item->conditionLabel() }}</td>
                        <td>{{ $item->effectiveStatusLabel() }}</td>
                        <td class="text-end text-nowrap">{{ FormatHelper::rupiah($item->acquisition_cost) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Tidak ada data inventaris yang sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($items->hasPages())
        <div class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2 no-print">
            <div class="small text-muted">
                Menampilkan {{ $items->firstItem() }}–{{ $items->lastItem() }} dari {{ $items->total() }} barang
            </div>
            <div>{{ $items->links() }}</div>
        </div>
    @endif
</div>

@include('reports.partials.print-footer')
@endsection
