@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
@php
    use App\Models\Item;
@endphp

<div class="mb-3">
    <a href="{{ route('items.index') }}" class="btn btn-light border btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="mb-4">
    <h1 class="h3 fw-bold mb-1">Tambah Barang</h1>
    <p class="text-muted mb-0">Isi form berikut untuk menambahkan data barang inventaris</p>
</div>

<form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    {{-- Card 1: Informasi Barang --}}
    <div class="card-clean p-4 mb-4">
        <div class="d-flex align-items-center gap-2 mb-4">
            <span class="stat-icon stat-icon-blue" style="width: 34px; height: 34px; font-size: 1rem;">
                <i class="bi bi-box-seam-fill"></i>
            </span>
            <h2 class="h6 fw-bold mb-0">Informasi Barang</h2>
        </div>

        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label for="item_code" class="form-label fw-semibold small">
                    Kode Inventaris <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                    <input type="text"
                           id="item_code"
                           name="item_code"
                           value="{{ old('item_code', $suggestedCode) }}"
                           class="form-control text-uppercase @error('item_code') is-invalid @enderror"
                           placeholder="Contoh: {{ $suggestedCode }}"
                           required>
                    <span class="input-group-text bg-white text-muted"><i class="bi bi-upc-scan"></i></span>
                    @error('item_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-text">Kode dibuat otomatis secara unik dan dapat disesuaikan bila diperlukan.</div>
            </div>

            <div class="col-12 col-md-6">
                <label for="condition" class="form-label fw-semibold small">
                    Kondisi Awal <span class="text-danger">*</span>
                </label>
                <select id="condition"
                        name="condition"
                        class="form-select @error('condition') is-invalid @enderror"
                        required>
                    @foreach (Item::conditionOptions() as $key => $label)
                        <option value="{{ $key }}" {{ old('condition', Item::CONDITION_GOOD) === $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('condition')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text">Jika Rusak Ringan/Berat, status otomatis menjadi Dalam Perbaikan.</div>
            </div>

            <div class="col-12 col-md-6">
                <label for="name" class="form-label fw-semibold small">
                    Nama Barang <span class="text-danger">*</span>
                </label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name') }}"
                       class="form-control @error('name') is-invalid @enderror"
                       placeholder="Contoh: Laptop ASUS Vivobook"
                       required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="acquisition_date" class="form-label fw-semibold small">Tanggal Perolehan</label>
                <input type="date"
                       id="acquisition_date"
                       name="acquisition_date"
                       value="{{ old('acquisition_date') }}"
                       class="form-control @error('acquisition_date') is-invalid @enderror">
                @error('acquisition_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="category_id" class="form-label fw-semibold small">
                    Kategori <span class="text-danger">*</span>
                </label>
                <select id="category_id"
                        name="category_id"
                        class="form-select @error('category_id') is-invalid @enderror"
                        required>
                    <option value="">Pilih Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ (string) old('category_id') === (string) $category->id ? 'selected' : '' }}>
                            {{ $category->name }} ({{ $category->code }})
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-6" rowspan="2">
                <label for="description" class="form-label fw-semibold small">Deskripsi</label>
                <textarea id="description"
                          name="description"
                          rows="4"
                          class="form-control @error('description') is-invalid @enderror"
                          placeholder="Masukkan deskripsi barang (opsional)...">{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="current_location_id" class="form-label fw-semibold small">
                    Lokasi <span class="text-danger">*</span>
                </label>
                <select id="current_location_id"
                        name="current_location_id"
                        class="form-select @error('current_location_id') is-invalid @enderror"
                        required>
                    <option value="">Pilih Lokasi</option>
                    @foreach ($locations as $location)
                        <option value="{{ $location->id }}" {{ (string) old('current_location_id') === (string) $location->id ? 'selected' : '' }}>
                            {{ $location->name }} ({{ $location->code }})
                        </option>
                    @endforeach
                </select>
                @error('current_location_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Informasi Tambahan --}}
        <hr class="my-4">
        <div class="small fw-semibold text-muted mb-3">Spesifikasi &amp; Detail Perolehan (Opsional)</div>
        <div class="row g-3">
            <div class="col-12 col-md-4">
                <label for="brand" class="form-label fw-semibold small">Merek</label>
                <input type="text" id="brand" name="brand" value="{{ old('brand') }}" class="form-control @error('brand') is-invalid @enderror" placeholder="Contoh: ASUS">
                @error('brand')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12 col-md-4">
                <label for="model" class="form-label fw-semibold small">Model / Tipe</label>
                <input type="text" id="model" name="model" value="{{ old('model') }}" class="form-control @error('model') is-invalid @enderror" placeholder="Contoh: Vivobook A1404">
                @error('model')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12 col-md-4">
                <label for="serial_number" class="form-label fw-semibold small">Nomor Seri</label>
                <input type="text" id="serial_number" name="serial_number" value="{{ old('serial_number') }}" class="form-control @error('serial_number') is-invalid @enderror" placeholder="Nomor seri perangkat">
                @error('serial_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12 col-md-4">
                <label for="acquisition_source" class="form-label fw-semibold small">Sumber Perolehan</label>
                <input type="text" id="acquisition_source" name="acquisition_source" value="{{ old('acquisition_source') }}" class="form-control @error('acquisition_source') is-invalid @enderror" placeholder="Contoh: Pengadaan Fakultas">
                @error('acquisition_source')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12 col-md-4">
                <label for="acquisition_cost" class="form-label fw-semibold small">Nilai Perolehan (Rp)</label>
                <input type="number" step="1" min="0" id="acquisition_cost" name="acquisition_cost" value="{{ old('acquisition_cost') }}" class="form-control @error('acquisition_cost') is-invalid @enderror" placeholder="Contoh: 8500000">
                @error('acquisition_cost')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12 col-md-4">
                <label for="notes" class="form-label fw-semibold small">Catatan Tambahan</label>
                <input type="text" id="notes" name="notes" value="{{ old('notes') }}" class="form-control @error('notes') is-invalid @enderror" placeholder="Catatan khusus">
                @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>

    {{-- Card 2: Upload Gambar --}}
    <div class="card-clean p-4 mb-4">
        <div class="d-flex align-items-center gap-2 mb-3">
            <span class="stat-icon stat-icon-blue" style="width: 34px; height: 34px; font-size: 1rem;">
                <i class="bi bi-image-fill"></i>
            </span>
            <h2 class="h6 fw-bold mb-0">Upload Gambar</h2>
        </div>

        <div class="row g-4 align-items-center">
            <div class="col-12 col-md-8">
                <label for="imageInput"
                       id="dropZone"
                       class="w-100 border border-2 border-dashed rounded-3 p-4 text-center bg-light"
                       style="cursor: pointer; border-style: dashed !important; border-color: #cbd5e1 !important;">
                    <i class="bi bi-cloud-arrow-up text-primary fs-1 d-block mb-2"></i>
                    <div class="fw-semibold">Klik untuk mengunggah gambar</div>
                    <div class="small text-muted">atau drag and drop file di sini</div>
                    <div class="small text-muted mt-1">Format: JPG, PNG | Maksimal: 2MB</div>
                    <input type="file"
                           id="imageInput"
                           name="image"
                           accept="image/png,image/jpeg"
                           class="d-none @error('image') is-invalid @enderror">
                </label>
                @error('image')
                    <div class="text-danger small mt-2">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-4">
                <div class="small fw-semibold text-muted mb-2">Preview</div>
                <div id="previewBox"
                     class="border rounded-3 bg-light d-flex align-items-center justify-content-center overflow-hidden"
                     style="height: 150px;">
                    <span id="previewPlaceholder" class="text-muted text-center small">
                        <i class="bi bi-image fs-1 d-block opacity-50"></i>
                        Belum ada gambar
                    </span>
                    <img id="previewImage" src="#" alt="Preview" class="d-none w-100 h-100 object-fit-contain">
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2">
        <a href="{{ route('items.index') }}" class="btn btn-light border px-4">
            <i class="bi bi-x-lg me-1"></i> Batal
        </a>
        <button type="submit" class="btn btn-primary fw-semibold px-4">
            <i class="bi bi-save me-1"></i> Simpan Barang
        </button>
    </div>
</form>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('imageInput');
    const previewImg = document.getElementById('previewImage');
    const placeholder = document.getElementById('previewPlaceholder');
    const dropZone = document.getElementById('dropZone');

    const showPreview = (file) => {
        if (!file || !file.type.startsWith('image/')) return;
        const reader = new FileReader();
        reader.onload = (e) => {
            previewImg.src = e.target.result;
            previewImg.classList.remove('d-none');
            placeholder.classList.add('d-none');
        };
        reader.readAsDataURL(file);
    };

    input?.addEventListener('change', (e) => {
        if (e.target.files?.[0]) showPreview(e.target.files[0]);
    });

    ['dragover', 'dragenter'].forEach(evt => {
        dropZone?.addEventListener(evt, (e) => {
            e.preventDefault();
            dropZone.classList.add('border-primary');
        });
    });

    ['dragleave', 'drop'].forEach(evt => {
        dropZone?.addEventListener(evt, (e) => {
            e.preventDefault();
            dropZone.classList.remove('border-primary');
        });
    });

    dropZone?.addEventListener('drop', (e) => {
        const files = e.dataTransfer?.files;
        if (files?.length) {
            input.files = files;
            showPreview(files[0]);
        }
    });
});
</script>
@endpush
@endsection
