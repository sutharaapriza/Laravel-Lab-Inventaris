@extends('layouts.app')

@section('title', 'Laporan Kondisi Barang')

@section('content')
@php
    use App\Models\Item;
@endphp

@include('reports.partials.nav', [
    'reportType' => 'condition',
    'subtitle' => 'Pemantauan kondisi fisik barang (Baik, Rusak Ringan, dan Rusak Berat)',
])

@include('reports.partials.print-header', ['reportTitle' => 'LAPORAN KONDISI FISIK BARANG INVENTARIS'])

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-card-blue">
            <div class="small text-muted">Total Barang (Sesuai Filter)</div>
            <div class="fs-4 fw-bold">{{ $summary['total'] }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-card-green">
            <div class="small text-muted">Kondisi Baik</div>
            <div class="fs-4 fw-bold">{{ $summary['good'] }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-card-amber">
            <div class="small text-muted">Rusak Ringan</div>
            <div class="fs-4 fw-bold">{{ $summary['minor_damage'] }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-card-red">
            <div class="small text-muted">Rusak Berat</div>
            <div class="fs-4 fw-bold">{{ $summary['major_damage'] }}</div>
        </div>
    </div>
</div>

<div class="card-clean p-4">
    <form method="GET" action="{{ route('reports.condition') }}" class="row g-2 mb-4 no-print">
        <div class="col-12 col-md-3">
            <select name="condition" class="form-select">
                <option value="">Semua Kondisi</option>
                @foreach (Item::conditionOptions() as $key => $label)
                    <option value="{{ $key }}" {{ ($filters['condition'] ?? '') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-3">
            <select name="category_id" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (string) ($filters['category_id'] ?? '') === (string) $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-3">
            <select name="location_id" class="form-select">
                <option value="">Semua Lokasi</option>
                @foreach ($locations as $loc)
                    <option value="{{ $loc->id }}" {{ (string) ($filters['location_id'] ?? '') === (string) $loc->id ? 'selected' : '' }}>
                        {{ $loc->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-grow-1">Terapkan Filter</button>
            <a href="{{ route('reports.condition') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-clean align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 55px;">No</th>
                    <th>Kode Inventaris</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Lokasi Saat Ini</th>
                    <th>Kondisi</th>
                    <th>Status Operasional</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $index => $item)
                    @php
                        $condBadge = match ($item->condition) {
                            Item::CONDITION_GOOD => 'badge-soft-success',
                            Item::CONDITION_MINOR_DAMAGE => 'badge-soft-warning',
                            Item::CONDITION_MAJOR_DAMAGE => 'badge-soft-danger',
                            default => 'badge-soft-secondary',
                        };
                    @endphp
                    <tr>
                        <td>{{ $items->firstItem() + $index }}</td>
                        <td class="fw-semibold">{{ $item->item_code }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->category?->name ?? '-' }}</td>
                        <td>{{ $item->currentLocation?->name ?? '-' }}</td>
                        <td><span class="badge rounded-pill {{ $condBadge }}">{{ $item->conditionLabel() }}</span></td>
                        <td>{{ $item->effectiveStatusLabel() }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Tidak ada barang yang sesuai filter kondisi.</td>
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
