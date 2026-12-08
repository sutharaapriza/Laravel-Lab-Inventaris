@extends('layouts.app')

@section('title', 'Tambah Lokasi')

@section('content')
<div class="mb-3">
    <a href="{{ route('locations.index') }}" class="btn btn-light border btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="mb-4">
    <h1 class="h3 fw-bold mb-1">Tambah Lokasi</h1>
    <p class="text-muted mb-0">Daftarkan laboratorium, ruangan, atau gudang penyimpanan baru</p>
</div>

<div class="card-clean p-4" style="max-width: 760px;">
    <form action="{{ route('locations.store') }}" method="POST">
        @csrf

        <div class="row g-3">
            <div class="col-12 col-md-4">
                <label for="code" class="form-label fw-semibold small">
                    Kode Lokasi <span class="text-danger">*</span>
                </label>
                <input type="text"
                       id="code"
                       name="code"
                       value="{{ old('code') }}"
                       class="form-control text-uppercase @error('code') is-invalid @enderror"
                       placeholder="Contoh: LAB-04"
                       maxlength="30"
                       required>
                @error('code')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-8">
                <label for="name" class="form-label fw-semibold small">
                    Nama Lokasi / Ruangan <span class="text-danger">*</span>
                </label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name') }}"
                       class="form-control @error('name') is-invalid @enderror"
                       placeholder="Contoh: Lab Multimedia"
                       maxlength="120"
                       required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="building" class="form-label fw-semibold small">Nama Gedung</label>
                <input type="text"
                       id="building"
                       name="building"
                       value="{{ old('building') }}"
                       class="form-control @error('building') is-invalid @enderror"
                       placeholder="Contoh: Gedung A"
                       maxlength="100">
                @error('building')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="room" class="form-label fw-semibold small">Nomor / Kode Ruangan</label>
                <input type="text"
                       id="room"
                       name="room"
                       value="{{ old('room') }}"
                       class="form-control @error('room') is-invalid @enderror"
                       placeholder="Contoh: A-304"
                       maxlength="50">
                @error('room')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="description" class="form-label fw-semibold small">Keterangan Lokasi</label>
                <textarea id="description"
                          name="description"
                          rows="3"
                          class="form-control @error('description') is-invalid @enderror"
                          placeholder="Keterangan tambahan lokasi (opsional)...">{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <div class="form-check form-switch">
                    <input type="hidden" name="is_active" value="0">
                    <input class="form-check-input"
                           type="checkbox"
                           id="is_active"
                           name="is_active"
                           value="1"
                           {{ old('is_active', '1') == '1' ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold small" for="is_active">
                        Lokasi Aktif (dapat dipilih untuk barang baru dan mutasi)
                    </label>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <a href="{{ route('locations.index') }}" class="btn btn-light border">Batal</a>
            <button type="submit" class="btn btn-primary fw-semibold">
                <i class="bi bi-save me-1"></i> Simpan Lokasi
            </button>
        </div>
    </form>
</div>
@endsection
