@extends('layouts.app')

@section('title', 'Laporan Barang per Lokasi')

@section('content')
@php
    use App\Support\FormatHelper;
@endphp

@include('reports.partials.nav', [
    'reportType' => 'by-location',
    'subtitle' => 'Rekapitulasi jumlah dan status barang berdasarkan lokasi / laboratorium',
])

@include('reports.partials.print-header', ['reportTitle' => 'LAPORAN INVENTARIS BARANG PER LOKASI'])

<div class="card-clean p-4 mb-4">
    <form method="GET" action="{{ route('reports.by-location') }}" class="row g-2 mb-4 no-print">
        <div class="col-12 col-md-5">
            <select name="location_id" class="form-select">
                <option value="">Semua Lokasi (Rekapitulasi)</option>
                @foreach ($locations as $loc)
                    <option value="{{ $loc->id }}" {{ (string) ($filters['location_id'] ?? '') === (string) $loc->id ? 'selected' : '' }}>
                        {{ $loc->name }} ({{ $loc->code }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-3">
            <select name="is_active" class="form-select">
                <option value="">Semua Status Lokasi</option>
                <option value="1" {{ ($filters['is_active'] ?? '') === '1' ? 'selected' : '' }}>Lokasi Aktif</option>
                <option value="0" {{ ($filters['is_active'] ?? '') === '0' ? 'selected' : '' }}>Lokasi Nonaktif</option>
            </select>
        </div>
        <div class="col-12 col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-grow-1">Terapkan Filter</button>
            <a href="{{ route('reports.by-location') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-clean align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Lokasi</th>
                    <th>Gedung / Ruang</th>
                    <th class="text-center">Total</th>
                    <th class="text-center">Tersedia</th>
                    <th class="text-center">Dipinjam</th>
                    <th class="text-center">Perawatan</th>
                    <th class="text-center">Hilang / Hapus</th>
                    <th class="text-end">Total Nilai</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($locationStats as $loc)
                    <tr>
                        <td class="fw-semibold">{{ $loc->code }}</td>
                        <td>
                            <a href="{{ route('reports.by-location', ['location_id' => $loc->id]) }}" class="fw-semibold text-decoration-none">
                                {{ $loc->name }}
                            </a>
                            @if (! $loc->is_active)
                                <span class="badge rounded-pill badge-soft-secondary ms-1">Nonaktif</span>
                            @endif
                        </td>
                        <td class="small text-muted">{{ collect([$loc->building, $loc->room])->filter()->implode(' — ') ?: '-' }}</td>
                        <td class="text-center fw-bold">{{ $loc->items_count }}</td>
                        <td class="text-center text-primary fw-semibold">{{ $loc->available_items_count }}</td>
                        <td class="text-center text-success fw-semibold">{{ $loc->borrowed_items_count }}</td>
                        <td class="text-center text-warning fw-semibold">{{ $loc->maintenance_items_count }}</td>
                        <td class="text-center text-danger fw-semibold">{{ $loc->inactive_items_count }}</td>
                        <td class="text-end text-nowrap">{{ FormatHelper::rupiah($loc->items_sum_acquisition_cost ?? 0) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">Tidak ada data lokasi.</td>
                    </tr>
                @endforelse
            </tbody>
            @if ($locationStats->isNotEmpty())
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="3">Total Keseluruhan</td>
                        <td class="text-center">{{ $locationStats->sum('items_count') }}</td>
                        <td class="text-center">{{ $locationStats->sum('available_items_count') }}</td>
                        <td class="text-center">{{ $locationStats->sum('borrowed_items_count') }}</td>
                        <td class="text-center">{{ $locationStats->sum('maintenance_items_count') }}</td>
                        <td class="text-center">{{ $locationStats->sum('inactive_items_count') }}</td>
                        <td class="text-end text-nowrap">{{ FormatHelper::rupiah($locationStats->sum('items_sum_acquisition_cost')) }}</td>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>
</div>

@if (! empty($filters['location_id']) && $selectedLocationItems->isNotEmpty())
    <div class="card-clean p-4">
        <h2 class="h6 fw-bold mb-3">Rincian Barang di Lokasi Terpilih ({{ $selectedLocationItems->count() }} unit)</h2>
        <div class="table-responsive">
            <table class="table table-clean align-middle mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Kondisi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($selectedLocationItems as $idx => $item)
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td class="fw-semibold">{{ $item->item_code }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->category?->name ?? '-' }}</td>
                            <td>{{ $item->conditionLabel() }}</td>
                            <td>{{ $item->effectiveStatusLabel() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

@include('reports.partials.print-footer')
@endsection
