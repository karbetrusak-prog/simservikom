
@extends('layouts.app')

@section('content')

<style>
/* =========================================
   HALAMAN PENERIMAAN PERANGKAT
========================================= */

.penerimaan-page {
    background: #f3fbed;
    min-height: 100vh;
    padding: 25px 18px;
    animation: pageFade .5s ease;
}

@keyframes pageFade {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* JUDUL HALAMAN */

.penerimaan-page .page-title {
    color: #005522;
    font-weight: 800;
    margin-bottom: 8px;
}

.penerimaan-page .page-description {
    color: #66756a;
    font-size: 14px;
}

/* =========================================
   KARTU PROSES
========================================= */

.process-card {
    position: relative;
    overflow: hidden;
    min-height: 145px;
    height: 100%;
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 22px 17px;
    border-radius: 14px;
    border: 1px solid transparent;
    transition: all .35s ease;
}

/* Efek cahaya dekoratif */

.process-card::before {
    content: "";
    position: absolute;
    width: 130px;
    height: 130px;
    border-radius: 50%;
    right: -45px;
    top: -55px;
    background: rgba(255,255,255,.35);
    transition: all .4s ease;
}

.process-card:hover::before {
    transform: scale(1.5);
}

/* Efek hover kartu */

.process-card:hover {
    transform: translateY(-9px);
    box-shadow: 0 15px 30px rgba(0,0,0,.12);
}

.process-card:active {
    transform: translateY(-4px) scale(.99);
}

/* =========================================
   WARNA KARTU PERTAMA - HIJAU
========================================= */

.card-identitas {
    background: linear-gradient(135deg, #e5f9e9, #c9f0d2);
    border-color: #75c88a;
}

.card-identitas:hover {
    background: linear-gradient(135deg, #d5f5dc, #b8eac5);
}

/* =========================================
   WARNA KARTU KEDUA - BIRU
========================================= */

.card-kelengkapan {
    background: linear-gradient(135deg, #e5f3ff, #c9e5ff);
    border-color: #79b9ed;
}

.card-kelengkapan:hover {
    background: linear-gradient(135deg, #d6ecff, #b8dcfa);
}

/* =========================================
   WARNA KARTU KETIGA - UNGU
========================================= */

.card-status {
    background: linear-gradient(135deg, #f0eaff, #dfd2ff);
    border-color: #aa91e8;
}

.card-status:hover {
    background: linear-gradient(135deg, #e8ddff, #d4c3ff);
}

/* =========================================
   IKON
========================================= */

.process-icon {
    position: relative;
    z-index: 1;
    flex-shrink: 0;
    width: 52px;
    height: 52px;
    border-radius: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    transition: all .35s ease;
}

.process-card:hover .process-icon {
    transform: scale(1.15) rotate(-7deg);
}

.card-identitas .process-icon {
    background: #b9eac5;
    color: #087a32;
}

.card-kelengkapan .process-icon {
    background: #c1e1ff;
    color: #1268ae;
}

.card-status .process-icon {
    background: #d7c7ff;
    color: #7042bd;
}

/* =========================================
   KONTEN KARTU
========================================= */

.process-content {
    position: relative;
    z-index: 1;
    flex: 1;
    min-width: 0;
}

.process-content .process-code {
    font-size: 12px;
    font-weight: 800;
    margin-bottom: 5px;
}

.process-content h6 {
    font-size: 14px;
    font-weight: 750;
    margin-bottom: 7px;
    line-height: 1.4;
}

.process-content p {
    font-size: 11px;
    margin: 0;
    line-height: 1.5;
    color: #4d6052;
}

.card-identitas .process-code,
.card-identitas .process-content h6 {
    color: #075b2b;
}

.card-kelengkapan .process-code,
.card-kelengkapan .process-content h6 {
    color: #12568d;
}

.card-status .process-code,
.card-status .process-content h6 {
    color: #59399b;
}

/* =========================================
   TOMBOL MASUK
========================================= */

.btn-process {
    position: relative;
    z-index: 2;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    justify-content: center;
    flex-shrink: 0;
    padding: 9px 13px;
    border-radius: 8px;
    text-decoration: none;
    color: white;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
    transition: all .3s ease;
}

.btn-process i {
    transition: transform .3s ease;
}

.btn-process:hover i {
    transform: translateX(4px);
}

/* Tombol hijau */

.card-identitas .btn-process {
    background: #087a32;
    box-shadow: 0 4px 10px rgba(8,122,50,.15);
}

.card-identitas .btn-process:hover {
    background: #045b25;
    color: white;
    transform: translateY(-3px);
}

/* Tombol biru */

.card-kelengkapan .btn-process {
    background: #176bb0;
    box-shadow: 0 4px 10px rgba(23,107,176,.15);
}

.card-kelengkapan .btn-process:hover {
    background: #104f88;
    color: white;
    transform: translateY(-3px);
}

/* Tombol ungu */

.card-status .btn-process {
    background: #7042bd;
    box-shadow: 0 4px 10px rgba(112,66,189,.15);
}

.card-status .btn-process:hover {
    background: #563092;
    color: white;
    transform: translateY(-3px);
}

/* TOMBOL DISABLED */

.btn-process.disabled {
    background: #8b9b8e !important;
    pointer-events: none;
    opacity: .65;
    box-shadow: none;
}

/* =========================================
   RESPONSIVE
========================================= */

@media (max-width: 992px) {
    .process-card {
        min-height: 140px;
    }
}

@media (max-width: 768px) {
    .penerimaan-page {
        padding: 18px 12px;
    }

    .process-card {
        min-height: 130px;
        padding: 18px 14px;
    }

    .process-content h6 {
        font-size: 13px;
    }
}

@media (max-width: 480px) {
    .process-card {
        gap: 10px;
        padding: 15px 12px;
    }

    .process-icon {
        width: 43px;
        height: 43px;
        font-size: 23px;
    }

    .btn-process {
        padding: 8px 10px;
        font-size: 11px;
    }
}

/* Menghormati pengaturan pengurangan animasi */

@media (prefers-reduced-motion: reduce) {
    .process-card,
    .process-icon,
    .btn-process,
    .process-card::before {
        transition: none;
        animation: none;
    }
}
</style>


<div class="container-fluid penerimaan-page">

    {{-- JUDUL HALAMAN --}}
    <div class="mb-4">

        <h4 class="page-title">
            <i class="bi bi-box-seam me-2"></i>
            B.4 Penerimaan Perangkat Servis
        </h4>

        <p class="page-description">
            Kelola proses penerimaan perangkat servis, meliputi pencatatan
            identitas, kelengkapan, dan status penerimaan perangkat.
        </p>

    </div>


    {{-- NOTIFIKASI --}}
    @if(session('success') || session('error'))
        @include('components.notifikasi')
    @endif


    {{-- KARTU PROSES --}}
    <div class="row g-3">

        {{-- S2-2-a: IDENTITAS --}}
        <div class="col-lg-4 col-md-6">

            <div class="process-card card-identitas">

                <div class="process-icon">
                    <i class="bi bi-laptop"></i>
                </div>

                <div class="process-content">

                    <div class="process-code">S2-2-a</div>

                    <h6>
                        Mencatat Identitas dan Kondisi Awal Perangkat
                    </h6>

                    <p>
                        Catat identitas dan kondisi fisik perangkat.
                    </p>

                </div>

                <a href="{{ $pengajuan ? route('penerimaan-perangkat.identitas', $pengajuan->id) : '#' }}"
                   class="btn-process {{ !$pengajuan ? 'disabled' : '' }}">

                    Masuk
                    <i class="bi bi-chevron-right"></i>

                </a>

            </div>

        </div>


        {{-- S2-2-b: KELENGKAPAN --}}
        <div class="col-lg-4 col-md-6">

            <div class="process-card card-kelengkapan">

                <div class="process-icon">
                    <i class="bi bi-gear"></i>
                </div>

                <div class="process-content">

                    <div class="process-code">S2-2-b</div>

                    <h6>
                        Mencatat Kelengkapan dan Aksesori Perangkat
                    </h6>

                    <p>
                        Periksa aksesori yang dibawa pelanggan.
                    </p>

                </div>

                <a href="{{ $pengajuan ? route('penerimaan-perangkat.kelengkapan', $pengajuan->id) : '#' }}"
                   class="btn-process {{ !$pengajuan ? 'disabled' : '' }}">

                    Masuk
                    <i class="bi bi-chevron-right"></i>

                </a>

            </div>

        </div>


        {{-- S2-2-c: STATUS --}}
        <div class="col-lg-4 col-md-6">

            <div class="process-card card-status">

                <div class="process-icon">
                    <i class="bi bi-layers"></i>
                </div>

                <div class="process-content">

                    <div class="process-code">S2-2-c</div>

                    <h6>
                        Memperbarui Status Penerimaan Perangkat
                    </h6>

                    <p>
                        Perbarui status penerimaan perangkat.
                    </p>

                </div>

                <a href="{{ $pengajuan ? route('penerimaan-perangkat.status', $pengajuan->id) : '#' }}"
                   class="btn-process {{ !$pengajuan ? 'disabled' : '' }}">

                    Masuk
                    <i class="bi bi-chevron-right"></i>

                </a>

            </div>

        </div>

    </div>

</div>

@endsection
