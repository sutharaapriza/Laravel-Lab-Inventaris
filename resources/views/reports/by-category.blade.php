@extends('layouts.app')

@section('title', 'Laporan Barang per Kategori')

@section('content')
@php
    use App\Support\FormatHelper;
@endphp

@include('reports.partials.nav', [
    'reportType' => 'by-category',
    'subtitle' => 'Rekapitulasi jumlah, kondisi, dan nilai inventaris berdasarkan kategori barang',
])

@include('reports.partials.print-header', ['reportTitle' => 'LAPORAN INVENTARIS BARANG PER KATEGORI'])

<div class="card-clean p-4 mb-4">
    <form method="GET" action="{{ route('reports.by-category') }}" class="row g-2 mb-4 no-print">
        <div class="col-12 col-md-5">
            <select name="category_id" class="form-select">
                <option value="">Semua Kategori (Rekapitulasi)</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (string) ($filters['category_id'] ?? '') === (string) $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }} ({{ $cat->code }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-3">
            <select name="is_active" class="form-select">
                <option value="">Semua Status Kategori</option>
                <option value="1" {{ ($filters['is_active'] ?? '') === '1' ? 'selected' : '' }}>Kategori Aktif</option>
                <option value="0" {{ ($filters['is_active'] ?? '') === '0' ? 'selected' : '' }}>Kategori Nonaktif</option>
            </select>
        </div>
        <div class="col-12 col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-grow-1">Terapkan Filter</button>
            <a href="{{ route('reports.by-category') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-clean align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Kategori</th>
                    <th class="text-center">Total Barang</th>
                    <th class="text-center">Baik</th>
                    <th class="text-center">Rusak Ringan</th>
                    <th class="text-center">Rusak Berat</th>
                    <th class="text-center">Sedang Dipinjam</th>
                    <th class="text-end">Total Nilai</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categoryStats as $cat)
                    <tr>
                        <td class="fw-semibold">{{ $cat->code }}</td>
                        <td>
                            <a href="{{ route('reports.by-category', ['category_id' => $cat->id]) }}" class="fw-semibold text-decoration-none">
                                {{ $cat->name }}
                            </a>
                            @if (! $cat->is_active)
                                <span class="badge rounded-pill badge-soft-secondary ms-1">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-center fw-bold">{{ $cat->items_count }}</td>
                        <td class="text-center text-success fw-semibold">{{ $cat->good_items_count }}</td>
                        <td class="text-center text-warning fw-semibold">{{ $cat->minor_damage_items_count }}</td>
                        <td class="text-center text-danger fw-semibold">{{ $cat->major_damage_items_count }}</td>
                        <td class="text-center text-primary fw-semibold">{{ $cat->borrowed_items_count }}</td>
                        <td class="text-end text-nowrap">{{ FormatHelper::rupiah($cat->items_sum_acquisition_cost ?? 0) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Tidak ada data kategori.</td>
                    </tr>
                @endforelse
            </tbody>
            @if ($categoryStats->isNotEmpty())
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="2">Total Keseluruhan</td>
                        <td class="text-center">{{ $categoryStats->sum('items_count') }}</td>
                        <td class="text-center">{{ $categoryStats->sum('good_items_count') }}</td>
                        <td class="text-center">{{ $categoryStats->sum('minor_damage_items_count') }}</td>
                        <td class="text-center">{{ $categoryStats->sum('major_damage_items_count') }}</td>
                        <td class="text-center">{{ $categoryStats->sum('borrowed_items_count') }}</td>
                        <td class="text-end text-nowrap">{{ FormatHelper::rupiah($categoryStats->sum('items_sum_acquisition_cost')) }}</td>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>
</div>

@if (! empty($filters['category_id']) && $selectedCategoryItems->isNotEmpty())
    <div class="card-clean p-4">
        <h2 class="h6 fw-bold mb-3">Rincian Barang Kategori Terpilih ({{ $selectedCategoryItems->count() }} unit)</h2>
        <div class="table-responsive">
            <table class="table table-clean align-middle mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Lokasi</th>
                        <th>Kondisi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($selectedCategoryItems as $idx => $item)
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td class="fw-semibold">{{ $item->item_code }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->currentLocation?->name ?? '-' }}</td>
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
