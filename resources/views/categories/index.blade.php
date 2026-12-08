@extends('layouts.app')

@section('title', 'Kategori Barang')

@section('content')
@php
    $isAdmin = auth()->user()?->isAdmin() ?? false;
@endphp

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Kategori Barang</h1>
        <p class="text-muted mb-0">Kelola pengelompokan jenis barang inventaris kampus/lab</p>
    </div>
    @if ($isAdmin)
        <a href="{{ route('categories.create') }}" class="btn btn-primary fw-semibold">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
        </a>
    @endif
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="stat-card stat-card-blue d-flex align-items-center gap-3">
            <div class="stat-icon stat-icon-blue"><i class="bi bi-collection-fill"></i></div>
            <div>
                <div class="fs-4 fw-bold lh-sm">{{ $totalCategories }}</div>
                <div class="small text-muted">Total Kategori</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="stat-card stat-card-green d-flex align-items-center gap-3">
            <div class="stat-icon stat-icon-green"><i class="bi bi-check-circle-fill"></i></div>
            <div>
                <div class="fs-4 fw-bold lh-sm">{{ $activeCategories }}</div>
                <div class="small text-muted">Kategori Aktif</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="stat-card stat-card-amber d-flex align-items-center gap-3">
            <div class="stat-icon stat-icon-amber"><i class="bi bi-pause-circle-fill"></i></div>
            <div>
                <div class="fs-4 fw-bold lh-sm">{{ $inactiveCategories }}</div>
                <div class="small text-muted">Kategori Nonaktif</div>
            </div>
        </div>
    </div>
</div>

<div class="card-clean p-4">
    <form method="GET" action="{{ route('categories.index') }}" class="row g-2 mb-4">
        <div class="col-12 col-md-6">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       class="form-control"
                       placeholder="Cari kode atau nama kategori...">
            </div>
        </div>
        <div class="col-12 col-md-3">
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>
        <div class="col-12 col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-grow-1">Filter</button>
            <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-clean align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Kode</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th class="text-center">Jumlah Barang</th>
                    <th>Status</th>
                    @if ($isAdmin)
                        <th class="text-end" style="width: 140px;">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $index => $category)
                    <tr>
                        <td>{{ $categories->firstItem() + $index }}</td>
                        <td><span class="badge bg-light text-dark border fw-semibold">{{ $category->code }}</span></td>
                        <td class="fw-semibold">{{ $category->name }}</td>
                        <td class="text-muted small">{{ \Illuminate\Support\Str::limit($category->description ?: '-', 65) }}</td>
                        <td class="text-center">
                            <span class="badge rounded-pill badge-soft-primary">{{ $category->items_count }}</span>
                        </td>
                        <td>
                            <span class="badge rounded-pill {{ $category->is_active ? 'badge-soft-success' : 'badge-soft-secondary' }}">
                                {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        @if ($isAdmin)
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('categories.edit', $category) }}"
                                       class="btn btn-outline-primary btn-action-icon"
                                       title="Ubah Kategori">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('categories.toggle-status', $category) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah Anda yakin ingin {{ $category->is_active ? 'menonaktifkan' : 'mengaktifkan' }} kategori {{ $category->name }}?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="btn {{ $category->is_active ? 'btn-outline-danger' : 'btn-outline-success' }} btn-action-icon"
                                                title="{{ $category->is_active ? 'Nonaktifkan Kategori' : 'Aktifkan Kategori' }}">
                                            <i class="bi {{ $category->is_active ? 'bi-slash-circle' : 'bi-check-circle' }}"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $isAdmin ? 7 : 6 }}" class="text-center text-muted py-4">
                            Tidak ada data kategori yang sesuai pencarian.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($categories->hasPages())
        <div class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="small text-muted">
                Menampilkan {{ $categories->firstItem() }}–{{ $categories->lastItem() }} dari {{ $categories->total() }} kategori
            </div>
            <div>{{ $categories->links() }}</div>
        </div>
    @endif
</div>
@endsection
