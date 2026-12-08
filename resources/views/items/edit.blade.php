@extends('layouts.app')

@section('title', 'Ubah Barang')

@section('content')
@php
    use App\Models\Item;
    $isAdmin = auth()->user()?->isAdmin() ?? false;
    $isBorrowed = $item->isCurrentlyBorrowed();

    $statusOptions = Item::operationalStatusOptions();
    if (! $isAdmin) {
        $statusOptions = collect($statusOptions)->filter(function ($label, $key) use ($item) {
            return in_array($key, [Item::STATUS_AVAILABLE, Item::STATUS_MAINTENANCE], true)
                || $key === $item->operational_status;
        })->all();
    }
@endphp

<div class="mb-3">
    <a href="{{ route('items.show', $item) }}" class="btn btn-light border btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Detail
    </a>
</div>

<div class="mb-4">
    <h1 class="h3 fw-bold mb-1">Ubah Data Barang</h1>
    <p class="text-muted mb-0">Perbarui informasi, kondisi fisik, dan status operasional barang {{ $item->item_code }}</p>
</div>

<form action="{{ route('items.update', $item) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="card-clean p-4 mb-4">
        <div class="d-flex align-items-center gap-2 mb-4">
            <span class="stat-icon stat-icon-blue" style="width: 34px; height: 34px; font-size: 1rem;">
                <i class="bi bi-pencil-square"></i>
            </span>
            <h2 class="h6 fw-bold mb-0">Informasi Barang</h2>
        </div>

        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label for="item_code" class="form-label fw-semibold small">
                    Kode Inventaris <span class="text-danger">*</span>
                </label>
                <input type="text"
                       id="item_code"
                       name="item_code"
                       value="{{ old('item_code', $item->item_code) }}"
                       class="form-control text-uppercase @error('item_code') is-invalid @enderror"
                       required>
                @error('item_code')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="name" class="form-label fw-semibold small">
                    Nama Barang <span class="text-danger">*</span>
                </label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name', $item->name) }}"
                       class="form-control @error('name') is-invalid @enderror"
                       required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="category_id" class="form-label fw-semibold small">
                    Kategori <span class="text-danger">*</span>
                </label>
                <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ (string) old('category_id', $item->category_id) === (string) $category->id ? 'selected' : '' }}>
                            {{ $category->name }} ({{ $category->code }}){{ ! $category->is_active ? ' [Nonaktif]' : '' }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label fw-semibold small">Lokasi Saat Ini</label>
                <input type="text"
                       class="form-control bg-light"
                       value="{{ $item->currentLocation?->name }} ({{ $item->currentLocation?->code }})"
                       readonly>
                <div class="form-text">Perpindahan lokasi antar-ruangan dicatat melalui menu Mutasi Barang.</div>
            </div>

            <div class="col-12 col-md-6">
                <label for="condition" class="form-label fw-semibold small">
                    Kondisi Fisik <span class="text-danger">*</span>
                </label>
                <select id="condition" name="condition" class="form-select @error('condition') is-invalid @enderror" required>
                    @foreach (Item::conditionOptions() as $key => $label)
                        <option value="{{ $key }}" {{ old('condition', $item->condition) === $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('condition')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="operational_status" class="form-label fw-semibold small">
                    Status Operasional <span class="text-danger">*</span>
                </label>
                <select id="operational_status"
                        name="operational_status"
                        class="form-select @error('operational_status') is-invalid @enderror"
                        required>
                    @foreach ($statusOptions as $key => $label)
                        <option value="{{ $key }}" {{ old('operational_status', $item->operational_status) === $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('operational_status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                @if ($isBorrowed)
                    <div class="form-text text-warning-emphasis">
                        Barang ini sedang dipinjam dan tidak dapat diubah menjadi Hilang atau Dihapuskan.
                    </div>
                @endif
            </div>

            <div class="col-12 col-md-6">
                <label for="acquisition_date" class="form-label fw-semibold small">Tanggal Perolehan</label>
                <input type="date"
                       id="acquisition_date"
                       name="acquisition_date"
                       value="{{ old('acquisition_date', $item->acquisition_date?->format('Y-m-d')) }}"
                       class="form-control @error('acquisition_date') is-invalid @enderror">
                @error('acquisition_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="description" class="form-label fw-semibold small">Deskripsi</label>
                <textarea id="description"
                          name="description"
                          rows="3"
                          class="form-control @error('description') is-invalid @enderror">{{ old('description', $item->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <hr class="my-4">
        <div class="small fw-semibold text-muted mb-3">Spesifikasi &amp; Detail Perolehan (Opsional)</div>
        <div class="row g-3">
            <div class="col-12 col-md-4">
                <label for="brand" class="form-label fw-semibold small">Merek</label>
                <input type="text" id="brand" name="brand" value="{{ old('brand', $item->brand) }}" class="form-control">
            </div>
            <div class="col-12 col-md-4">
                <label for="model" class="form-label fw-semibold small">Model / Tipe</label>
                <input type="text" id="model" name="model" value="{{ old('model', $item->model) }}" class="form-control">
            </div>
            <div class="col-12 col-md-4">
                <label for="serial_number" class="form-label fw-semibold small">Nomor Seri</label>
                <input type="text" id="serial_number" name="serial_number" value="{{ old('serial_number', $item->serial_number) }}" class="form-control @error('serial_number') is-invalid @enderror">
                @error('serial_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12 col-md-4">
                <label for="acquisition_source" class="form-label fw-semibold small">Sumber Perolehan</label>
                <input type="text" id="acquisition_source" name="acquisition_source" value="{{ old('acquisition_source', $item->acquisition_source) }}" class="form-control">
            </div>
            <div class="col-12 col-md-4">
                <label for="acquisition_cost" class="form-label fw-semibold small">Nilai Perolehan (Rp)</label>
                <input type="number" step="1" min="0" id="acquisition_cost" name="acquisition_cost" value="{{ old('acquisition_cost', $item->acquisition_cost ? (int) $item->acquisition_cost : '') }}" class="form-control @error('acquisition_cost') is-invalid @enderror">
                @error('acquisition_cost')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12 col-md-4">
                <label for="notes" class="form-label fw-semibold small">Catatan Tambahan</label>
                <input type="text" id="notes" name="notes" value="{{ old('notes', $item->notes) }}" class="form-control">
            </div>
        </div>
    </div>

    {{-- Card 2: Gambar --}}
    <div class="card-clean p-4 mb-4">
        <div class="d-flex align-items-center gap-2 mb-3">
            <span class="stat-icon stat-icon-blue" style="width: 34px; height: 34px; font-size: 1rem;">
                <i class="bi bi-image-fill"></i>
            </span>
            <h2 class="h6 fw-bold mb-0">Foto Barang</h2>
        </div>

        <div class="row g-4 align-items-center">
            <div class="col-12 col-md-8">
                <input type="file"
                       id="imageInput"
                       name="image"
                       accept="image/png,image/jpeg"
                       class="form-control @error('image') is-invalid @enderror">
                <div class="form-text">Format: JPG, PNG | Maksimal: 2MB. Kosongkan jika tidak ingin mengganti gambar.</div>
                @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                @if ($item->image_path)
                    <div class="form-check mt-3">
                        <input class="form-check-input" type="checkbox" id="remove_image" name="remove_image" value="1">
                        <label class="form-check-label small text-danger" for="remove_image">
                            Hapus gambar saat ini
                        </label>
                    </div>
                @endif
            </div>

            <div class="col-12 col-md-4">
                <div class="border rounded-3 bg-light d-flex align-items-center justify-content-center overflow-hidden" style="height: 150px;">
                    @if ($item->image_path)
                        <img id="previewImage" src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->name }}" class="w-100 h-100 object-fit-contain">
                    @else
                        <span id="previewPlaceholder" class="text-muted small text-center">
                            <i class="bi bi-image fs-1 d-block opacity-50"></i>
                            Belum ada gambar
                        </span>
                        <img id="previewImage" src="#" alt="Preview" class="d-none w-100 h-100 object-fit-contain">
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2">
        <a href="{{ route('items.show', $item) }}" class="btn btn-light border px-4">Batal</a>
        <button type="submit" class="btn btn-primary fw-semibold px-4">
            <i class="bi bi-save me-1"></i> Simpan Perubahan
        </button>
    </div>
</form>

@push('scripts')
<script>
document.getElementById('imageInput')?.addEventListener('change', (e) => {
    const file = e.target.files?.[0];
    if (!file || !file.type.startsWith('image/')) return;
    const reader = new FileReader();
    reader.onload = (ev) => {
        const previewImg = document.getElementById('previewImage');
        const placeholder = document.getElementById('previewPlaceholder');
        previewImg.src = ev.target.result;
        previewImg.classList.remove('d-none');
        placeholder?.classList.add('d-none');
    };
    reader.readAsDataURL(file);
});
</script>
@endpush
@endsection
