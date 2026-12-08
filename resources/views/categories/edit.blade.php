@extends('layouts.app')

@section('title', 'Ubah Kategori')

@section('content')
<div class="mb-3">
    <a href="{{ route('categories.index') }}" class="btn btn-light border btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="mb-4">
    <h1 class="h3 fw-bold mb-1">Ubah Kategori</h1>
    <p class="text-muted mb-0">Perbarui kode, nama, deskripsi, atau status aktif kategori</p>
</div>

<div class="card-clean p-4" style="max-width: 720px;">
    <form action="{{ route('categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-12 col-md-4">
                <label for="code" class="form-label fw-semibold small">
                    Kode Kategori <span class="text-danger">*</span>
                </label>
                <input type="text"
                       id="code"
                       name="code"
                       value="{{ old('code', $category->code) }}"
                       class="form-control text-uppercase @error('code') is-invalid @enderror"
                       maxlength="30"
                       required>
                @error('code')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-8">
                <label for="name" class="form-label fw-semibold small">
                    Nama Kategori <span class="text-danger">*</span>
                </label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name', $category->name) }}"
                       class="form-control @error('name') is-invalid @enderror"
                       maxlength="100"
                       required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="description" class="form-label fw-semibold small">Deskripsi</label>
                <textarea id="description"
                          name="description"
                          rows="3"
                          class="form-control @error('description') is-invalid @enderror">{{ old('description', $category->description) }}</textarea>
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
                           {{ old('is_active', $category->is_active ? '1' : '0') == '1' ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold small" for="is_active">
                        Kategori Aktif
                    </label>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <a href="{{ route('categories.index') }}" class="btn btn-light border">Batal</a>
            <button type="submit" class="btn btn-primary fw-semibold">
                <i class="bi bi-save me-1"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
