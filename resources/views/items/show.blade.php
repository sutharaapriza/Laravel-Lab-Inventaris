@extends('layouts.app')

@section('title', 'Detail Barang — ' . $item->item_code)

@section('content')
@php
    use App\Models\Item;
    use App\Support\FormatHelper;

    $isAdmin = auth()->user()?->isAdmin() ?? false;
    $isBorrowed = $item->isCurrentlyBorrowed();

    $conditionBadge = match ($item->condition) {
        Item::CONDITION_GOOD => 'badge-soft-success',
        Item::CONDITION_MINOR_DAMAGE => 'badge-soft-warning',
        Item::CONDITION_MAJOR_DAMAGE => 'badge-soft-danger',
        default => 'badge-soft-secondary',
    };

    $statusBadge = match (true) {
        $isBorrowed => 'badge-soft-purple',
        $item->operational_status === Item::STATUS_AVAILABLE => 'badge-soft-primary',
        $item->operational_status === Item::STATUS_MAINTENANCE => 'badge-soft-warning',
        $item->operational_status === Item::STATUS_LOST => 'badge-soft-danger',
        default => 'badge-soft-secondary',
    };
@endphp

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <a href="{{ route('items.index') }}" class="btn btn-light border btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Data Barang
    </a>
    <div class="d-flex gap-2">
        <a href="{{ route('items.edit', $item) }}" class="btn btn-outline-primary btn-sm fw-semibold">
            <i class="bi bi-pencil me-1"></i> Ubah Barang
        </a>
        @if ($isAdmin && $item->operational_status !== Item::STATUS_DISPOSED && ! $isBorrowed)
            <form action="{{ route('items.dispose', $item) }}"
                  method="POST"
                  onsubmit="return confirm('Tandai barang {{ $item->name }} sebagai Dihapuskan?');">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-outline-danger btn-sm fw-semibold">
                    <i class="bi bi-trash me-1"></i> Hapuskan
                </button>
            </form>
        @endif
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-12 col-lg-4">
        <div class="card-clean p-4 h-100 text-center">
            <div class="border rounded-3 bg-light d-flex align-items-center justify-content-center overflow-hidden mb-3" style="height: 240px;">
                @if ($item->image_path)
                    <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->name }}" class="w-100 h-100 object-fit-contain">
                @else
                    <div class="text-muted small">
                        <i class="bi bi-box-seam fs-1 d-block mb-1 opacity-50"></i>
                        Tidak ada foto barang
                    </div>
                @endif
            </div>

            <div class="fw-bold fs-5 mb-1">{{ $item->name }}</div>
            <div class="text-muted small mb-3">{{ $item->item_code }}</div>

            <div class="d-flex justify-content-center gap-2 flex-wrap">
                <span class="badge rounded-pill {{ $conditionBadge }} px-3 py-2">{{ $item->conditionLabel() }}</span>
                <span class="badge rounded-pill {{ $statusBadge }} px-3 py-2">{{ $item->effectiveStatusLabel() }}</span>
            </div>

            @if ($isBorrowed && $item->activeLoanItem?->loan)
                <div class="alert alert-info small mt-3 mb-0 text-start">
                    <div class="fw-semibold">Sedang Dipinjam</div>
                    <div>Peminjam: {{ $item->activeLoanItem->loan->borrower_name }}</div>
                    <div>Jatuh Tempo: {{ FormatHelper::tanggal($item->activeLoanItem->loan->due_date) }}</div>
                </div>
            @endif
        </div>
    </div>

    <div class="col-12 col-lg-8">
        <div class="card-clean p-4 h-100">
            <h2 class="h6 fw-bold mb-3 pb-2 border-bottom">Detail Informasi Barang</h2>
            <dl class="row small mb-0">
                <dt class="col-sm-4 text-muted mb-2">Kode Inventaris</dt>
                <dd class="col-sm-8 fw-semibold mb-2">{{ $item->item_code }}</dd>

                <dt class="col-sm-4 text-muted mb-2">Kategori</dt>
                <dd class="col-sm-8 mb-2">
                    {{ $item->category?->name ?? '-' }}
                    @if ($item->category && ! $item->category->is_active)
                        <span class="badge rounded-pill badge-soft-secondary ms-1">Nonaktif</span>
                    @endif
                </dd>

                <dt class="col-sm-4 text-muted mb-2">Lokasi Saat Ini</dt>
                <dd class="col-sm-8 mb-2">
                    {{ $item->currentLocation?->name ?? '-' }}
                    @if ($item->currentLocation && ! $item->currentLocation->is_active)
                        <span class="badge rounded-pill badge-soft-secondary ms-1">Nonaktif</span>
                    @endif
                </dd>

                <dt class="col-sm-4 text-muted mb-2">Merek / Model</dt>
                <dd class="col-sm-8 mb-2">{{ trim(($item->brand ?? '') . ' ' . ($item->model ?? '')) ?: '-' }}</dd>

                <dt class="col-sm-4 text-muted mb-2">Nomor Seri</dt>
                <dd class="col-sm-8 mb-2">{{ $item->serial_number ?: '-' }}</dd>

                <dt class="col-sm-4 text-muted mb-2">Tanggal Perolehan</dt>
                <dd class="col-sm-8 mb-2">{{ FormatHelper::tanggalPanjang($item->acquisition_date) }}</dd>

                <dt class="col-sm-4 text-muted mb-2">Sumber Perolehan</dt>
                <dd class="col-sm-8 mb-2">{{ $item->acquisition_source ?: '-' }}</dd>

                <dt class="col-sm-4 text-muted mb-2">Nilai Perolehan</dt>
                <dd class="col-sm-8 mb-2">{{ FormatHelper::rupiah($item->acquisition_cost) }}</dd>

                <dt class="col-sm-4 text-muted mb-2">Deskripsi</dt>
                <dd class="col-sm-8 mb-2">{{ $item->description ?: '-' }}</dd>

                <dt class="col-sm-4 text-muted mb-2">Catatan Tambahan</dt>
                <dd class="col-sm-8 mb-2">{{ $item->notes ?: '-' }}</dd>

                <dt class="col-sm-4 text-muted mb-2">Dicatat Oleh</dt>
                <dd class="col-sm-8 mb-2">{{ $item->creator?->name ?? '-' }} ({{ FormatHelper::tanggalWaktu($item->created_at) }})</dd>

                <dt class="col-sm-4 text-muted mb-0">Diperbarui Oleh</dt>
                <dd class="col-sm-8 mb-0">{{ $item->updater?->name ?? '-' }} ({{ FormatHelper::tanggalWaktu($item->updated_at) }})</dd>
            </dl>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Riwayat Mutasi --}}
    <div class="col-12 col-lg-6">
        <div class="card-clean p-4 h-100">
            <h2 class="h6 fw-bold mb-3">Riwayat Mutasi Lokasi</h2>
            <div class="table-responsive">
                <table class="table table-clean align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Asal &rarr; Tujuan</th>
                            <th>Alasan</th>
                            <th>Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($item->mutations as $mutation)
                            <tr>
                                <td class="text-nowrap">{{ FormatHelper::tanggal($mutation->mutation_date) }}</td>
                                <td class="small">
                                    {{ $mutation->fromLocation?->name }} &rarr; <strong>{{ $mutation->toLocation?->name }}</strong>
                                </td>
                                <td class="small">{{ $mutation->reason }}</td>
                                <td class="small">{{ $mutation->creator?->name ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4 small">
                                    Belum ada riwayat mutasi untuk barang ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Riwayat Peminjaman --}}
    <div class="col-12 col-lg-6">
        <div class="card-clean p-4 h-100">
            <h2 class="h6 fw-bold mb-3">Riwayat Peminjaman</h2>
            <div class="table-responsive">
                <table class="table table-clean align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Peminjam</th>
                            <th>Tanggal Pinjam</th>
                            <th>Pengembalian</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($item->loanItems as $loanItem)
                            <tr>
                                <td class="fw-semibold small">{{ $loanItem->loan?->loan_code }}</td>
                                <td class="small">{{ $loanItem->loan?->borrower_name }}</td>
                                <td class="small text-nowrap">{{ FormatHelper::tanggal($loanItem->loan?->loan_date) }}</td>
                                <td class="small">
                                    @if ($loanItem->isReturned())
                                        <span class="badge rounded-pill badge-soft-success">
                                            Kembali ({{ $loanItem->returnConditionLabel() }})
                                        </span>
                                    @else
                                        <span class="badge rounded-pill badge-soft-purple">Sedang Dipinjam</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4 small">
                                    Belum ada riwayat peminjaman untuk barang ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
