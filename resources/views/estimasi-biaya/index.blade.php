
@extends('layouts.app')

@section('content')

<style>
    /* ===== AREA UTAMA ===== */
    .estimasi-page {
        padding: 15px 5px;
    }

    .estimasi-title {
        font-size: 25px;
        font-weight: 800;
        color: #173b2c;
        letter-spacing: -0.5px;
    }

    .estimasi-subtitle {
        color: #7b8790;
        font-size: 14px;
    }

    /* ===== KARTU MENU ===== */
    .estimasi-card {
        position: relative;
        background: #ffffff;
        border: 1px solid #edf0ee;
        border-radius: 16px;
        min-height: 235px;
        height: 100%;
        overflow: hidden;
        transition: all .35s ease;
        box-shadow: 0 4px 12px rgba(0, 0, 0, .045);
    }

    .estimasi-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: var(--accent);
        transition: height .3s ease;
    }

    .estimasi-card::after {
        content: "";
        position: absolute;
        width: 150px;
        height: 150px;
        right: -65px;
        top: -65px;
        border-radius: 50%;
        background: var(--soft);
        transition: transform .4s ease;
        pointer-events: none;
    }

    .estimasi-card:hover {
        transform: translateY(-10px);
        border-color: var(--accent);
        box-shadow: 0 16px 35px var(--shadow);
    }

    .estimasi-card:hover::before {
        height: 7px;
    }

    .estimasi-card:hover::after {
        transform: scale(1.5);
    }

    .estimasi-card .card-body {
        position: relative;
        z-index: 1;
        padding: 25px 22px;
        display: flex;
        flex-direction: column;
    }

    /* ===== ICON ===== */
    .estimasi-icon {
        width: 62px;
        height: 62px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        background: var(--soft);
        color: var(--accent);
        font-size: 29px;
        transition: all .4s ease;
    }

    .estimasi-card:hover .estimasi-icon {
        transform: scale(1.12) rotate(-7deg);
        box-shadow: 0 7px 16px var(--shadow);
    }

    /* ===== TEKS ===== */
    .estimasi-code {
        color: var(--accent);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1px;
        margin-top: 20px;
        text-transform: uppercase;
    }

    .estimasi-card h6 {
        font-size: 15px;
        font-weight: 750;
        color: #203044;
        margin-top: 5px;
        margin-bottom: 8px;
    }

    .estimasi-card p {
        color: #78838e;
        font-size: 12.5px;
        line-height: 1.7;
        min-height: 42px;
        margin-bottom: 20px;
    }

    /* ===== TOMBOL ===== */
    .estimasi-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        width: 100%;
        padding: 10px 15px;
        border-radius: 8px;
        color: #fff !important;
        background: var(--accent);
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: all .3s ease;
        margin-top: auto;
    }

    .estimasi-btn:hover {
        background: var(--dark);
        transform: translateY(-2px);
        box-shadow: 0 6px 14px var(--shadow);
    }

    .estimasi-btn i {
        transition: transform .3s ease;
    }

    .estimasi-btn:hover i {
        transform: translateX(5px);
    }

    /* ===== WARNA SETIAP MENU ===== */

    .warna-hijau {
        --accent: #07834f;
        --dark: #045b37;
        --soft: #e5f5ed;
        --shadow: rgba(7, 131, 79, .20);
    }

    .warna-biru {
        --accent: #2878c7;
        --dark: #18558f;
        --soft: #e8f2fd;
        --shadow: rgba(40, 120, 199, .20);
    }

    .warna-oranye {
        --accent: #e58a27;
        --dark: #b96812;
        --soft: #fff2e3;
        --shadow: rgba(229, 138, 39, .20);
    }

    .warna-ungu {
        --accent: #8055c9;
        --dark: #5935a0;
        --soft: #f1ebfc;
        --shadow: rgba(128, 85, 201, .20);
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        .estimasi-title {
            font-size: 21px;
        }

        .estimasi-card {
            min-height: auto;
        }
    }
</style>

<div class="container-fluid estimasi-page">

    {{-- JUDUL --}}
    <div class="mb-4">
        <div class="d-flex align-items-center gap-2 mb-2">
            <div style="width:5px;height:30px;background:#07834f;border-radius:5px;"></div>
            <h4 class="estimasi-title mb-0">Estimasi Biaya Servis</h4>
        </div>

        <p class="estimasi-subtitle mb-0">
            Pengelolaan estimasi biaya layanan servis SIMSERVIKOM.
        </p>
    </div>

    {{-- NOTIFIKASI BERHASIL --}}
    @if(session('status'))
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        Swal.fire({
            title: @json(session('status')['judul']),
            text: @json(session('status')['pesan']),
            icon: @json(session('status')['icon']),
            confirmButtonText: 'Oke, Mengerti',
            confirmButtonColor: '#198754',
            borderRadius: '20px',
            backdrop: 'rgba(15, 23, 42, 0.35)'
        });
    });
    </script>
    @endif

    {{-- MENU ESTIMASI --}}
@php
    $menu = [
        [
            'kode' => 'S4-4-a',
            'judul' => 'Membuat Estimasi Biaya Servis',
            'deskripsi' => 'Membuat rincian biaya berdasarkan hasil diagnosis perangkat.',
            'route' => 'estimasi-biaya.create',
            'icon' => 'bi-calculator-fill',
            'warna' => 'warna-hijau',
        ],
        [
            'kode' => 'S4-4-b',
            'judul' => 'Memeriksa Rincian Estimasi',
            'deskripsi' => 'Memeriksa rincian biaya dan memberikan keputusan estimasi.',
            'route' => 'estimasi-biaya.review',
            'icon' => 'bi-search',
            'warna' => 'warna-biru',
        ],
        [
            'kode' => 'S2-3-a',
            'judul' => 'Menyampaikan Estimasi',
            'deskripsi' => 'Menyampaikan estimasi biaya yang telah disetujui kepada pelanggan.',
            'route' => 'estimasi-biaya.delivery',
            'icon' => 'bi-send-fill',
            'warna' => 'warna-oranye',
        ],
        [
            'kode' => 'S1-4-a',
            'judul' => 'Mengelola Estimasi Biaya',
            'deskripsi' => 'Melihat riwayat estimasi dan membuat revisi biaya servis.',
            'route' => 'estimasi-biaya.kelola',
            'icon' => 'bi-arrow-repeat',
            'warna' => 'warna-ungu',
        ],
    ];
@endphp
    <div class="row g-4 mt-1">

        @foreach($menu as $m)
            <div class="col-sm-6 col-xl-3">

                <div class="card estimasi-card {{ $m['warna'] }}">

                    <div class="card-body">

                        {{-- ICON --}}
                        <div class="estimasi-icon">
                            <i class="bi {{ $m['icon'] }}"></i>
                        </div>

                        {{-- KODE USE CASE --}}
                        <div class="estimasi-code">
                            {{ $m['kode'] }}
                        </div>

                        {{-- JUDUL --}}
                        <h6>{{ $m['judul'] }}</h6>

                        {{-- DESKRIPSI --}}
                        <p>{{ $m['deskripsi'] }}</p>

                        {{-- TOMBOL --}}
                        <a href="{{ route($m['route']) }}" class="estimasi-btn">
                            <span>Masuk</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>
                </div>

            </div>
        @endforeach

    </div>
</div>

@endsection
