@php
    $exportParams = array_merge(['type' => $reportType], request()->query());
@endphp

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 no-print">
    <div>
        <h1 class="h3 fw-bold mb-1">Laporan Inventaris</h1>
        <p class="text-muted mb-0">{{ $subtitle ?? 'Rekapitulasi data inventaris, mutasi, peminjaman, dan keterlambatan' }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('reports.export', $exportParams) }}" class="btn btn-outline-success fw-semibold">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i> Ekspor CSV
        </a>
        <button type="button" onclick="window.print()" class="btn btn-primary fw-semibold">
            <i class="bi bi-printer me-1"></i> Cetak Laporan
        </button>
    </div>
</div>

<div class="card-clean p-2 mb-4 no-print">
    <ul class="nav nav-pills flex-nowrap overflow-auto gap-1">
        <li class="nav-item">
            <a class="nav-link text-nowrap {{ request()->routeIs('reports.index') ? 'active' : 'text-dark' }}"
               href="{{ route('reports.index') }}">
                <i class="bi bi-box-seam me-1"></i> Daftar Inventaris
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-nowrap {{ request()->routeIs('reports.by-location') ? 'active' : 'text-dark' }}"
               href="{{ route('reports.by-location') }}">
                <i class="bi bi-geo-alt me-1"></i> Per Lokasi
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-nowrap {{ request()->routeIs('reports.by-category') ? 'active' : 'text-dark' }}"
               href="{{ route('reports.by-category') }}">
                <i class="bi bi-collection me-1"></i> Per Kategori
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-nowrap {{ request()->routeIs('reports.condition') ? 'active' : 'text-dark' }}"
               href="{{ route('reports.condition') }}">
                <i class="bi bi-heart-pulse me-1"></i> Kondisi Barang
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-nowrap {{ request()->routeIs('reports.mutations') ? 'active' : 'text-dark' }}"
               href="{{ route('reports.mutations') }}">
                <i class="bi bi-arrow-left-right me-1"></i> Riwayat Mutasi
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-nowrap {{ request()->routeIs('reports.loans') ? 'active' : 'text-dark' }}"
               href="{{ route('reports.loans') }}">
                <i class="bi bi-clipboard-check me-1"></i> Peminjaman
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-nowrap {{ request()->routeIs('reports.overdue') ? 'active' : 'text-dark' }}"
               href="{{ route('reports.overdue') }}">
                <i class="bi bi-exclamation-triangle me-1"></i> Keterlambatan
            </a>
        </li>
    </ul>
</div>
