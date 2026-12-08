@extends('layouts.app')

@section('title', 'Buat Peminjaman')

@section('content')
@php
    use App\Models\Loan;
    $selectedIds = collect(old('item_ids', []))->map(fn ($id) => (int) $id)->all();
@endphp

<div class="mb-3">
    <a href="{{ route('loans.index') }}" class="btn btn-light border btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="mb-4">
    <h1 class="h3 fw-bold mb-1">Buat Transaksi Peminjaman</h1>
    <p class="text-muted mb-0">Catat identitas peminjam dan pilih satu atau lebih barang yang tersedia</p>
</div>

<form action="{{ route('loans.store') }}" method="POST">
    @csrf

    <div class="card-clean p-4 mb-4">
        <h2 class="h6 fw-bold mb-3 pb-2 border-bottom">Data Peminjam &amp; Jadwal</h2>

        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label for="borrower_name" class="form-label fw-semibold small">
                    Nama Peminjam <span class="text-danger">*</span>
                </label>
                <input type="text"
                       id="borrower_name"
                       name="borrower_name"
                       value="{{ old('borrower_name') }}"
                       class="form-control @error('borrower_name') is-invalid @enderror"
                       placeholder="Contoh: Nadia Kusumawardhani"
                       required>
                @error('borrower_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="borrower_type" class="form-label fw-semibold small">
                    Jenis Peminjam <span class="text-danger">*</span>
                </label>
                <select id="borrower_type" name="borrower_type" class="form-select @error('borrower_type') is-invalid @enderror" required>
                    @foreach (Loan::borrowerTypeOptions() as $key => $label)
                        <option value="{{ $key }}" {{ old('borrower_type', Loan::BORROWER_STUDENT) === $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('borrower_type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-4">
                <label for="borrower_identifier" class="form-label fw-semibold small">NIM / NIP / No. Identitas</label>
                <input type="text"
                       id="borrower_identifier"
                       name="borrower_identifier"
                       value="{{ old('borrower_identifier') }}"
                       class="form-control @error('borrower_identifier') is-invalid @enderror"
                       placeholder="Opsional">
                @error('borrower_identifier')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-4">
                <label for="borrower_phone" class="form-label fw-semibold small">Nomor Kontak</label>
                <input type="text"
                       id="borrower_phone"
                       name="borrower_phone"
                       value="{{ old('borrower_phone') }}"
                       class="form-control @error('borrower_phone') is-invalid @enderror"
                       placeholder="08xxxxxxxxxx">
                @error('borrower_phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-4">
                <label for="borrower_unit" class="form-label fw-semibold small">Program Studi / Unit</label>
                <input type="text"
                       id="borrower_unit"
                       name="borrower_unit"
                       value="{{ old('borrower_unit') }}"
                       class="form-control @error('borrower_unit') is-invalid @enderror"
                       placeholder="Contoh: Teknik Informatika">
                @error('borrower_unit')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-4">
                <label for="loan_date" class="form-label fw-semibold small">
                    Tanggal Pinjam <span class="text-danger">*</span>
                </label>
                <input type="date"
                       id="loan_date"
                       name="loan_date"
                       value="{{ old('loan_date', now()->toDateString()) }}"
                       class="form-control @error('loan_date') is-invalid @enderror"
                       required>
                @error('loan_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-4">
                <label for="due_date" class="form-label fw-semibold small">
                    Tanggal Jatuh Tempo <span class="text-danger">*</span>
                </label>
                <input type="date"
                       id="due_date"
                       name="due_date"
                       value="{{ old('due_date', now()->addDays(3)->toDateString()) }}"
                       class="form-control @error('due_date') is-invalid @enderror"
                       required>
                @error('due_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-4">
                <label for="notes" class="form-label fw-semibold small">Catatan Peminjaman</label>
                <input type="text"
                       id="notes"
                       name="notes"
                       value="{{ old('notes') }}"
                       class="form-control @error('notes') is-invalid @enderror"
                       placeholder="Keperluan peminjaman (opsional)">
                @error('notes')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <div class="card-clean p-4 mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div>
                <h2 class="h6 fw-bold mb-1">Pilih Barang yang Dipinjam <span class="text-danger">*</span></h2>
                <div class="small text-muted">Hanya menampilkan barang berstatus Tersedia dengan kondisi Baik.</div>
            </div>
            <div style="min-width: 260px;">
                <input type="text" id="itemSearchInput" class="form-control form-control-sm" placeholder="Filter daftar barang...">
            </div>
        </div>

        @error('item_ids')
            <div class="alert alert-danger small py-2">{{ $message }}</div>
        @enderror
        @error('item_ids.*')
            <div class="alert alert-danger small py-2">{{ $message }}</div>
        @enderror

        <div class="table-responsive" style="max-height: 380px; overflow-y: auto;">
            <table class="table table-clean align-middle mb-0" id="borrowableItemsTable">
                <thead>
                    <tr>
                        <th style="width: 48px;">Pilih</th>
                        <th>Kode Inventaris</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($borrowableItems as $item)
                        <tr class="item-row">
                            <td>
                                <input class="form-check-input"
                                       type="checkbox"
                                       name="item_ids[]"
                                       value="{{ $item->id }}"
                                       id="item_{{ $item->id }}"
                                       {{ in_array($item->id, $selectedIds, true) ? 'checked' : '' }}>
                            </td>
                            <td class="fw-semibold text-nowrap">
                                <label for="item_{{ $item->id }}" class="mb-0" style="cursor: pointer;">{{ $item->item_code }}</label>
                            </td>
                            <td>
                                <label for="item_{{ $item->id }}" class="fw-semibold mb-0" style="cursor: pointer;">{{ $item->name }}</label>
                                @if ($item->brand || $item->model)
                                    <div class="small text-muted">{{ trim(($item->brand ?? '') . ' ' . ($item->model ?? '')) }}</div>
                                @endif
                            </td>
                            <td class="small">{{ $item->category?->name ?? '-' }}</td>
                            <td class="small">{{ $item->currentLocation?->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Tidak ada barang yang tersedia untuk dipinjam saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2">
        <a href="{{ route('loans.index') }}" class="btn btn-light border px-4">Batal</a>
        <button type="submit" class="btn btn-primary fw-semibold px-4" {{ $borrowableItems->isEmpty() ? 'disabled' : '' }}>
            <i class="bi bi-save me-1"></i> Simpan Peminjaman
        </button>
    </div>
</form>

@push('scripts')
<script>
document.getElementById('itemSearchInput')?.addEventListener('input', (e) => {
    const keyword = e.target.value.toLowerCase();
    document.querySelectorAll('#borrowableItemsTable tbody tr.item-row').forEach((row) => {
        row.style.display = row.innerText.toLowerCase().includes(keyword) ? '' : 'none';
    });
});
</script>
@endpush
@endsection
