@extends('layouts.app')

@section('content')

@include('components.notifikasi')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    /* ================================
       TOKEN WARNA & PENGATURAN UTAMA
    ================================= */

    .halaman-permintaan {
        --hijau: #14804a;
        --hijau-tua: #0b3d2c;
        --hijau-hover: #0f6a3d;
        --mint: #e9f7ef;
        --mint-tipis: #f4faf6;
        --tinta: #14241b;
        --abu: #66756c;
        --garis: #e2ebe5;
        --kertas: #f8fbf9;

        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
        color: var(--tinta);
        animation: masukHalaman .45s ease;
    }

    .halaman-permintaan .form-control,
    .halaman-permintaan .form-select,
    .halaman-permintaan .btn {
        font-family: inherit;
    }

    @keyframes masukHalaman {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* ================================
       HEADER HALAMAN
    ================================= */

    .halaman-permintaan > div.mb-4:not(.card) {
        position: relative;
        overflow: hidden;
        padding: 28px 32px;
        border-radius: 22px;
        background:
            radial-gradient(circle at 92% 8%, rgba(182,240,156,.28), transparent 38%),
            linear-gradient(125deg, #0b3d2c 0%, #0f5a3c 55%, #14804a 100%);
        box-shadow: 0 14px 34px rgba(11,61,44,.22);
    }

    .halaman-permintaan > div.mb-4:not(.card)::before {
        content: "";
        position: absolute;
        width: 260px;
        height: 260px;
        right: -60px;
        bottom: -150px;
        border: 1px solid rgba(255,255,255,.16);
        border-radius: 50%;
        pointer-events: none;
    }

    .halaman-permintaan > div.mb-4:not(.card)::after {
        content: "";
        position: absolute;
        width: 150px;
        height: 150px;
        right: 20px;
        bottom: -90px;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 50%;
        pointer-events: none;
    }

    .halaman-permintaan > div.mb-4:not(.card) h4 {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        margin-bottom: 10px !important;
        color: #fff;
        font-size: 25px;
        font-weight: 800 !important;
        letter-spacing: -.02em;
    }

    .halaman-permintaan > div.mb-4:not(.card) h4 i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        margin-right: 14px !important;
        border-radius: 13px;
        background: rgba(255,255,255,.16);
        color: #fff !important;
        font-size: 20px;
    }

    .halaman-permintaan > div.mb-4:not(.card) small {
        position: relative;
        z-index: 1;
        display: block;
        color: rgba(255,255,255,.8) !important;
        font-size: 14px;
        line-height: 1.6;
    }

    /* ================================
       KARTU
    ================================= */

    .halaman-permintaan .card {
        overflow: hidden;
        border: 1px solid var(--garis) !important;
        border-radius: 20px;
        background: #fff;
        box-shadow:
            0 1px 2px rgba(20,70,45,.04),
            0 14px 36px rgba(20,70,45,.07) !important;
    }

    .halaman-permintaan .card-body {
        padding: 24px 26px;
    }

    .halaman-permintaan .card-header {
        display: flex;
        align-items: center;
        padding: 16px 26px !important;
        border-bottom: 1px solid var(--garis);
        background: var(--mint-tipis) !important;
    }

    .halaman-permintaan .card-header h6 {
        display: flex;
        align-items: center;
        color: var(--tinta);
        font-size: 15px;
        font-weight: 800 !important;
        letter-spacing: -.005em;
    }

    .halaman-permintaan .card-header h6 i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        margin-right: 12px !important;
        border-radius: 10px;
        background: var(--hijau);
        color: #fff !important;
        font-size: 15px;
        box-shadow: 0 5px 12px rgba(20,128,74,.28);
    }

    /* ================================
       FILTER
    ================================= */

    .halaman-permintaan .form-label {
        margin-bottom: 8px;
        color: var(--tinta);
        font-size: 13px;
        font-weight: 700 !important;
    }

    .halaman-permintaan .form-control,
    .halaman-permintaan .form-select {
        min-height: 46px;
        padding: 10px 15px;
        border: 1.5px solid var(--garis);
        border-radius: 12px;
        background-color: var(--kertas);
        color: var(--tinta);
        font-size: 14px;
        transition: border-color .2s ease, box-shadow .2s ease, background-color .2s ease;
    }

    .halaman-permintaan .form-control::placeholder {
        color: #a3aea7;
    }

    .halaman-permintaan .form-control:hover,
    .halaman-permintaan .form-select:hover {
        border-color: #b7d3c3;
    }

    .halaman-permintaan .form-control:focus,
    .halaman-permintaan .form-select:focus {
        border-color: var(--hijau);
        background-color: #fff;
        box-shadow: 0 0 0 4px rgba(20,128,74,.13);
        outline: 0;
    }

    .halaman-permintaan .btn {
        min-height: 46px;
        border-radius: 12px;
        font-size: 13.5px;
        font-weight: 700;
        transition: background-color .2s ease, border-color .2s ease, box-shadow .2s ease, transform .15s ease;
    }

    .halaman-permintaan .btn-success {
        border-color: var(--hijau);
        background: var(--hijau);
        color: #fff;
        box-shadow: 0 6px 16px rgba(20,128,74,.25);
    }

    .halaman-permintaan .btn-success:hover,
    .halaman-permintaan .btn-success:focus {
        border-color: var(--hijau-hover);
        background: var(--hijau-hover);
        color: #fff;
        box-shadow: 0 8px 20px rgba(20,128,74,.32);
    }

    .halaman-permintaan .btn:focus-visible {
        outline: 3px solid rgba(20,128,74,.35);
        outline-offset: 2px;
    }

    .halaman-permintaan .btn:active {
        transform: scale(.98);
    }

    /* ================================
       TABEL
    ================================= */

    .halaman-permintaan .table-responsive {
        border: 1px solid var(--garis);
        border-radius: 14px;
    }

    .halaman-permintaan .table {
        min-width: 720px;
        margin-bottom: 0;
        border-color: transparent;
    }

    .halaman-permintaan .table > :not(caption) > * > * {
        padding: 15px 18px;
        border-width: 0 0 1px 0;
        border-color: var(--garis);
        color: var(--tinta);
        font-size: 13.5px;
    }

    .halaman-permintaan .table > thead > tr > th {
        padding-top: 14px;
        padding-bottom: 14px;
        border-bottom: 1px solid var(--garis);
        background-color: var(--mint-tipis);
        box-shadow: none;
        color: var(--abu);
        font-size: 12.5px;
        font-weight: 700;
        white-space: nowrap;
    }

    .halaman-permintaan .table > tbody > tr:last-child > td {
        border-bottom: 0;
    }

    .halaman-permintaan .table-hover > tbody > tr:hover > * {
        --bs-table-bg-state: var(--mint-tipis);
        --bs-table-accent-bg: var(--mint-tipis);
        --bs-table-hover-bg: var(--mint-tipis);
        box-shadow: inset 0 0 0 9999px var(--mint-tipis);
        color: var(--tinta);
    }

    .halaman-permintaan .table td.fw-semibold {
        font-weight: 700 !important;
        font-variant-numeric: tabular-nums;
        letter-spacing: .01em;
    }

    /* ================================
       BADGE STATUS
    ================================= */

    .halaman-permintaan .badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 13px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 0;
        white-space: nowrap;
    }

    .halaman-permintaan .badge::before {
        content: "";
        flex: 0 0 auto;
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .halaman-permintaan .badge.bg-secondary {
        background-color: #eceff1 !important;
        color: #55636b !important;
    }

    .halaman-permintaan .badge.bg-success {
        background-color: #e3f6ea !important;
        color: #11703f !important;
    }

    .halaman-permintaan .badge.bg-danger {
        background-color: #fde8e8 !important;
        color: #b02a2a !important;
    }

    .halaman-permintaan .badge.bg-warning {
        background-color: #fff3d6 !important;
        color: #8a5a00 !important;
    }

    .halaman-permintaan .badge.bg-info {
        background-color: #def4fa !important;
        color: #0a6a80 !important;
    }

    .halaman-permintaan .badge.bg-primary {
        background-color: #e4eafd !important;
        color: #2f48b8 !important;
    }

    /* ================================
       KOSONG & PAGINASI
    ================================= */

    .halaman-permintaan td[colspan] {
        padding-top: 38px !important;
        padding-bottom: 38px !important;
        color: var(--abu);
    }

    .halaman-permintaan td[colspan] i {
        color: #b2c4b9 !important;
        font-size: 34px !important;
    }

    .halaman-permintaan .pagination {
        gap: 4px;
        margin-bottom: 0;
    }

    .halaman-permintaan .page-link {
        min-width: 38px;
        padding: 8px 12px;
        border: 1.5px solid var(--garis);
        border-radius: 10px !important;
        background: #fff;
        color: var(--hijau);
        font-size: 13px;
        font-weight: 600;
        text-align: center;
    }

    .halaman-permintaan .page-link:hover {
        border-color: #8fc4a5;
        background: var(--mint-tipis);
        color: var(--hijau-hover);
    }

    .halaman-permintaan .page-item.active .page-link {
        border-color: var(--hijau);
        background: var(--hijau);
        color: #fff;
    }

    .halaman-permintaan .page-item.disabled .page-link {
        background: var(--kertas);
        color: #a3aea7;
    }

    /* ================================
       RESPONSIF
    ================================= */

    @media (max-width: 768px) {
        .halaman-permintaan > div.mb-4:not(.card) {
            padding: 22px 22px;
            border-radius: 18px;
        }

        .halaman-permintaan > div.mb-4:not(.card) h4 {
            font-size: 21px;
        }

        .halaman-permintaan .card-body {
            padding: 18px 16px;
        }

        .halaman-permintaan .card-header {
            padding: 14px 16px !important;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            animation-duration: .01ms !important;
            transition-duration: .01ms !important;
        }
    }
</style>

<div class="container-fluid py-4 halaman-permintaan">

    {{-- HEADER --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1">
            <i class="bi bi-clipboard-check text-success me-2"></i>
            Daftar Permintaan Servis
        </h4>

        <small class="text-muted">
            Daftar seluruh pengajuan servis pelanggan.
        </small>
    </div>

    {{-- FILTER PENGAJUAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form method="GET" action="{{ route('pemeriksaan.index') }}">

                <div class="row g-3">

                    <div class="col-md-5">
                        <label class="form-label fw-semibold">
                            Cari Pengajuan
                        </label>

                        <input type="text"
                            name="cari"
                            class="form-control"
                            value="{{ request('cari') }}"
                            placeholder="Nomor servis, pelanggan, atau perangkat...">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            Status
                        </label>

                        <select name="status" class="form-select">

                            <option value="">Semua Status</option>

                            @foreach([
                                'menunggu_pemeriksaan' => 'Menunggu Pemeriksaan',
                                'diterima' => 'Diterima',
                                'ditolak' => 'Ditolak',
                                'menunggu_penjemputan' => 'Menunggu Penjemputan',
                                'menunggu_penerimaan' => 'Menunggu Penerimaan',
                                'dalam_diagnosis' => 'Dalam Diagnosis',
                                'menunggu_estimasi' => 'Menunggu Estimasi',
                                'menunggu_persetujuan' => 'Menunggu Persetujuan',
                                'menunggu_penugasan' => 'Menunggu Penugasan',
                                'dalam_pengerjaan' => 'Dalam Pengerjaan',
                                'menunggu_pembayaran' => 'Menunggu Pembayaran',
                                'siap_diambil' => 'Siap Diambil',
                                'selesai' => 'Selesai',
                                'dibatalkan' => 'Dibatalkan'
                            ] as $value => $label)

                                <option value="{{ $value }}"
                                    @selected(request('status') == $value)>
                                    {{ $label }}
                                </option>

                            @endforeach

                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-semibold">
                            Tanggal
                        </label>

                        <input type="date"
                            name="tanggal"
                            class="form-control"
                            value="{{ request('tanggal') }}">
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-search me-1"></i>
                            Filter
                        </button>
                    </div>

                </div>

            </form>

        </div>
    </div>

    {{-- TABEL DAFTAR PERMINTAAN --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-table text-success me-2"></i>
                Data Permintaan Servis
            </h6>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light text-center">
                        <tr>
                            <th>No.</th>
                            <th>No. Pengajuan</th>
                            <th>Pelanggan</th>
                            <th>Perangkat</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($pengajuan as $i => $item)

                            <tr>

                                <td class="text-center">
                                    {{ $pengajuan->firstItem() + $i }}
                                </td>

                                <td class="text-center fw-semibold">
                                    {{ $item->request_code }}
                                </td>

                                <td>
                                    {{ $item->nama_pelanggan ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->device_brand ?? '-' }}
                                    {{ $item->device_model ?? '' }}
                                </td>

                                <td class="text-center">
                                    {{ $item->submitted_at
                                        ? \Carbon\Carbon::parse($item->submitted_at)->format('d/m/Y')
                                        : '-' }}
                                </td>

                                <td class="text-center">
                                    @php
                                        $statusClass = [
                                            'menunggu_pemeriksaan' => 'secondary',
                                            'diterima' => 'success',
                                            'ditolak' => 'danger',
                                            'menunggu_penjemputan' => 'warning',
                                            'menunggu_penerimaan' => 'info',
                                            'dalam_diagnosis' => 'primary',
                                            'menunggu_estimasi' => 'warning',
                                            'menunggu_persetujuan' => 'info',
                                            'menunggu_penugasan' => 'primary',
                                            'dalam_pengerjaan' => 'primary',
                                            'menunggu_pembayaran' => 'warning',
                                            'siap_diambil' => 'success',
                                            'selesai' => 'success',
                                            'dibatalkan' => 'danger',
                                        ][$item->request_status] ?? 'secondary';
                                    @endphp

                                    <span class="badge bg-{{ $statusClass }}">
                                        {{ ucwords(str_replace('_', ' ', $item->request_status)) }}
                                    </span>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center py-4">

                                    <i class="bi bi-inbox fs-3 d-block mb-2 text-muted"></i>

                                    Belum ada pengajuan servis.

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            <div class="mt-3">
                {{ $pengajuan->links() }}
            </div>

        </div>
    </div>

</div>

@endsection
