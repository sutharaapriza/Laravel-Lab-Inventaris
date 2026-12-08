@extends('layouts.app')

@section('title', 'Peminjaman Barang')

@section('content')
@php
    use App\Models\Loan;
    use App\Support\FormatHelper;
@endphp

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Peminjaman Barang</h1>
        <p class="text-muted mb-0">Daftar transaksi peminjaman barang inventaris kampus dan laboratorium</p>
    </div>
    <a href="{{ route('loans.create') }}" class="btn btn-primary fw-semibold">
        <i class="bi bi-plus-lg me-1"></i> Buat Peminjaman
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="stat-card stat-card-blue d-flex align-items-center gap-3">
            <div class="stat-icon stat-icon-blue"><i class="bi bi-clipboard-check-fill"></i></div>
            <div>
                <div class="fs-4 fw-bold lh-sm">{{ $activeCount }}</div>
                <div class="small text-muted">Transaksi Belum Selesai</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="stat-card stat-card-red d-flex align-items-center gap-3">
            <div class="stat-icon stat-icon-red"><i class="bi bi-exclamation-triangle-fill"></i></div>
            <div>
                <div class="fs-4 fw-bold lh-sm">{{ $overdueCount }}</div>
                <div class="small text-muted">Transaksi Terlambat</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="stat-card stat-card-green d-flex align-items-center gap-3">
            <div class="stat-icon stat-icon-green"><i class="bi bi-check2-all"></i></div>
            <div>
                <div class="fs-4 fw-bold lh-sm">{{ $completedCount }}</div>
                <div class="small text-muted">Transaksi Selesai</div>
            </div>
        </div>
    </div>
</div>

<div class="card-clean p-4">
    <form method="GET" action="{{ route('loans.index') }}" class="row g-2 mb-4">
        <div class="col-12 col-lg-4">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       class="form-control"
                       placeholder="Cari kode pinjam, nama peminjam, NIM/NIP...">
            </div>
        </div>
        <div class="col-6 col-lg-2">
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                @foreach (Loan::statusOptions() as $key => $label)
                    <option value="{{ $key }}" {{ $status === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-lg-2">
            <input type="date" name="date_from" value="{{ $dateFrom }}" class="form-control" title="Tanggal pinjam dari">
        </div>
        <div class="col-6 col-lg-2">
            <input type="date" name="date_to" value="{{ $dateTo }}" class="form-control" title="Tanggal pinjam sampai">
        </div>
        <div class="col-6 col-lg-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-grow-1">Filter</button>
            <a href="{{ route('loans.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-clean align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 55px;">No</th>
                    <th>Kode Pinjam</th>
                    <th>Nama Peminjam</th>
                    <th>Tanggal Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th class="text-center">Jumlah Barang</th>
                    <th>Status</th>
                    <th class="text-end" style="width: 110px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($loans as $index => $loan)
                    @php
                        $computedStatus = $loan->computedStatus();
                        $badgeClass = match ($computedStatus) {
                            Loan::STATUS_COMPLETED => 'badge-soft-success',
                            Loan::STATUS_OVERDUE => 'badge-soft-danger',
                            Loan::STATUS_PARTIAL => 'badge-soft-warning',
                            default => 'badge-soft-primary',
                        };
                        $returnedCount = $loan->loanItems->whereNotNull('returned_at')->count();
                        $totalCount = $loan->loanItems->count();
                    @endphp
                    <tr>
                        <td>{{ $loans->firstItem() + $index }}</td>
                        <td class="fw-semibold text-nowrap">{{ $loan->loan_code }}</td>
                        <td>
                            <div class="fw-semibold">{{ $loan->borrower_name }}</div>
                            <div class="text-muted small">
                                {{ $loan->borrowerTypeLabel() }}
                                @if ($loan->borrower_identifier)
                                    &middot; {{ $loan->borrower_identifier }}
                                @endif
                            </div>
                        </td>
                        <td class="text-nowrap">{{ FormatHelper::tanggal($loan->loan_date) }}</td>
                        <td class="text-nowrap">{{ FormatHelper::tanggal($loan->due_date) }}</td>
                        <td class="text-center">
                            <span class="badge rounded-pill badge-soft-secondary">
                                {{ $returnedCount }}/{{ $totalCount }} kembali
                            </span>
                        </td>
                        <td>
                            <span class="badge rounded-pill {{ $badgeClass }}">{{ $loan->statusLabel() }}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('loans.show', $loan) }}"
                               class="btn btn-outline-primary btn-sm fw-semibold">
                                <i class="bi bi-eye me-1"></i> Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            Belum ada transaksi peminjaman yang sesuai pencarian atau filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($loans->hasPages())
        <div class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="small text-muted">
                Menampilkan {{ $loans->firstItem() }}–{{ $loans->lastItem() }} dari {{ $loans->total() }} transaksi
            </div>
            <div>{{ $loans->links() }}</div>
        </div>
    @endif
</div>
@endsection
