@php
    use App\Support\FormatHelper;
@endphp

<div class="print-only mt-5 pt-4">
    <div class="row">
        <div class="col-7"></div>
        <div class="col-5 text-center small">
            <div>Tangerang Selatan, {{ FormatHelper::tanggalPanjang(now()) }}</div>
            <div class="mb-5">Petugas Inventaris / Laboran,</div>
            <div class="fw-bold text-decoration-underline mt-4">{{ auth()->user()?->name ?? '______________________' }}</div>
        </div>
    </div>
</div>
