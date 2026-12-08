@php
    use App\Support\FormatHelper;
@endphp

<div class="print-only mb-4 pb-3 border-bottom border-dark">
    <div class="d-flex justify-content-between align-items-end">
        <div>
            <div class="fw-bold fs-5">SISTEM INFORMASI INVENTARIS BARANG KAMPUS / LAB</div>
            <div class="small text-muted">Universitas Pamulang — Laboratorium &amp; Sarana Prasarana</div>
            <div class="fw-bold mt-2 fs-6">{{ $reportTitle }}</div>
        </div>
        <div class="text-end small">
            <div>Dicetak: {{ FormatHelper::tanggalWaktu(now()) }}</div>
            <div>Petugas: {{ auth()->user()?->name ?? '-' }}</div>
        </div>
    </div>
</div>
