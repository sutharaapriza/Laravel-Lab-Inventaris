@extends('layouts.app')

@section('title', 'Lokasi & Ruangan')

@section('content')
@php
    $isAdmin = auth()->user()?->isAdmin() ?? false;
@endphp

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Lokasi &amp; Ruangan</h1>
        <p class="text-muted mb-0">Daftar laboratorium, ruang kelas, dan tempat penyimpanan inventaris</p>
    </div>
    @if ($isAdmin)
        <a href="{{ route('locations.create') }}" class="btn btn-primary fw-semibold">
            <i class="bi bi-plus-lg me-1"></i> Tambah Lokasi
        </a>
    @endif
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="stat-card stat-card-purple d-flex align-items-center gap-3">
            <div class="stat-icon stat-icon-purple"><i class="bi bi-geo-alt-fill"></i></div>
            <div>
                <div class="fs-4 fw-bold lh-sm">{{ $totalLocations }}</div>
                <div class="small text-muted">Total Lokasi</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="stat-card stat-card-green d-flex align-items-center gap-3">
            <div class="stat-icon stat-icon-green"><i class="bi bi-check-circle-fill"></i></div>
            <div>
                <div class="fs-4 fw-bold lh-sm">{{ $activeLocations }}</div>
                <div class="small text-muted">Lokasi Aktif</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="stat-card stat-card-amber d-flex align-items-center gap-3">
            <div class="stat-icon stat-icon-amber"><i class="bi bi-pause-circle-fill"></i></div>
            <div>
                <div class="fs-4 fw-bold lh-sm">{{ $inactiveLocations }}</div>
                <div class="small text-muted">Lokasi Nonaktif</div>
            </div>
        </div>
    </div>
</div>

<div class="card-clean p-4">
    <form method="GET" action="{{ route('locations.index') }}" class="row g-2 mb-4">
        <div class="col-12 col-md-6">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       class="form-control"
                       placeholder="Cari kode, nama lokasi, gedung, atau ruangan...">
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
            <a href="{{ route('locations.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-clean align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Kode</th>
                    <th>Nama Lokasi</th>
                    <th>Gedung / Ruang</th>
                    <th class="text-center">Jumlah Barang</th>
                    <th>Status</th>
                    @if ($isAdmin)
                        <th class="text-end" style="width: 140px;">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($locations as $index => $location)
                    <tr>
                        <td>{{ $locations->firstItem() + $index }}</td>
                        <td><span class="badge bg-light text-dark border fw-semibold">{{ $location->code }}</span></td>
                        <td>
                            <div class="fw-semibold">{{ $location->name }}</div>
                            @if ($location->description)
                                <div class="text-muted small">{{ \Illuminate\Support\Str::limit($location->description, 55) }}</div>
                            @endif
                        </td>
                        <td class="text-muted small">
                            {{ collect([$location->building, $location->room])->filter()->implode(' — ') ?: '-' }}
                        </td>
                        <td class="text-center">
                            <span class="badge rounded-pill badge-soft-primary">{{ $location->items_count }}</span>
                        </td>
                        <td>
                            <span class="badge rounded-pill {{ $location->is_active ? 'badge-soft-success' : 'badge-soft-secondary' }}">
                                {{ $location->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        @if ($isAdmin)
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('locations.edit', $location) }}"
                                       class="btn btn-outline-primary btn-action-icon"
                                       title="Ubah Lokasi">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('locations.toggle-status', $location) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah Anda yakin ingin {{ $location->is_active ? 'menonaktifkan' : 'mengaktifkan' }} lokasi {{ $location->name }}?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="btn {{ $location->is_active ? 'btn-outline-danger' : 'btn-outline-success' }} btn-action-icon"
                                                title="{{ $location->is_active ? 'Nonaktifkan Lokasi' : 'Aktifkan Lokasi' }}">
                                            <i class="bi {{ $location->is_active ? 'bi-slash-circle' : 'bi-check-circle' }}"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $isAdmin ? 7 : 6 }}" class="text-center text-muted py-4">
                            Tidak ada data lokasi yang sesuai pencarian.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($locations->hasPages())
        <div class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="small text-muted">
                Menampilkan {{ $locations->firstItem() }}–{{ $locations->lastItem() }} dari {{ $locations->total() }} lokasi
            </div>
            <div>{{ $locations->links() }}</div>
        </div>
    @endif
</div>
@endsection
