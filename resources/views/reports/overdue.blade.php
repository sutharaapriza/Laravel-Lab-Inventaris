@extends('layouts.app')

@section('title', 'Laporan Keterlambatan Pengembalian')

@section('content')
@php
    use App\Models\Loan;
    use App\Support\FormatHelper;
@endphp

@include('reports.partials.nav', [
    'reportType' => 'overdue',
    'subtitle' => 'Daftar transaksi peminjaman yang telah melewati jatuh tempo dan belum selesai dikembalikan',
])

@include('reports.partials.print-header', ['reportTitle' => 'LAPORAN BARANG TERLAMBAT DIKEMBALIKAN'])

<div class="card-clean p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="small text-danger fw-semibold">
            <i class="bi bi-exclamation-triangle-fill me-1"></i>
            Total Transaksi Terlambat (Sesuai Filter): {{ $totalOverdue }}
        </div>
    </div>

    <form method="GET" action="{{ route('reports.overdue') }}" class="row g-2 mb-4 no-print">
        <div class="col-12 col-lg-4">
            <input type="text"
                   name="search"
                   value="{{ $filters['search'] ?? '' }}"
                   class="form-control"
                   placeholder="Cari kode pinjam, nama peminjam, NIM/NIP...">
        </div>
        <div class="col-6 col-lg-3">
            <select name="borrower_type" class="form-select">
                <option value="">Semua Jenis Peminjam</option>
                @foreach (Loan::borrowerTypeOptions() as $key => $label)
                    <option value="{{ $key }}" {{ ($filters['borrower_type'] ?? '') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-lg-2">
            <input type="date" name="due_from" value="{{ $filters['due_from'] ?? '' }}" class="form-control" title="Jatuh tempo dari">
        </div>
        <div class="col-6 col-lg-2">
            <input type="date" name="due_to" value="{{ $filters['due_to'] ?? '' }}" class="form-control" title="Jatuh tempo sampai">
        </div>
        <div class="col-6 col-lg-1 d-flex gap-1">
            <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-funnel"></i></button>
            <a href="{{ route('reports.overdue') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-clockwise"></i></a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-clean align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 55px;">No</th>
                    <th>Kode Pinjam</th>
                    <th>Peminjam &amp; Kontak</th>
                    <th>Barang Belum Kembali</th>
                    <th>Tanggal Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th class="text-center">Keterlambatan</th>
                    <th class="text-end no-print">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($loans as $index => $loan)
                    @php
                        $daysLate = $loan->due_date->copy()->startOfDay()->diffInDays(now()->startOfDay());
                        $unreturned = $loan->loanItems->whereNull('returned_at');
                    @endphp
                    <tr>
                        <td>{{ $loans->firstItem() + $index }}</td>
                        <td class="fw-semibold text-nowrap">{{ $loan->loan_code }}</td>
                        <td>
                            <div class="fw-semibold">{{ $loan->borrower_name }}</div>
                            <div class="small text-muted">
                                {{ $loan->borrowerTypeLabel() }}
                                @if ($loan->borrower_phone)
                                    &middot; {{ $loan->borrower_phone }}
                                @endif
                            </div>
                        </td>
                        <td class="small">
                            {{ $unreturned->map(fn ($li) => $li->item ? "{$li->item->item_code} ({$li->item->name})" : null)->filter()->implode(', ') }}
                        </td>
                        <td class="text-nowrap">{{ FormatHelper::tanggal($loan->loan_date) }}</td>
                        <td class="text-nowrap text-danger fw-semibold">{{ FormatHelper::tanggal($loan->due_date) }}</td>
                        <td class="text-center">
                            <span class="badge rounded-pill badge-soft-danger">{{ $daysLate }} hari</span>
                        </td>
                        <td class="text-end no-print">
                            <a href="{{ route('loans.show', $loan) }}" class="btn btn-outline-primary btn-sm">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Tidak ada transaksi peminjaman yang terlambat.</td>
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
