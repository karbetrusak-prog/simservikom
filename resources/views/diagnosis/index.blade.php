
@extends('layouts.app')

@section('content')

<style>
/* =========================================
   HALAMAN DIAGNOSIS
========================================= */

.diagnosis-page {
    background: #f5f8f6;
    min-height: 100vh;
    padding: 25px 18px;
    animation: diagnosisFade .5s ease;
}

@keyframes diagnosisFade {
    from {
        opacity: 0;
        transform: translateY(10px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* JUDUL */

.diagnosis-page .page-title {
    color: #075b32;
    font-weight: 800;
    margin-bottom: 8px;
}

.diagnosis-page .page-description {
    color: #6b786f;
    font-size: 14px;
}

/* =========================================
   KARTU DIAGNOSIS
========================================= */

.diagnosis-card {
    position: relative;
    overflow: hidden;
    height: 100%;
    min-height: 225px;
    border: 1px solid transparent;
    border-radius: 15px;
    transition: all .35s ease;
}

.diagnosis-card .card-body {
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    padding: 25px 20px;
}

/* DEKORASI CAHAYA */

.diagnosis-card::before {
    content: "";
    position: absolute;
    width: 150px;
    height: 150px;
    border-radius: 50%;
    right: -55px;
    top: -65px;
    background: rgba(255,255,255,.38);
    transition: all .45s ease;
}

.diagnosis-card:hover::before {
    transform: scale(1.5);
}

/* ANIMASI HOVER */

.diagnosis-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 16px 32px rgba(0,0,0,.12);
}

.diagnosis-card:active {
    transform: translateY(-4px) scale(.99);
}

/* =========================================
   KARTU 1 - HIJAU
========================================= */

.card-periksa {
    background: linear-gradient(135deg, #e4f8e9, #c8efd3);
    border-color: #83cb96;
}

.card-periksa:hover {
    background: linear-gradient(135deg, #d5f4de, #b7e8c5);
}

.card-periksa .diagnosis-icon {
    background: #b9eac5;
    color: #087a32;
}

.card-periksa .card-code,
.card-periksa .card-title {
    color: #075b2b;
}

.card-periksa .btn-diagnosis {
    background: #087a32;
    box-shadow: 0 4px 12px rgba(8,122,50,.18);
}

.card-periksa .btn-diagnosis:hover {
    background: #045b25;
}

/* =========================================
   KARTU 2 - BIRU
========================================= */

.card-hasil {
    background: linear-gradient(135deg, #e6f3ff, #c9e5ff);
    border-color: #83bdea;
}

.card-hasil:hover {
    background: linear-gradient(135deg, #d6ecff, #b7dcfa);
}

.card-hasil .diagnosis-icon {
    background: #c1e1ff;
    color: #1268ae;
}

.card-hasil .card-code,
.card-hasil .card-title {
    color: #12568d;
}

.card-hasil .btn-diagnosis {
    background: #176bb0;
    box-shadow: 0 4px 12px rgba(23,107,176,.18);
}

.card-hasil .btn-diagnosis:hover {
    background: #104f88;
}

/* =========================================
   KARTU 3 - UNGU
========================================= */

.card-tindakan {
    background: linear-gradient(135deg, #f0eaff, #dfd2ff);
    border-color: #b19ae9;
}

.card-tindakan:hover {
    background: linear-gradient(135deg, #e8ddff, #d4c3ff);
}

.card-tindakan .diagnosis-icon {
    background: #d7c7ff;
    color: #7042bd;
}

.card-tindakan .card-code,
.card-tindakan .card-title {
    color: #59399b;
}

.card-tindakan .btn-diagnosis {
    background: #7042bd;
    box-shadow: 0 4px 12px rgba(112,66,189,.18);
}

.card-tindakan .btn-diagnosis:hover {
    background: #563092;
}

/* =========================================
   IKON
========================================= */

.diagnosis-icon {
    width: 55px;
    height: 55px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 30px;
    margin-bottom: 20px;
    transition: all .4s ease;
}

.diagnosis-card:hover .diagnosis-icon {
    transform: scale(1.15) rotate(-8deg);
}

/* =========================================
   KONTEN
========================================= */

.card-code {
    font-size: 12px;
    font-weight: 800;
    margin-bottom: 6px;
}

.card-title {
    font-size: 15px;
    font-weight: 750;
    line-height: 1.45;
    margin-bottom: 9px;
}

.card-description {
    color: #53645a;
    font-size: 12px;
    line-height: 1.7;
    margin-bottom: 20px;
    flex-grow: 1;
}

/* =========================================
   TOMBOL MASUK
========================================= */

.btn-diagnosis {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 11px 15px;
    border-radius: 8px;
    color: #ffffff;
    text-decoration: none;
    font-size: 13px;
    font-weight: 750;
    transition: all .3s ease;
}

.btn-diagnosis:hover {
    color: #ffffff;
    transform: translateY(-3px);
    box-shadow: 0 8px 18px rgba(0,0,0,.18);
}

.btn-diagnosis i {
    transition: transform .3s ease;
}

.btn-diagnosis:hover i {
    transform: translateX(5px);
}

/* =========================================
   RESPONSIVE
========================================= */

@media (max-width: 768px) {
    .diagnosis-page {
        padding: 18px 12px;
    }

    .diagnosis-card {
        min-height: 210px;
    }

    .diagnosis-card .card-body {
        padding: 20px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .diagnosis-card,
    .diagnosis-icon,
    .btn-diagnosis,
    .diagnosis-card::before {
        transition: none;
        animation: none;
    }
}
</style>


<div class="container-fluid diagnosis-page">

    {{-- JUDUL HALAMAN --}}
    <div class="mb-4">

        <h4 class="page-title">
            <i class="bi bi-clipboard2-pulse me-2"></i>
            Diagnosis dan Tindakan Perbaikan
        </h4>

        <p class="page-description mb-0">
            Kelola pemeriksaan, hasil diagnosis, dan tindakan perbaikan
            perangkat servis.
        </p>

    </div>


    {{-- KARTU MENU DIAGNOSIS --}}
    <div class="row g-4">

        {{-- S4-3-a --}}
        <div class="col-lg-4 col-md-6">

            <div class="card diagnosis-card card-periksa border-0 shadow-sm">

                <div class="card-body">

                    <div class="diagnosis-icon">
                        <i class="bi bi-clipboard-check"></i>
                    </div>

                    <div class="card-code">S4-3-a</div>

                    <h6 class="card-title">
                        Memeriksa Kondisi Perangkat
                    </h6>

                    <p class="card-description">
                        Mencatat kondisi fisik, kelengkapan, dan gejala
                        kerusakan perangkat.
                    </p>

                    <a href="{{ route('diagnosis.periksa') }}"
                       class="btn-diagnosis">

                        <i class="bi bi-box-arrow-in-right"></i>
                        Masuk
                        <i class="bi bi-chevron-right"></i>

                    </a>

                </div>
            </div>

        </div>


        {{-- S4-3-b --}}
        <div class="col-lg-4 col-md-6">

            <div class="card diagnosis-card card-hasil border-0 shadow-sm">

                <div class="card-body">

                    <div class="diagnosis-icon">
                        <i class="bi bi-search"></i>
                    </div>

                    <div class="card-code">S4-3-b</div>

                    <h6 class="card-title">
                        Hasil Diagnosis dan Jenis Kerusakan
                    </h6>

                    <p class="card-description">
                        Mencatat hasil pemeriksaan lanjutan dan jenis
                        kerusakan perangkat.
                    </p>

                    <a href="{{ route('diagnosis.hasil') }}"
                       class="btn-diagnosis">

                        <i class="bi bi-box-arrow-in-right"></i>
                        Masuk
                        <i class="bi bi-chevron-right"></i>

                    </a>

                </div>
            </div>

        </div>


        {{-- S4-3-c --}}
        <div class="col-lg-4 col-md-6">

            <div class="card diagnosis-card card-tindakan border-0 shadow-sm">

                <div class="card-body">

                    <div class="diagnosis-icon">
                        <i class="bi bi-tools"></i>
                    </div>

                    <div class="card-code">S4-3-c</div>

                    <h6 class="card-title">
                        Penyebab dan Tindakan Perbaikan
                    </h6>

                    <p class="card-description">
                        Mencatat penyebab kerusakan dan tindakan
                        perbaikan yang disarankan.
                    </p>

                    <a href="{{ route('diagnosis.tindakan') }}"
                       class="btn-diagnosis">

                        <i class="bi bi-box-arrow-in-right"></i>
                        Masuk
                        <i class="bi bi-chevron-right"></i>

                    </a>

                </div>
            </div>

        </div>

    </div>

</div>

@endsection
