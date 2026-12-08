@extends('layouts.app')

@section('title', 'Laporan Peminjaman & Pengembalian')

@section('content')
@php
    use App\Models\Loan;
    use App\Support\FormatHelper;
@endphp

@include('reports.partials.nav', [
    'reportType' => 'loans',
    'subtitle' => 'Rekapitulasi transaksi peminjaman dan status pengembalian barang',
])

@include('reports.partials.print-header', ['reportTitle' => 'LAPORAN PEMINJAMAN DAN PENGEMBALIAN BARANG'])

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-card-blue">
            <div class="small text-muted">Total Transaksi (Sesuai Filter)</div>
            <div class="fs-4 fw-bold">{{ $summary['total'] }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-card-purple">
            <div class="small text-muted">Berjalan (Belum Jatuh Tempo)</div>
            <div class="fs-4 fw-bold">{{ $summary['ongoing'] }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-card-red">
            <div class="small text-muted">Terlambat</div>
            <div class="fs-4 fw-bold">{{ $summary['overdue'] }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-card-green">
            <div class="small text-muted">Selesai</div>
            <div class="fs-4 fw-bold">{{ $summary['completed'] }}</div>
        </div>
    </div>
</div>

<div class="card-clean p-4">
    <form method="GET" action="{{ route('reports.loans') }}" class="row g-2 mb-4 no-print">
        <div class="col-12 col-lg-3">
            <input type="text"
                   name="search"
                   value="{{ $filters['search'] ?? '' }}"
                   class="form-control"
                   placeholder="Cari kode pinjam, nama, NIM/NIP...">
        </div>
        <div class="col-6 col-lg-2">
            <select name="borrower_type" class="form-select">
                <option value="">Semua Peminjam</option>
                @foreach (Loan::borrowerTypeOptions() as $key => $label)
                    <option value="{{ $key }}" {{ ($filters['borrower_type'] ?? '') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-lg-2">
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                @foreach (Loan::statusOptions() as $key => $label)
                    <option value="{{ $key }}" {{ ($filters['status'] ?? '') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-lg-2">
            <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="form-control" title="Tanggal pinjam dari">
        </div>
        <div class="col-6 col-lg-2">
            <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="form-control" title="Tanggal pinjam sampai">
        </div>
        <div class="col-12 col-lg-1 d-flex gap-1">
            <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-funnel"></i></button>
            <a href="{{ route('reports.loans') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-clockwise"></i></a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-clean align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 55px;">No</th>
                    <th>Kode Pinjam</th>
                    <th>Peminjam</th>
                    <th>Tanggal Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Daftar Barang</th>
                    <th class="text-center">Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($loans as $index => $loan)
                    @php
                        $returnedCount = $loan->loanItems->whereNotNull('returned_at')->count();
                        $totalCount = $loan->loanItems->count();
                    @endphp
                    <tr>
                        <td>{{ $loans->firstItem() + $index }}</td>
                        <td class="fw-semibold text-nowrap">{{ $loan->loan_code }}</td>
                        <td>
                            <div class="fw-semibold">{{ $loan->borrower_name }}</div>
                            <div class="small text-muted">{{ $loan->borrowerTypeLabel() }}</div>
                        </td>
                        <td class="text-nowrap">{{ FormatHelper::tanggal($loan->loan_date) }}</td>
                        <td class="text-nowrap">{{ FormatHelper::tanggal($loan->due_date) }}</td>
                        <td class="small">{{ $loan->loanItems->map(fn ($li) => $li->item?->name)->filter()->implode(', ') }}</td>
                        <td class="text-center">{{ $returnedCount }}/{{ $totalCount }}</td>
                        <td>{{ $loan->statusLabel() }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Tidak ada transaksi peminjaman yang sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($loans->hasPages())
        <div class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2 no-print">
            <div class="small text-muted">
                Menampilkan {{ $loans->firstItem() }}–{{ $loans->lastItem() }} dari {{ $loans->total() }} transaksi
            </div>
            <div>{{ $loans->links() }}</div>
        </div>
    @endif
</div>

@include('reports.partials.print-footer')
@endsection
