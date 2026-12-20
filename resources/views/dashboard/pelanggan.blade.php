@extends('layouts.app')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    /* ================================
       TOKEN WARNA & PENGATURAN UTAMA
    ================================= */

    .pelanggan-dashboard {
        --hijau: #14804a;
        --hijau-tua: #0b3d2c;
        --hijau-hover: #0f6a3d;
        --mint: #e9f7ef;
        --mint-tipis: #f4faf6;
        --tinta: #14241b;
        --abu: #66756c;
        --garis: #e2ebe5;
        --kertas: #f8fbf9;

        padding: 6px 4px 28px;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
        color: var(--tinta);
        animation: masukHalaman .45s ease;
    }

    @keyframes masukHalaman {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* ================================
       JUDUL DASHBOARD
    ================================= */

    .dashboard-heading {
        position: relative;
        overflow: hidden;
        margin-bottom: 22px;
        padding: 30px 34px;
        border-radius: 22px;
        background:
            radial-gradient(circle at 92% 8%, rgba(182,240,156,.28), transparent 38%),
            linear-gradient(125deg, #0b3d2c 0%, #0f5a3c 55%, #14804a 100%);
        box-shadow: 0 14px 34px rgba(11,61,44,.22);
    }

    .dashboard-heading::before {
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

    .dashboard-heading::after {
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

    .dashboard-heading h2 {
        position: relative;
        z-index: 1;
        margin-bottom: 8px;
        color: #fff;
        font-size: 28px;
        font-weight: 800;
        letter-spacing: -.02em;
    }

    .dashboard-heading p {
        position: relative;
        z-index: 1;
        max-width: 560px;
        margin: 0;
        color: rgba(255,255,255,.82);
        font-size: 14.5px;
        line-height: 1.7;
    }

    .dashboard-heading p strong {
        color: #fff;
        font-weight: 800;
    }

    /* ================================
       KARTU RINGKASAN (WARNA BERBEDA)
    ================================= */

    .pelanggan-dashboard > .row.mb-4 > div:nth-child(1) { --acc: #14804a; --acc-soft: #e3f6ea; --acc-glow: rgba(20,128,74,.32); }
    .pelanggan-dashboard > .row.mb-4 > div:nth-child(2) { --acc: #2b6fdb; --acc-soft: #e6efff; --acc-glow: rgba(43,111,219,.32); }
    .pelanggan-dashboard > .row.mb-4 > div:nth-child(3) { --acc: #7c4dd1; --acc-soft: #efe8fd; --acc-glow: rgba(124,77,209,.32); }
    .pelanggan-dashboard > .row.mb-4 > div:nth-child(4) { --acc: #e07a14; --acc-soft: #fff0df; --acc-glow: rgba(224,122,20,.34); }

    .summary-card {
        position: relative;
        display: flex;
        align-items: center;
        gap: 16px;
        height: 100%;
        padding: 20px 20px;
        overflow: hidden;
        border: 1px solid var(--garis);
        border-radius: 20px;
        background: #fff;
        box-shadow:
            0 1px 2px rgba(20,70,45,.04),
            0 12px 30px rgba(20,70,45,.06);
        transition: box-shadow .25s ease, border-color .25s ease;
    }

    .summary-card::after {
        content: "";
        position: absolute;
        width: 110px;
        height: 110px;
        top: -55px;
        right: -40px;
        border-radius: 50%;
        background: var(--acc-soft);
        pointer-events: none;
    }

    .summary-card:hover {
        border-color: var(--acc);
        box-shadow: 0 14px 32px var(--acc-glow);
    }

    .pelanggan-dashboard .summary-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 54px;
        height: 54px;
        border-radius: 16px;
        background: var(--acc);
        color: #fff;
        font-size: 24px;
        box-shadow: 0 8px 18px var(--acc-glow);
    }

    .summary-card > div:last-child {
        position: relative;
        z-index: 1;
        min-width: 0;
    }

    .summary-card h6 {
        margin-bottom: 4px;
        color: var(--abu);
        font-size: 13px;
        font-weight: 600;
    }

    .summary-card h3 {
        margin: 0;
        color: var(--tinta);
        font-size: 29px;
        font-weight: 800;
        letter-spacing: -.02em;
    }

    /* ================================
       PANEL
    ================================= */

    .panel-card {
        height: 100%;
        padding: 24px;
        border: 1px solid var(--garis);
        border-radius: 20px;
        background: #fff;
        box-shadow:
            0 1px 2px rgba(20,70,45,.04),
            0 14px 36px rgba(20,70,45,.07);
    }

    .panel-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid var(--garis);
    }

    .panel-title h5 {
        display: flex;
        align-items: center;
        margin: 0;
        color: var(--tinta);
        font-size: 16px;
        font-weight: 800;
        letter-spacing: -.01em;
    }

    .panel-title h5 i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        width: 36px;
        height: 36px;
        margin-right: 12px !important;
        border-radius: 11px;
        background: var(--chip, var(--hijau));
        color: #fff;
        font-size: 16px;
        box-shadow: 0 6px 14px var(--chip-glow, rgba(20,128,74,.28));
    }

    /* warna ikon judul panel */
    .pelanggan-dashboard > .panel-card.mb-4 .panel-title h5 i { --chip: #2b6fdb; --chip-glow: rgba(43,111,219,.3); }
    .pelanggan-dashboard .col-xl-7 .panel-title h5 i          { --chip: #7c4dd1; --chip-glow: rgba(124,77,209,.3); }
    .pelanggan-dashboard .col-lg-5 .panel-title h5 i          { --chip: #e07a14; --chip-glow: rgba(224,122,20,.3); }

    .btn-see-all {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 999px;
        background: #e3f6ea;
        color: var(--hijau);
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        transition: background-color .2s ease, color .2s ease, box-shadow .2s ease;
    }

    .btn-see-all:hover {
        background: var(--hijau);
        color: #fff;
        text-decoration: none;
        box-shadow: 0 6px 14px rgba(20,128,74,.28);
    }

    /* ================================
       TABEL SERVIS TERBARU
    ================================= */

    .pelanggan-dashboard .table-responsive {
        border: 1px solid var(--garis);
        border-radius: 14px;
    }

    .pelanggan-dashboard .table-dashboard {
        margin-bottom: 0;
        border-color: transparent;
        font-size: 13.5px;
        vertical-align: middle;
    }

    .pelanggan-dashboard .table-dashboard.table-bordered > :not(caption) > * {
        border-width: 0;
    }

    .pelanggan-dashboard .table-dashboard > :not(caption) > * > * {
        padding: 14px 16px;
        border-width: 0 0 1px 0;
        border-color: var(--garis);
        background-color: transparent;
        box-shadow: none;
        color: var(--tinta);
    }

    .pelanggan-dashboard .table-dashboard thead th {
        background-color: var(--mint-tipis);
        color: var(--abu);
        font-size: 12.5px;
        font-weight: 700;
        white-space: nowrap;
    }

    .pelanggan-dashboard .table-dashboard tbody tr:last-child > * {
        border-bottom: 0;
    }

    .pelanggan-dashboard .table-dashboard tbody tr:hover > td {
        background-color: var(--mint-tipis);
    }

    .pelanggan-dashboard .table-dashboard tbody td:nth-child(2) {
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }

    /* badge status */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-badge::before {
        content: "";
        flex: 0 0 auto;
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .status-proses  { background: #fff3d6; color: #8a5a00; }
    .status-selesai { background: #e3f6ea; color: #11703f; }
    .status-menunggu { background: #e4eafd; color: #2f48b8; }

    .btn-detail {
        display: inline-flex;
        align-items: center;
        padding: 7px 14px;
        border: 0;
        border-radius: 10px;
        background: #e7ecff;
        color: #3b4fd8;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none;
        transition: background-color .2s ease, color .2s ease, box-shadow .2s ease;
    }

    .btn-detail:hover {
        background: #3b4fd8;
        color: #fff;
        box-shadow: 0 6px 14px rgba(59,79,216,.3);
    }

    .pelanggan-dashboard .table-dashboard td[colspan] {
        padding-top: 38px;
        padding-bottom: 38px;
        color: var(--abu) !important;
        line-height: 1.7;
    }

    .pelanggan-dashboard .table-dashboard td[colspan] i {
        color: #b2c4b9;
        font-size: 36px !important;
    }

    /* ================================
       LAYANAN KAMI (WARNA BERBEDA)
    ================================= */

    .pelanggan-dashboard .col-xl-7 .row > div:nth-child(1) { --acc: #2b6fdb; --acc-soft: #e6efff; --acc-glow: rgba(43,111,219,.32); }
    .pelanggan-dashboard .col-xl-7 .row > div:nth-child(2) { --acc: #14804a; --acc-soft: #e3f6ea; --acc-glow: rgba(20,128,74,.32); }
    .pelanggan-dashboard .col-xl-7 .row > div:nth-child(3) { --acc: #e07a14; --acc-soft: #fff0df; --acc-glow: rgba(224,122,20,.34); }

    .service-card {
        height: 100%;
        padding: 24px 16px;
        border: 1.5px solid var(--garis);
        border-radius: 18px;
        background: #fff;
        text-align: center;
        transition: border-color .2s ease, box-shadow .25s ease;
    }

    .service-card:hover {
        border-color: var(--acc);
        box-shadow: 0 14px 30px var(--acc-glow);
    }

    .pelanggan-dashboard .service-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 68px;
        height: 68px;
        margin-bottom: 16px;
        border-radius: 20px;
        background: var(--acc-soft);
        color: var(--acc) !important;
        font-size: 32px;
    }

    .service-card h6 {
        margin-bottom: 7px;
        color: var(--tinta);
        font-size: 15px;
        font-weight: 800;
    }

    .service-card p {
        min-height: 38px;
        margin-bottom: 16px;
        color: var(--abu);
        font-size: 12.5px;
        line-height: 1.55;
    }

    .btn-service {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 16px;
        border: 0;
        border-radius: 12px;
        background: var(--acc);
        color: #fff;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 6px 16px var(--acc-glow);
        transition: box-shadow .2s ease, filter .2s ease, transform .15s ease;
    }

    .btn-service:hover {
        color: #fff;
        filter: brightness(.92);
        box-shadow: 0 10px 22px var(--acc-glow);
    }

    .btn-service:active {
        transform: scale(.97);
    }

    /* ================================
       INFORMASI TOKO
    ================================= */

    .store-image {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 160px;
        border: 0;
        border-radius: 18px;
        background:
            radial-gradient(circle at 80% 15%, rgba(182,240,156,.3), transparent 45%),
            linear-gradient(145deg, #14804a, #0b3d2c);
        color: #fff;
        font-size: 70px;
        box-shadow: 0 12px 26px rgba(11,61,44,.25);
    }

    .store-info h5 {
        color: var(--tinta);
        font-size: 17px;
        font-weight: 800;
        letter-spacing: -.01em;
    }

    .store-info p {
        margin-bottom: 11px;
        color: var(--abu);
        font-size: 13px;
        line-height: 1.7;
    }

    .store-info i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        margin-right: 8px;
        border-radius: 8px;
        background: var(--ik-soft, var(--mint));
        color: var(--ik, var(--hijau));
        font-size: 12px;
        vertical-align: middle;
    }

    .store-info p:nth-of-type(2) i { --ik: #e0384f; --ik-soft: #fde6ea; }
    .store-info p:nth-of-type(3) i { --ik: #14804a; --ik-soft: #e3f6ea; }
    .store-info p:nth-of-type(4) i { --ik: #e0a114; --ik-soft: #fff3d6; }

    /* ================================
       RESPONSIF
    ================================= */

    @media (max-width: 991.98px) {
        .dashboard-heading {
            padding: 26px 26px;
        }

        .panel-card {
            padding: 20px;
        }
    }

    @media (max-width: 767.98px) {
        .pelanggan-dashboard {
            padding: 2px 0 22px;
        }

        .dashboard-heading {
            padding: 22px 20px;
            border-radius: 18px;
        }

        .dashboard-heading h2 {
            font-size: 22px;
        }

        .dashboard-heading p {
            font-size: 13px;
        }

        .panel-card {
            padding: 16px;
            border-radius: 18px;
        }

        .panel-title {
            margin-bottom: 16px;
            padding-bottom: 14px;
        }

        .panel-title h5 {
            font-size: 15px;
        }

        /* tabel berubah menjadi kartu per baris */
        .pelanggan-dashboard .table-responsive {
            overflow: visible;
            border: 0;
            border-radius: 0;
        }

        .pelanggan-dashboard .table-dashboard,
        .pelanggan-dashboard .table-dashboard tbody {
            display: block;
        }

        .pelanggan-dashboard .table-dashboard thead {
            display: none;
        }

        .pelanggan-dashboard .table-dashboard.table-bordered > tbody > tr {
            display: block;
            margin-bottom: 12px;
            padding: 4px 16px;
            border: 1.5px solid var(--garis) !important;
            border-radius: 16px;
            background: #fff;
        }

        .pelanggan-dashboard .table-dashboard tbody td {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 11px 0;
            border-bottom: 1px dashed var(--garis);
            text-align: right;
        }

        .pelanggan-dashboard .table-dashboard tbody tr:last-child > td {
            border-bottom: 1px dashed var(--garis);
        }

        .pelanggan-dashboard .table-dashboard tbody td:last-child {
            border-bottom: 0 !important;
        }

        .pelanggan-dashboard .table-dashboard tbody tr:hover > td {
            background-color: transparent;
        }

        .pelanggan-dashboard .table-dashboard td:not([colspan])::before {
            flex: 0 0 auto;
            color: var(--abu);
            font-size: 12px;
            font-weight: 600;
            text-align: left;
        }

        .pelanggan-dashboard .table-dashboard td:nth-child(1)::before { content: "No"; }
        .pelanggan-dashboard .table-dashboard td:nth-child(2)::before { content: "No. Servis"; }
        .pelanggan-dashboard .table-dashboard td:nth-child(3)::before { content: "Tanggal"; }
        .pelanggan-dashboard .table-dashboard td:nth-child(4)::before { content: "Perangkat"; }
        .pelanggan-dashboard .table-dashboard td:nth-child(5)::before { content: "Keluhan"; }
        .pelanggan-dashboard .table-dashboard td:nth-child(6)::before { content: "Status"; }
        .pelanggan-dashboard .table-dashboard td:nth-child(7)::before { content: "Aksi"; }

        .pelanggan-dashboard .table-dashboard td[colspan] {
            display: block;
            text-align: center;
            border-bottom: 0 !important;
        }

        .service-card {
            padding: 20px 16px;
        }
    }

    @media (max-width: 575.98px) {
        /* ringkasan menjadi 2 kolom di HP */
        .pelanggan-dashboard > .row.mb-4 > div {
            flex: 0 0 auto;
            width: 50%;
        }

        .summary-card {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
            padding: 16px;
        }

        .summary-card h3 {
            font-size: 25px;
        }

        .summary-card h6 {
            font-size: 12px;
        }

        .pelanggan-dashboard .summary-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            font-size: 21px;
        }

        .panel-title {
            flex-wrap: wrap;
        }

        /* informasi toko bertumpuk */
        .pelanggan-dashboard .row.align-items-center > [class*="col-"] {
            flex: 0 0 auto;
            width: 100%;
        }

        .store-image {
            min-height: 130px;
            font-size: 56px;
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


<div class="pelanggan-dashboard">

    {{-- JUDUL DASHBOARD --}}
    <div class="dashboard-heading">

        <h2>Dashboard Pelanggan</h2>

        <p>
            Selamat datang,
            <strong>{{ auth()->user()->name ?? 'Pelanggan' }}</strong>!
            Senang bisa membantu kebutuhan servis perangkat Anda.
        </p>

    </div>


    {{-- RINGKASAN SERVIS --}}
    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="summary-card">
                <div class="summary-icon icon-green">
                    <i class="bi bi-tools"></i>
                </div>
                <div>
                    <h6>Pengajuan Servis</h6>
                    <h3>{{ $totalPengajuan ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="summary-card">
                <div class="summary-icon icon-blue">
                    <i class="bi bi-layers"></i>
                </div>
                <div>
                    <h6>Servis Diproses</h6>
                    <h3>{{ $sedangDiproses ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="summary-card">
                <div class="summary-icon icon-green">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div>
                    <h6>Servis Selesai</h6>
                    <h3>{{ $selesai ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="summary-card">
                <div class="summary-icon icon-orange">
                    <i class="bi bi-truck"></i>
                </div>
                <div>
                    <h6>Menunggu Pengembalian</h6>
                    <h3>{{ $menungguPengembalian ?? 0 }}</h3>
                </div>
            </div>
        </div>

    </div>


    {{-- SERVIS TERBARU --}}
    <div class="panel-card mb-4">

        <div class="panel-title">
            <h5>
                <i class="bi bi-clock-history me-2"></i>
                Servis Terbaru
            </h5>

            <a href="{{ url('/servis-saya') }}" class="btn-see-all">
                Lihat Semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="table-responsive">

            <table class="table table-bordered table-dashboard">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>No. Servis</th>
                        <th>Tanggal</th>
                        <th>Perangkat</th>
                        <th>Keluhan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse(($servisTerbaru ?? []) as $index => $servis)

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                {{ $servis->nomor_servis ?? '-' }}
                            </td>

                            <td>
                                {{ !empty($servis->created_at)
                                    ? \Carbon\Carbon::parse($servis->created_at)->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td>
                                {{ $servis->jenis_perangkat ?? '-' }}
                            </td>

                            <td>
                                {{ $servis->keluhan ?? '-' }}
                            </td>

                            <td>

                                @php
                                    $status = strtolower($servis->status ?? '');
                                @endphp

                                @if($status == 'selesai')

                                    <span class="status-badge status-selesai">
                                        Selesai
                                    </span>

                                @elseif(str_contains($status, 'pengembalian'))

                                    <span class="status-badge status-menunggu">
                                        Menunggu Pengembalian
                                    </span>

                                @else

                                    <span class="status-badge status-proses">
                                        {{ $servis->status ?? 'Diproses' }}
                                    </span>

                                @endif

                            </td>

                            <td>
                                <a href="{{ url('/servis-saya') }}"
                                   class="btn-detail">
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Belum ada pengajuan servis.
                                <br>
                                Silakan ajukan servis perangkat Anda.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>


    {{-- LAYANAN DAN INFORMASI TOKO --}}

        <div class="row g-3">

            {{-- LAYANAN KAMI --}}
            <div class="col-xl-7">
                <div class="panel-card">

                    <div class="panel-title">
                        <h5>
                            <i class="bi bi-grid me-2"></i>
                            Layanan Kami
                        </h5>
                    </div>

                    <div class="row g-3">

                        {{-- SERVIS LAPTOP --}}
                        <div class="col-md-4 col-12">
                            <div class="service-card">

                                <div class="service-icon text-primary">
                                    <i class="bi bi-laptop"></i>
                                </div>

                                <h6>Servis Laptop</h6>
                                <p>Perbaikan dan perawatan laptop.</p>

                                <a href="{{ route('pengajuan.create') }}"
                                class="btn-service">
                                    <i class="bi bi-plus-circle me-1"></i>
                                    Ajukan Servis
                                </a>

                            </div>
                        </div>

                        {{-- SERVIS KOMPUTER --}}
                        <div class="col-md-4 col-12">
                            <div class="service-card">

                                <div class="service-icon text-success">
                                    <i class="bi bi-pc-display"></i>
                                </div>

                                <h6>Servis Komputer</h6>
                                <p>Perbaikan dan perawatan PC/desktop.</p>

                                <a href="{{ route('pengajuan.create') }}"
                                class="btn-service">
                                    <i class="bi bi-plus-circle me-1"></i>
                                    Ajukan Servis
                                </a>

                            </div>
                        </div>

                        {{-- SERVIS PRINTER --}}
                        <div class="col-md-4 col-12">
                            <div class="service-card">

                                <div class="service-icon text-warning">
                                    <i class="bi bi-printer"></i>
                                </div>

                                <h6>Servis Printer</h6>
                                <p>Perbaikan berbagai masalah printer.</p>

                                <a href="{{ route('pengajuan.create') }}"
                                class="btn-service">
                                    <i class="bi bi-plus-circle me-1"></i>
                                    Ajukan Servis
                                </a>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
     

        
{{-- INFORMASI TOKO --}}
    <div class="col-lg-5">

        <div class="panel-card">

            <div class="panel-title">
                <h5>
                    <i class="bi bi-shop me-2"></i>
                    Informasi Toko
                </h5>
            </div>

            <div class="row g-3 align-items-center">

                {{-- IKON TOKO --}}
                <div class="col-md-5 col-5">

                    <div class="store-image">
                        <i class="bi bi-pc-display-horizontal"></i>
                    </div>

                </div>

                {{-- DETAIL TOKO --}}
                <div class="col-md-7 col-7">

                    <div class="store-info">

                        <h5 class="fw-bold mb-2">
                            SIMSERVIKOM
                        </h5>

                        <p>
                            Layanan servis komputer, laptop,
                            dan printer.
                        </p>

                        {{-- ALAMAT TOKO --}}
                        <p>
                            <i class="bi bi-geo-alt-fill"></i>
                            Isi alamat SIMSERVIKOM
                        </p>

                        {{-- NOMOR TELEPON --}}
                        <p>
                            <i class="bi bi-telephone-fill"></i>
                            Isi nomor toko
                        </p>

                        {{-- JAM OPERASIONAL --}}
                        <p>
                            <i class="bi bi-clock-fill"></i>
                            Senin - Sabtu
                            <br>
                            &nbsp;&nbsp;&nbsp;&nbsp;08.00 - 17.00
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>
    </div>
    </div>

@endsection
