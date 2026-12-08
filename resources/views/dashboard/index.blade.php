@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
@php
    use App\Models\Item;
    use App\Support\FormatHelper;
@endphp

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Dashboard</h1>
        <p class="text-muted mb-0">Selamat datang di Sistem Informasi Inventaris Barang</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        @if (Route::has('reports.index'))
            <a href="{{ route('reports.index') }}" class="btn btn-outline-primary btn-sm fw-semibold">
                <i class="bi bi-file-earmark-bar-graph me-1"></i> Buka Laporan
            </a>
        @endif
        <div class="bg-white border rounded-3 px-3 py-2 small text-secondary d-flex align-items-center gap-2 shadow-sm">
            <i class="bi bi-calendar3 text-primary"></i>
            <span>{{ FormatHelper::tanggal(now(), true) }}</span>
        </div>
    </div>
</div>

{{-- Kartu Ringkasan KPI --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card stat-card-blue h-100 d-flex align-items-center gap-3">
            <div class="stat-icon stat-icon-blue">
                <i class="bi bi-box-seam-fill"></i>
            </div>
            <div>
                <div class="small text-muted fw-medium">Total Barang</div>
                <div class="fs-3 fw-bold lh-sm">{{ number_format($totalItems, 0, ',', '.') }}</div>
                <div class="small text-success mt-1">
                    <i class="bi bi-check-circle me-1"></i>{{ number_format($availableItems, 0, ',', '.') }} tersedia
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card stat-card-green h-100 d-flex align-items-center gap-3">
            <div class="stat-icon stat-icon-green">
                <i class="bi bi-arrow-left-right"></i>
            </div>
            <div>
                <div class="small text-muted fw-medium">Barang Dipinjam</div>
                <div class="fs-3 fw-bold lh-sm">{{ number_format($borrowedItems, 0, ',', '.') }}</div>
                <div class="small text-muted mt-1">
                    {{ number_format($activeLoans, 0, ',', '.') }} transaksi aktif
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card stat-card-amber h-100 d-flex align-items-center gap-3">
            <div class="stat-icon stat-icon-amber">
                <i class="bi bi-clock-history"></i>
            </div>
            <div>
                <div class="small text-muted fw-medium">Peminjaman Terlambat</div>
                <div class="fs-3 fw-bold lh-sm">{{ number_format($overdueLoansCount, 0, ',', '.') }}</div>
                <div class="small text-warning-emphasis mt-1">
                    {{ number_format($maintenanceItems, 0, ',', '.') }} dalam perbaikan
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card stat-card-purple h-100 d-flex align-items-center gap-3">
            <div class="stat-icon stat-icon-purple">
                <i class="bi bi-geo-alt-fill"></i>
            </div>
            <div>
                <div class="small text-muted fw-medium">Lokasi Aktif</div>
                <div class="fs-3 fw-bold lh-sm">{{ number_format($activeLocations, 0, ',', '.') }}</div>
                <div class="small text-danger mt-1">
                    {{ number_format($lostItems, 0, ',', '.') }} barang hilang
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Grafik Ringkasan Inventaris & Aktivitas Terbaru --}}
<div class="row g-4 mb-4">
    <div class="col-12 col-lg-7">
        <div class="card-clean p-4 h-100 d-flex flex-column">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <div>
                    <h2 class="h6 fw-bold mb-0">Ringkasan Inventaris per Kategori</h2>
                    <div class="small text-muted">Perbandingan total unit dan unit yang sedang dipinjam</div>
                </div>
                <a href="{{ route('items.index') }}" class="small text-decoration-none fw-semibold">
                    Data Barang <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="flex-grow-1 position-relative" style="min-height: 270px;">
                <canvas id="inventoryCategoryChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="card-clean p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h2 class="h6 fw-bold mb-0">Transaksi Terbaru</h2>
                <a href="{{ route('loans.index') }}" class="small text-decoration-none fw-semibold">
                    Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            @if ($recentActivities->isEmpty())
                <div class="text-center text-muted py-5 small">
                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                    Belum ada aktivitas inventaris tercatat.
                </div>
            @else
                <div class="list-group list-group-flush">
                    @foreach ($recentActivities as $activity)
                        @php
                            $iconClass = match ($activity['tone']) {
                                'green' => 'stat-icon-green',
                                'purple' => 'stat-icon-purple',
                                'amber' => 'stat-icon-amber',
                                default => 'stat-icon-blue',
                            };
                        @endphp
                        <a href="{{ $activity['url'] }}"
                           class="list-group-item list-group-item-action px-0 py-2 border-light d-flex align-items-start gap-3">
                            <span class="stat-icon {{ $iconClass }}" style="width: 36px; height: 36px; font-size: 0.95rem;">
                                <i class="bi {{ $activity['icon'] }}"></i>
                            </span>
                            <div class="flex-grow-1 min-width-0">
                                <div class="d-flex justify-content-between align-items-baseline gap-2">
                                    <span class="fw-semibold small text-dark">{{ $activity['title'] }}</span>
                                    <span class="text-muted text-nowrap" style="font-size: 0.72rem;">
                                        {{ $activity['time']->diffForHumans() }}
                                    </span>
                                </div>
                                <div class="text-muted text-truncate" style="font-size: 0.8rem;">
                                    {{ $activity['description'] }}
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Komposisi Kondisi & Barang Perlu Perhatian --}}
<div class="row g-4 mb-4">
    <div class="col-12 col-lg-5">
        <div class="card-clean p-4 h-100">
            <h2 class="h6 fw-bold mb-3">Komposisi Kondisi &amp; Status Barang</h2>
            <div class="row align-items-center g-3">
                <div class="col-12 col-sm-6">
                    <div style="height: 190px;">
                        <canvas id="conditionChart"></canvas>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="d-grid gap-2 small">
                        <div class="d-flex justify-content-between border rounded-3 px-3 py-2 bg-light">
                            <span><i class="bi bi-circle-fill text-success me-2"></i>Kondisi Baik</span>
                            <strong>{{ $goodItems }}</strong>
                        </div>
                        <div class="d-flex justify-content-between border rounded-3 px-3 py-2 bg-light">
                            <span><i class="bi bi-circle-fill text-warning me-2"></i>Rusak Ringan</span>
                            <strong>{{ $minorDamageItems }}</strong>
                        </div>
                        <div class="d-flex justify-content-between border rounded-3 px-3 py-2 bg-light">
                            <span><i class="bi bi-circle-fill text-danger me-2"></i>Rusak Berat</span>
                            <strong>{{ $majorDamageItems }}</strong>
                        </div>
                        <div class="d-flex justify-content-between border rounded-3 px-3 py-2 bg-light">
                            <span><i class="bi bi-archive text-secondary me-2"></i>Dihapuskan</span>
                            <strong>{{ $disposedItems }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-7">
        <div class="card-clean p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h2 class="h6 fw-bold mb-0">Barang Rusak / Dalam Perbaikan</h2>
                <a href="{{ route('items.index', ['status' => 'maintenance']) }}" class="small text-decoration-none fw-semibold">
                    Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-clean align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Lokasi</th>
                            <th>Kondisi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($attentionItems as $item)
                            <tr>
                                <td class="fw-semibold small text-nowrap">
                                    <a href="{{ route('items.show', $item) }}" class="text-decoration-none">
                                        {{ $item->item_code }}
                                    </a>
                                </td>
                                <td class="small">{{ $item->name }}</td>
                                <td class="small">{{ $item->currentLocation?->name ?? '-' }}</td>
                                <td>
                                    <span class="badge rounded-pill {{ $item->condition === Item::CONDITION_MAJOR_DAMAGE ? 'badge-soft-danger' : 'badge-soft-warning' }}">
                                        {{ $item->conditionLabel() }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge rounded-pill badge-soft-secondary">{{ $item->effectiveStatusLabel() }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4 small">
                                    Semua barang dalam kondisi baik dan siap digunakan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Peminjaman Terlambat --}}
<div class="card-clean p-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div class="d-flex align-items-center gap-2">
            <span class="text-danger fs-5"><i class="bi bi-exclamation-triangle-fill"></i></span>
            <h2 class="h6 fw-bold mb-0">Peminjaman Terlambat</h2>
        </div>
        <a href="{{ route('loans.index', ['status' => 'overdue']) }}" class="small text-decoration-none fw-semibold">
            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-clean align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Kode Pinjam</th>
                    <th>Nama Peminjam</th>
                    <th>Barang Belum Kembali</th>
                    <th>Tanggal Pinjam</th>
                    <th>Batas Pengembalian</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($overdueLoans as $index => $loan)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-semibold">
                            <a href="{{ route('loans.show', $loan) }}" class="text-decoration-none">
                                {{ $loan->loan_code }}
                            </a>
                        </td>
                        <td>{{ $loan->borrower_name }}</td>
                        <td>
                            {{ $loan->loanItems->whereNull('returned_at')->map(fn ($li) => $li->item?->name)->filter()->implode(', ') }}
                        </td>
                        <td>{{ FormatHelper::tanggal($loan->loan_date) }}</td>
                        <td class="text-danger fw-semibold">{{ FormatHelper::tanggal($loan->due_date) }}</td>
                        <td>
                            <span class="badge rounded-pill badge-soft-danger">Terlambat</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Tidak ada peminjaman yang terlambat saat ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (!window.Chart) return;

    const categoryCanvas = document.getElementById('inventoryCategoryChart');
    const categoryData = @json($categoryChartData);

    if (categoryCanvas && categoryData.labels.length > 0) {
        new window.Chart(categoryCanvas, {
            type: 'bar',
            data: {
                labels: categoryData.labels,
                datasets: [
                    {
                        label: 'Total Barang',
                        data: categoryData.totals,
                        backgroundColor: '#2563eb',
                        borderRadius: 6,
                        barPercentage: 0.72,
                    },
                    {
                        label: 'Sedang Dipinjam',
                        data: categoryData.borrowed,
                        backgroundColor: '#93c5fd',
                        borderRadius: 6,
                        barPercentage: 0.72,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { usePointStyle: true, padding: 16 }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        grid: { color: '#eef2f6' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }

    const conditionCanvas = document.getElementById('conditionChart');
    const conditionData = @json($conditionChartData);

    if (conditionCanvas) {
        new window.Chart(conditionCanvas, {
            type: 'doughnut',
            data: {
                labels: conditionData.labels,
                datasets: [{
                    data: conditionData.counts,
                    backgroundColor: ['#16a34a', '#f59e0b', '#dc2626'],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '64%',
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }
});
</script>
@endpush
@endsection
