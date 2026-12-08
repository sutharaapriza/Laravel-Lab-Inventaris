@extends('layouts.app')

@section('title', 'Detail Peminjaman — ' . $loan->loan_code)

@section('content')
@php
    use App\Models\Item;
    use App\Models\Loan;
    use App\Support\FormatHelper;

    $computedStatus = $loan->computedStatus();
    $badgeClass = match ($computedStatus) {
        Loan::STATUS_COMPLETED => 'badge-soft-success',
        Loan::STATUS_OVERDUE => 'badge-soft-danger',
        Loan::STATUS_PARTIAL => 'badge-soft-warning',
        default => 'badge-soft-primary',
    };

    $unreturnedCount = $loan->loanItems->whereNull('returned_at')->count();
@endphp

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <a href="{{ route('loans.index') }}" class="btn btn-light border btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Peminjaman
    </a>
    <span class="badge rounded-pill {{ $badgeClass }} px-3 py-2 fs-6">
        Status: {{ $loan->statusLabel() }}
    </span>
</div>

<div class="mb-4">
    <h1 class="h3 fw-bold mb-1">Transaksi {{ $loan->loan_code }}</h1>
    <p class="text-muted mb-0">Detail peminjaman dan pemrosesan pengembalian barang</p>
</div>

{{-- Data Peminjam --}}
<div class="card-clean p-4 mb-4">
    <h2 class="h6 fw-bold mb-3 pb-2 border-bottom">Informasi Peminjam &amp; Transaksi</h2>
    <div class="row g-3 small">
        <div class="col-12 col-md-6">
            <dl class="row mb-0">
                <dt class="col-sm-4 text-muted mb-2">Nama Peminjam</dt>
                <dd class="col-sm-8 fw-semibold mb-2">{{ $loan->borrower_name }}</dd>

                <dt class="col-sm-4 text-muted mb-2">Jenis Peminjam</dt>
                <dd class="col-sm-8 mb-2">{{ $loan->borrowerTypeLabel() }}</dd>

                <dt class="col-sm-4 text-muted mb-2">NIM / NIP</dt>
                <dd class="col-sm-8 mb-2">{{ $loan->borrower_identifier ?: '-' }}</dd>

                <dt class="col-sm-4 text-muted mb-2">No. Kontak</dt>
                <dd class="col-sm-8 mb-2">{{ $loan->borrower_phone ?: '-' }}</dd>

                <dt class="col-sm-4 text-muted mb-0">Prodi / Unit</dt>
                <dd class="col-sm-8 mb-0">{{ $loan->borrower_unit ?: '-' }}</dd>
            </dl>
        </div>

        <div class="col-12 col-md-6">
            <dl class="row mb-0">
                <dt class="col-sm-4 text-muted mb-2">Tanggal Pinjam</dt>
                <dd class="col-sm-8 mb-2">{{ FormatHelper::tanggalPanjang($loan->loan_date) }}</dd>

                <dt class="col-sm-4 text-muted mb-2">Jatuh Tempo</dt>
                <dd class="col-sm-8 mb-2 {{ $loan->isOverdue() ? 'text-danger fw-bold' : '' }}">
                    {{ FormatHelper::tanggalPanjang($loan->due_date) }}
                    @if ($loan->isOverdue())
                        <span class="badge rounded-pill badge-soft-danger ms-1">Melewati Batas</span>
                    @endif
                </dd>

                <dt class="col-sm-4 text-muted mb-2">Petugas Pencatat</dt>
                <dd class="col-sm-8 mb-2">{{ $loan->creator?->name ?? '-' }}</dd>

                <dt class="col-sm-4 text-muted mb-0">Catatan</dt>
                <dd class="col-sm-8 mb-0">{{ $loan->notes ?: '-' }}</dd>
            </dl>
        </div>
    </div>
</div>

{{-- Daftar Barang & Form Pengembalian --}}
<div class="card-clean p-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h2 class="h6 fw-bold mb-0">Daftar Barang yang Dipinjam</h2>
        <span class="small text-muted">
            {{ $loan->loanItems->whereNotNull('returned_at')->count() }} dari {{ $loan->loanItems->count() }} barang telah dikembalikan
        </span>
    </div>

    @if ($unreturnedCount > 0)
        <form action="{{ route('returns.store', $loan) }}"
              method="POST"
              onsubmit="return confirm('Pastikan barang dan kondisi saat dikembalikan sudah diperiksa. Proses pengembalian sekarang?');">
            @csrf

            <div class="row g-3 align-items-end mb-4 p-3 rounded-3 bg-light border">
                <div class="col-12 col-md-4">
                    <label for="return_date" class="form-label fw-semibold small">
                        Tanggal Pengembalian <span class="text-danger">*</span>
                    </label>
                    <input type="date"
                           id="return_date"
                           name="return_date"
                           value="{{ old('return_date', now()->toDateString()) }}"
                           class="form-control @error('return_date') is-invalid @enderror"
                           required>
                    @error('return_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12 col-md-8 small text-muted">
                    Centang barang yang dikembalikan pada transaksi ini (mendukung pengembalian sekaligus maupun bertahap), lalu tentukan kondisi fisik saat kembali.
                </div>
            </div>
    @endif

            <div class="table-responsive">
                <table class="table table-clean align-middle mb-0">
                    <thead>
                        <tr>
                            @if ($unreturnedCount > 0)
                                <th style="width: 48px;">Kembali</th>
                            @endif
                            <th>Kode &amp; Nama Barang</th>
                            <th>Lokasi</th>
                            <th>Status Pengembalian</th>
                            <th>Kondisi Kembali</th>
                            <th>Catatan Pengembalian</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($loan->loanItems as $loanItem)
                            <tr>
                                @if ($unreturnedCount > 0)
                                    <td>
                                        @if (! $loanItem->isReturned())
                                            <input class="form-check-input"
                                                   type="checkbox"
                                                   name="items[{{ $loanItem->id }}][selected]"
                                                   value="1"
                                                   {{ old("items.{$loanItem->id}.selected") ? 'checked' : '' }}>
                                        @else
                                            <i class="bi bi-check-circle-fill text-success"></i>
                                        @endif
                                    </td>
                                @endif

                                <td>
                                    <div class="fw-semibold">
                                        @if ($loanItem->item)
                                            <a href="{{ route('items.show', $loanItem->item) }}" class="text-decoration-none">
                                                {{ $loanItem->item->item_code }} — {{ $loanItem->item->name }}
                                            </a>
                                        @else
                                            -
                                        @endif
                                    </div>
                                    <div class="small text-muted">{{ $loanItem->item?->category?->name ?? '-' }}</div>
                                </td>

                                <td class="small">{{ $loanItem->item?->currentLocation?->name ?? '-' }}</td>

                                <td>
                                    @if ($loanItem->isReturned())
                                        <span class="badge rounded-pill badge-soft-success">Dikembalikan</span>
                                        <div class="small text-muted mt-1">
                                            {{ FormatHelper::tanggalWaktu($loanItem->returned_at) }}
                                            @if ($loanItem->returnedByUser)
                                                oleh {{ $loanItem->returnedByUser->name }}
                                            @endif
                                        </div>
                                    @else
                                        <span class="badge rounded-pill badge-soft-purple">Sedang Dipinjam</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($loanItem->isReturned())
                                        @php
                                            $retBadge = match ($loanItem->return_condition) {
                                                Item::CONDITION_GOOD => 'badge-soft-success',
                                                Item::CONDITION_MINOR_DAMAGE => 'badge-soft-warning',
                                                Item::CONDITION_MAJOR_DAMAGE => 'badge-soft-danger',
                                                default => 'badge-soft-secondary',
                                            };
                                        @endphp
                                        <span class="badge rounded-pill {{ $retBadge }}">
                                            {{ $loanItem->returnConditionLabel() }}
                                        </span>
                                    @else
                                        <select name="items[{{ $loanItem->id }}][return_condition]"
                                                class="form-select form-select-sm @error("items.{$loanItem->id}.return_condition") is-invalid @enderror">
                                            @foreach (Item::conditionOptions() as $key => $label)
                                                <option value="{{ $key }}"
                                                    {{ old("items.{$loanItem->id}.return_condition", Item::CONDITION_GOOD) === $key ? 'selected' : '' }}>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error("items.{$loanItem->id}.return_condition")
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </td>

                                <td>
                                    @if ($loanItem->isReturned())
                                        <span class="small text-muted">{{ $loanItem->return_notes ?: '-' }}</span>
                                    @else
                                        <input type="text"
                                               name="items[{{ $loanItem->id }}][return_notes]"
                                               value="{{ old("items.{$loanItem->id}.return_notes") }}"
                                               class="form-control form-control-sm"
                                               placeholder="Catatan kondisi (opsional)">
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

    @if ($unreturnedCount > 0)
            <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                <button type="submit" class="btn btn-primary fw-semibold px-4">
                    <i class="bi bi-arrow-return-left me-1"></i> Proses Pengembalian Terpilih
                </button>
            </div>
        </form>
    @endif
</div>
@endsection
