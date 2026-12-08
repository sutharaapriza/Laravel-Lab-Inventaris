@extends('layouts.app')

@section('title', 'Laporan Riwayat Mutasi')

@section('content')
@php
    use App\Support\FormatHelper;
@endphp

@include('reports.partials.nav', [
    'reportType' => 'mutations',
    'subtitle' => 'Catatan riwayat perpindahan barang antarlokasi beserta alasan dan petugas pencatat',
])

@include('reports.partials.print-header', ['reportTitle' => 'LAPORAN RIWAYAT MUTASI BARANG'])

<div class="card-clean p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="small text-muted">Total Mutasi (Sesuai Filter): <strong>{{ $totalMutations }}</strong> transaksi</div>
    </div>

    <form method="GET" action="{{ route('reports.mutations') }}" class="row g-2 mb-4 no-print">
        <div class="col-12 col-lg-3">
            <input type="text"
                   name="search"
                   value="{{ $filters['search'] ?? '' }}"
                   class="form-control"
                   placeholder="Cari kode mutasi, barang, alasan...">
        </div>
        <div class="col-6 col-lg-2">
            <select name="from_location_id" class="form-select">
                <option value="">Lokasi Asal</option>
                @foreach ($locations as $loc)
                    <option value="{{ $loc->id }}" {{ (string) ($filters['from_location_id'] ?? '') === (string) $loc->id ? 'selected' : '' }}>
                        {{ $loc->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-lg-2">
            <select name="to_location_id" class="form-select">
                <option value="">Lokasi Tujuan</option>
                @foreach ($locations as $loc)
                    <option value="{{ $loc->id }}" {{ (string) ($filters['to_location_id'] ?? '') === (string) $loc->id ? 'selected' : '' }}>
                        {{ $loc->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-lg-2">
            <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="form-control" title="Dari tanggal">
        </div>
        <div class="col-6 col-lg-2">
            <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="form-control" title="Sampai tanggal">
        </div>
        <div class="col-12 col-lg-1 d-flex gap-1">
            <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-funnel"></i></button>
            <a href="{{ route('reports.mutations') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-clockwise"></i></a>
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
                            <div class="small text-muted">{{ $mutation->item?->item_code }}</div>
                        </td>
                        <td>{{ $mutation->fromLocation?->name ?? '-' }}</td>
                        <td class="fw-semibold">{{ $mutation->toLocation?->name ?? '-' }}</td>
                        <td class="small">{{ $mutation->reason }}</td>
                        <td class="small">{{ $mutation->creator?->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Tidak ada data mutasi yang sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($mutations->hasPages())
        <div class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2 no-print">
            <div class="small text-muted">
                Menampilkan {{ $mutations->firstItem() }}–{{ $mutations->lastItem() }} dari {{ $mutations->total() }} mutasi
            </div>
            <div>{{ $mutations->links() }}</div>
        </div>
    @endif
</div>

@include('reports.partials.print-footer')
@endsection
