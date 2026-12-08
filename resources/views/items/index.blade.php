@extends('layouts.app')

@section('title', 'Data Barang')

@section('content')
@php
    use App\Models\Item;
    $isAdmin = auth()->user()?->isAdmin() ?? false;
@endphp

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Data Barang</h1>
        <p class="text-muted mb-0">Kelola data barang inventaris kampus dan laboratorium dengan mudah</p>
    </div>
    <a href="{{ route('items.create') }}" class="btn btn-primary fw-semibold px-3">
        <i class="bi bi-plus-lg me-1"></i> Tambah Barang
    </a>
</div>

{{-- Kartu Ringkasan --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card stat-card-blue h-100 d-flex align-items-center gap-3">
            <div class="stat-icon stat-icon-blue">
                <i class="bi bi-box-seam-fill"></i>
            </div>
            <div>
                <div class="fs-4 fw-bold lh-sm">{{ number_format($totalItems, 0, ',', '.') }}</div>
                <div class="small text-muted">Total Barang</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card stat-card-green h-100 d-flex align-items-center gap-3">
            <div class="stat-icon stat-icon-green">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <div>
                <div class="fs-4 fw-bold lh-sm">{{ number_format($availableItems, 0, ',', '.') }}</div>
                <div class="small text-muted">Barang Tersedia</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card stat-card-amber h-100 d-flex align-items-center gap-3">
            <div class="stat-icon stat-icon-amber">
                <i class="bi bi-wrench-adjustable"></i>
            </div>
            <div>
                <div class="fs-4 fw-bold lh-sm">{{ number_format($maintenanceItems, 0, ',', '.') }}</div>
                <div class="small text-muted">Dalam Perawatan</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card stat-card-red h-100 d-flex align-items-center gap-3">
            <div class="stat-icon stat-icon-red">
                <i class="bi bi-exclamation-circle-fill"></i>
            </div>
            <div>
                <div class="fs-4 fw-bold lh-sm">{{ number_format($damagedItems, 0, ',', '.') }}</div>
                <div class="small text-muted">Rusak</div>
            </div>
        </div>
    </div>
</div>

<div class="card-clean p-4">
    {{-- Bar Pencarian & Filter --}}
    <form method="GET" action="{{ route('items.index') }}" class="row g-2 mb-4">
        <div class="col-12 col-lg-4">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       class="form-control"
                       placeholder="Cari nama barang, kode, merek, atau nomor seri...">
            </div>
        </div>
        <div class="col-6 col-md-3 col-lg-2">
            <select name="category_id" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ (string) $categoryId === (string) $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-3 col-lg-2">
            <select name="location_id" class="form-select">
                <option value="">Semua Lokasi</option>
                @foreach ($locations as $location)
                    <option value="{{ $location->id }}" {{ (string) $locationId === (string) $location->id ? 'selected' : '' }}>
                        {{ $location->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-3 col-lg-2">
            <select name="condition" class="form-select">
                <option value="">Semua Kondisi</option>
                @foreach (Item::conditionOptions() as $key => $label)
                    <option value="{{ $key }}" {{ $condition === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-3 col-lg-2">
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                <option value="available" {{ $status === 'available' ? 'selected' : '' }}>Tersedia</option>
                <option value="borrowed" {{ $status === 'borrowed' ? 'selected' : '' }}>Dipinjam</option>
                <option value="maintenance" {{ $status === 'maintenance' ? 'selected' : '' }}>Dalam Perbaikan</option>
                <option value="lost" {{ $status === 'lost' ? 'selected' : '' }}>Hilang</option>
                <option value="disposed" {{ $status === 'disposed' ? 'selected' : '' }}>Dihapuskan</option>
            </select>
        </div>
        <div class="col-12 d-flex justify-content-end gap-2 mt-2">
            <a href="{{ route('items.index') }}" class="btn btn-light border btn-sm px-3">
                <i class="bi bi-arrow-clockwise me-1"></i> Refresh
            </a>
            <button type="submit" class="btn btn-primary btn-sm px-3 fw-semibold">
                <i class="bi bi-funnel me-1"></i> Terapkan Filter
            </button>
        </div>
    </form>

    {{-- Tabel Barang --}}
    <div class="table-responsive">
        <table class="table table-clean align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 55px;">No</th>
                    <th>Kode Inventaris</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Kondisi</th>
                    <th>Status</th>
                    <th class="text-end" style="width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $index => $item)
                    @php
                        $conditionBadge = match ($item->condition) {
                            Item::CONDITION_GOOD => 'badge-soft-success',
                            Item::CONDITION_MINOR_DAMAGE => 'badge-soft-warning',
                            Item::CONDITION_MAJOR_DAMAGE => 'badge-soft-danger',
                            default => 'badge-soft-secondary',
                        };

                        $isBorrowed = $item->isCurrentlyBorrowed();
                        $statusLabel = $item->effectiveStatusLabel();
                        $statusBadge = match (true) {
                            $isBorrowed => 'badge-soft-purple',
                            $item->operational_status === Item::STATUS_AVAILABLE => 'badge-soft-primary',
                            $item->operational_status === Item::STATUS_MAINTENANCE => 'badge-soft-warning',
                            $item->operational_status === Item::STATUS_LOST => 'badge-soft-danger',
                            default => 'badge-soft-secondary',
                        };
                    @endphp
                    <tr>
                        <td>{{ $items->firstItem() + $index }}</td>
                        <td class="fw-semibold text-nowrap">{{ $item->item_code }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if ($item->image_path)
                                    <img src="{{ asset('storage/' . $item->image_path) }}"
                                         alt="{{ $item->name }}"
                                         class="rounded border object-fit-cover"
                                         style="width: 36px; height: 36px;">
                                @endif
                                <div>
                                    <div class="fw-semibold">{{ $item->name }}</div>
                                    @if ($item->brand || $item->model)
                                        <div class="text-muted small">{{ trim(($item->brand ?? '') . ' ' . ($item->model ?? '')) }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>{{ $item->category?->name ?? '-' }}</td>
                        <td>{{ $item->currentLocation?->name ?? '-' }}</td>
                        <td>
                            <span class="badge rounded-pill {{ $conditionBadge }}">{{ $item->conditionLabel() }}</span>
                        </td>
                        <td>
                            <span class="badge rounded-pill {{ $statusBadge }}">{{ $statusLabel }}</span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('items.show', $item) }}"
                                   class="btn btn-outline-primary btn-action-icon"
                                   title="Lihat Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('items.edit', $item) }}"
                                   class="btn btn-outline-primary btn-action-icon"
                                   title="Ubah Barang">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if ($isAdmin && $item->operational_status !== Item::STATUS_DISPOSED && ! $isBorrowed)
                                    <form action="{{ route('items.dispose', $item) }}"
                                          method="POST"
                                          onsubmit="return confirm('Tandai barang {{ $item->name }} ({{ $item->item_code }}) sebagai Dihapuskan dari operasional? Data historis tetap tersimpan.');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="btn btn-outline-danger btn-action-icon"
                                                title="Hapuskan dari Operasional">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            Belum ada data barang yang sesuai pencarian atau filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="small text-muted">
            @if ($items->total() > 0)
                Menampilkan {{ $items->firstItem() }}–{{ $items->lastItem() }} dari {{ $items->total() }} data
            @else
                Menampilkan 0 data
            @endif
        </div>
        @if ($items->hasPages())
            <div>{{ $items->links() }}</div>
        @endif
    </div>
</div>
@endsection
