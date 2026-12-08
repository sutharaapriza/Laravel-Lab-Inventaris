@extends('layouts.app')

@section('title', 'Pengembalian Barang')

@section('content')
@php
    use App\Models\Loan;
    use App\Support\FormatHelper;
@endphp

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Pengembalian Barang</h1>
        <p class="text-muted mb-0">Daftar transaksi peminjaman yang masih memiliki barang belum dikembalikan</p>
    </div>
    <a href="{{ route('loans.index') }}" class="btn btn-light border fw-semibold">
        <i class="bi bi-clipboard-check me-1"></i> Semua Peminjaman
    </a>
</div>

<div class="card-clean p-4">
    <form method="GET" action="{{ route('returns.index') }}" class="row g-2 mb-4">
        <div class="col-12 col-md-6">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       class="form-control"
                       placeholder="Cari kode peminjaman, nama peminjam, NIM/NIP...">
            </div>
        </div>
        <div class="col-12 col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-grow-1">Cari</button>
            <a href="{{ route('returns.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-clean align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 55px;">No</th>
                    <th>Kode Pinjam</th>
                    <th>Peminjam</th>
                    <th>Barang Belum Kembali</th>
                    <th>Jatuh Tempo</th>
                    <th>Status</th>
                    <th class="text-end" style="width: 170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($loans as $index => $loan)
                    @php
                        $unreturnedItems = $loan->loanItems->whereNull('returned_at');
                        $computedStatus = $loan->computedStatus();
                        $badgeClass = match ($computedStatus) {
                            Loan::STATUS_OVERDUE => 'badge-soft-danger',
                            Loan::STATUS_PARTIAL => 'badge-soft-warning',
                            default => 'badge-soft-primary',
                        };
                    @endphp
                    <tr>
                        <td>{{ $loans->firstItem() + $index }}</td>
                        <td class="fw-semibold text-nowrap">{{ $loan->loan_code }}</td>
                        <td>
                            <div class="fw-semibold">{{ $loan->borrower_name }}</div>
                            <div class="small text-muted">{{ $loan->borrowerTypeLabel() }}</div>
                        </td>
                        <td class="small">
                            {{ $unreturnedItems->map(fn ($li) => $li->item?->name)->filter()->implode(', ') }}
                            <div class="text-muted">({{ $unreturnedItems->count() }} unit belum kembali)</div>
                        </td>
                        <td class="text-nowrap {{ $loan->isOverdue() ? 'text-danger fw-semibold' : '' }}">
                            {{ FormatHelper::tanggal($loan->due_date) }}
                        </td>
                        <td>
                            <span class="badge rounded-pill {{ $badgeClass }}">{{ $loan->statusLabel() }}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('loans.show', $loan) }}" class="btn btn-primary btn-sm fw-semibold">
                                <i class="bi bi-arrow-return-left me-1"></i> Proses Kembali
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Semua transaksi peminjaman telah selesai dikembalikan.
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
