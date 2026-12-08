@extends('layouts.app')

@section('title', 'Catat Mutasi Barang')

@section('content')
<div class="mb-3">
    <a href="{{ route('mutations.index') }}" class="btn btn-light border btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="mb-4">
    <h1 class="h3 fw-bold mb-1">Catat Mutasi Barang</h1>
    <p class="text-muted mb-0">Pindahkan barang ke lokasi/ruangan lain dan simpan jejak riwayat mutasi</p>
</div>

<div class="card-clean p-4" style="max-width: 780px;">
    <form action="{{ route('mutations.store') }}" method="POST">
        @csrf

        <div class="row g-3">
            <div class="col-12">
                <label for="item_id" class="form-label fw-semibold small">
                    Pilih Barang <span class="text-danger">*</span>
                </label>
                <select id="item_id" name="item_id" class="form-select @error('item_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Barang yang Akan Dimutasi --</option>
                    @foreach ($items as $item)
                        <option value="{{ $item->id }}"
                                data-location="{{ $item->currentLocation?->name }} ({{ $item->currentLocation?->code }})"
                                data-location-id="{{ $item->current_location_id }}"
                                {{ (string) old('item_id', $selectedItemId) === (string) $item->id ? 'selected' : '' }}>
                            {{ $item->item_code }} — {{ $item->name }} (Saat ini: {{ $item->currentLocation?->name }})
                        </option>
                    @endforeach
                </select>
                @error('item_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text">Hanya menampilkan barang yang tidak sedang dipinjam dan tidak berstatus Hilang/Dihapuskan.</div>
            </div>

            <div class="col-12 col-md-6">
                <label for="from_location_display" class="form-label fw-semibold small">Lokasi Asal (Otomatis)</label>
                <input type="text"
                       id="from_location_display"
                       class="form-control bg-light"
                       value="Pilih barang terlebih dahulu"
                       readonly>
            </div>

            <div class="col-12 col-md-6">
                <label for="to_location_id" class="form-label fw-semibold small">
                    Lokasi Tujuan <span class="text-danger">*</span>
                </label>
                <select id="to_location_id" name="to_location_id" class="form-select @error('to_location_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Lokasi Tujuan --</option>
                    @foreach ($locations as $location)
                        <option value="{{ $location->id }}" {{ (string) old('to_location_id') === (string) $location->id ? 'selected' : '' }}>
                            {{ $location->name }} ({{ $location->code }})
                        </option>
                    @endforeach
                </select>
                @error('to_location_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-4">
                <label for="mutation_date" class="form-label fw-semibold small">
                    Tanggal Mutasi <span class="text-danger">*</span>
                </label>
                <input type="date"
                       id="mutation_date"
                       name="mutation_date"
                       value="{{ old('mutation_date', now()->toDateString()) }}"
                       class="form-control @error('mutation_date') is-invalid @enderror"
                       required>
                @error('mutation_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-8">
                <label for="reason" class="form-label fw-semibold small">
                    Alasan Mutasi <span class="text-danger">*</span>
                </label>
                <input type="text"
                       id="reason"
                       name="reason"
                       value="{{ old('reason') }}"
                       class="form-control @error('reason') is-invalid @enderror"
                       placeholder="Contoh: Kebutuhan praktikum semester genap di Lab Jaringan"
                       maxlength="255"
                       required>
                @error('reason')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="notes" class="form-label fw-semibold small">Catatan Tambahan</label>
                <textarea id="notes"
                          name="notes"
                          rows="3"
                          class="form-control @error('notes') is-invalid @enderror"
                          placeholder="Catatan opsional terkait perpindahan barang...">{{ old('notes') }}</textarea>
                @error('notes')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <a href="{{ route('mutations.index') }}" class="btn btn-light border">Batal</a>
            <button type="submit" class="btn btn-primary fw-semibold">
                <i class="bi bi-check2-circle me-1"></i> Simpan Mutasi
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const itemSelect = document.getElementById('item_id');
    const fromDisplay = document.getElementById('from_location_display');

    const syncOrigin = () => {
        const option = itemSelect?.options[itemSelect.selectedIndex];
        const locName = option?.getAttribute('data-location');
        fromDisplay.value = locName || 'Pilih barang terlebih dahulu';
    };

    itemSelect?.addEventListener('change', syncOrigin);
    syncOrigin();
});
</script>
@endpush
@endsection
