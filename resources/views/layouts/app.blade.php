
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SIMSERVIKOM - Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --hijau-gelap: #064b2b;
            --hijau-navbar: #086b36;
            --hijau: #119447;
            --hijau-muda: #c9f5ae;
            --hijau-aktif: #b8ed96;
            --putih: #ffffff;
            --background: #f5f8f5;
            --border: #e2ebe2;
            --sidebar-width: 280px;
            --sidebar-mini: 85px;
            --navbar-height: 68px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: var(--background);
            color: #17251b;
            overflow-x: hidden;
        }

        /* =====================================
           SIDEBAR
        ===================================== */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background: linear-gradient(
                180deg,
                var(--hijau-gelap),
                #033a20
            );
            color: white;
            z-index: 1050;
            overflow-x: hidden;
            overflow-y: auto;
            transition: width .35s ease, transform .35s ease;
            box-shadow: 4px 0 18px rgba(0,0,0,.10);
        }

        .sidebar::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #ffffff40;
            border-radius: 10px;
        }

        /* BRAND */

        .brand {
            height: 90px;
            display: flex;
            align-items: center;
            padding: 15px 20px;
            gap: 13px;
            border-bottom: 1px solid #ffffff20;
            white-space: nowrap;
            overflow: hidden;
        }

        .brand-logo {
            width: 48px;
            height: 48px;
            min-width: 48px;
            border-radius: 50%;
            background: linear-gradient(135deg, #a7ed81, #5bc46c);
            color: var(--hijau-gelap);
            display: grid;
            place-items: center;
            font-size: 24px;
            box-shadow: 0 4px 12px #00000025;
        }

        .brand-text {
            transition: opacity .2s ease;
        }

        .brand-title {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: .3px;
        }

        .brand-sub {
            font-size: 12px;
            margin-top: 4px;
            color: #d6f5d9;
        }

        /* MENU */

        .menu {
            padding: 17px 11px 25px;
        }

        .menu-heading {
            font-size: 10px;
            font-weight: bold;
            color: #a9d7b4;
            letter-spacing: 1.5px;
            padding: 12px 14px 8px;
            white-space: nowrap;
        }

        .menu a,
        .menu .menu-toggle {
            display: flex;
            align-items: center;
            gap: 15px;
            width: 100%;
            min-height: 45px;
            padding: 11px 14px;
            margin: 4px 0;
            border: none;
            border-radius: 9px;
            background: transparent;
            color: #ffffff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            transition:
                background .25s ease,
                color .25s ease,
                transform .25s ease,
                box-shadow .25s ease;
        }

        .menu a i,
        .menu .menu-toggle i:first-child {
            width: 23px;
            min-width: 23px;
            text-align: center;
            font-size: 18px;
            transition: transform .25s ease;
        }

        /* HOVER MENU */

        .menu a:hover,
        .menu .menu-toggle:hover {
            background: #ffffff20;
            color: var(--hijau-muda);
            transform: translateX(6px);
        }

        .menu a:hover i,
        .menu .menu-toggle:hover i:first-child {
            transform: scale(1.15);
        }

        /* MENU AKTIF */

        .menu a.active,
        .menu .menu-toggle.active {
            background: linear-gradient(90deg, #c9f5ae, #a9e987);
            color: #073b20;
            box-shadow: 0 4px 12px #00000020;
        }

        .menu a.active i {
            color: #07572b;
        }

        .menu-label {
            overflow: hidden;
            text-overflow: ellipsis;
            transition: opacity .2s ease;
        }

        .menu-arrow {
            margin-left: auto;
            font-size: 12px !important;
            transition: transform .3s ease !important;
        }

        .menu-toggle[aria-expanded="true"] .menu-arrow {
            transform: rotate(180deg);
        }

        /* SUBMENU */

        .submenu {
            padding-left: 13px;
            overflow: hidden;
        }

        .submenu a {
            min-height: 39px;
            font-size: 12px;
            padding: 9px 12px;
            margin: 3px 0;
            color: #e1f4e5;
        }

        .submenu a i {
            font-size: 15px;
        }

        .submenu a.active {
            background: #c9f5ae;
            color: #073b20;
        }

        /* ANIMASI MENU SAAT SIDEBAR DIBUKA */

        @keyframes menuMuncul {
            from {
                opacity: 0;
                transform: translateX(-12px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .sidebar.animate-menu .menu > a,
        .sidebar.animate-menu .menu > .nav-item {
            animation: menuMuncul .35s ease both;
        }

        .sidebar.animate-menu .menu > :nth-child(1) { animation-delay: .04s; }
        .sidebar.animate-menu .menu > :nth-child(2) { animation-delay: .08s; }
        .sidebar.animate-menu .menu > :nth-child(3) { animation-delay: .12s; }
        .sidebar.animate-menu .menu > :nth-child(4) { animation-delay: .16s; }
        .sidebar.animate-menu .menu > :nth-child(5) { animation-delay: .20s; }
        .sidebar.animate-menu .menu > :nth-child(6) { animation-delay: .24s; }
        .sidebar.animate-menu .menu > :nth-child(7) { animation-delay: .28s; }
        .sidebar.animate-menu .menu > :nth-child(8) { animation-delay: .32s; }
        .sidebar.animate-menu .menu > :nth-child(9) { animation-delay: .36s; }
        .sidebar.animate-menu .menu > :nth-child(10) { animation-delay: .40s; }
        .sidebar.animate-menu .menu > :nth-child(11) { animation-delay: .44s; }
        .sidebar.animate-menu .menu > :nth-child(12) { animation-delay: .48s; }
        .sidebar.animate-menu .menu > :nth-child(13) { animation-delay: .52s; }
        .sidebar.animate-menu .menu > :nth-child(14) { animation-delay: .56s; }

        /* =====================================
           NAVBAR
        ===================================== */

        .topbar {
            height: var(--navbar-height);
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            background: linear-gradient(
                100deg,
                var(--hijau-gelap),
                var(--hijau-navbar)
            );
            display: flex;
            align-items: center;
            padding: 0 25px;
            color: white;
            z-index: 1040;
            box-shadow: 0 3px 12px #00000015;
            transition: left .35s ease;
        }

        .hamburger {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 9px;
            background: transparent;
            color: white;
            font-size: 25px;
            cursor: pointer;
            transition: background .25s ease, transform .25s ease;
        }

        .hamburger:hover {
            background: #ffffff25;
            transform: scale(1.08);
        }

        .top-title {
            font-size: 24px;
            font-weight: 800;
            margin-left: 14px;
            letter-spacing: .3px;
        }

        .top-right {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .notification-icon {
            font-size: 20px;
            cursor: pointer;
            transition: transform .2s ease;
        }

        .notification-icon:hover {
            transform: translateY(-3px);
            color: var(--hijau-muda);
        }

        /* USER DROPDOWN */

        .user.dropdown {
            position: relative;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
        }

        .user-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #ffffff;
            color: var(--hijau);
            display: grid;
            place-items: center;
            font-size: 27px;
        }

        .user-name {
            font-weight: bold;
            font-size: 14px;
        }

        .user-dropdown {
            display: none;
            position: absolute;
            top: calc(100% + 15px);
            right: 0;
            width: 220px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,.15);
            padding: 12px;
            z-index: 2000;
            color: #263238;
        }

        .user.dropdown:hover .user-dropdown,
        .user.dropdown:focus-within .user-dropdown {
            display: block;
        }

        .dropdown-header {
            display: flex;
            flex-direction: column;
            gap: 4px;
            padding: 8px;
        }

        .dropdown-header strong {
            font-size: 14px;
            color: #173b2c;
        }

        .dropdown-header small {
            color: #87918b;
            font-size: 11px;
        }

        .user-dropdown hr {
            margin: 8px 0;
            border-color: #edf0ee;
        }

        .logout-button {
            width: 100%;
            border: none;
            background: transparent;
            color: #dc3545;
            text-align: left;
            padding: 10px;
            border-radius: 8px;
            font-weight: 600;
            transition: .25s;
        }

        .logout-button:hover {
            background: #fff0f0;
            padding-left: 15px;
        }

        .logout-button i {
            margin-right: 8px;
        }

        /* =====================================
           KONTEN
        ===================================== */

        .main {
            margin-left: var(--sidebar-width);
            padding: 85px 22px 25px;
            min-height: 100vh;
            transition: margin-left .35s ease;
        }

        /* SIDEBAR COLLAPSED DESKTOP */

        body.sidebar-collapsed .sidebar {
            width: var(--sidebar-mini);
        }

        body.sidebar-collapsed .topbar {
            left: var(--sidebar-mini);
        }

        body.sidebar-collapsed .main {
            margin-left: var(--sidebar-mini);
        }

        body.sidebar-collapsed .brand {
            padding: 15px 18px;
        }

        body.sidebar-collapsed .brand-text,
        body.sidebar-collapsed .menu-label,
        body.sidebar-collapsed .menu-heading,
        body.sidebar-collapsed .menu-arrow {
            display: none;
        }

        body.sidebar-collapsed .menu a,
        body.sidebar-collapsed .menu .menu-toggle {
            justify-content: center;
            padding: 12px 0;
        }

        body.sidebar-collapsed .menu a i,
        body.sidebar-collapsed .menu .menu-toggle i:first-child {
            margin: 0;
        }

        body.sidebar-collapsed .submenu {
            display: none !important;
        }

        /* OVERLAY MOBILE */

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.45);
            z-index: 1030;
        }

        /* =====================================
           STYLE KONTEN DASHBOARD
        ===================================== */

        .page-heading {
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 25px;
            font-weight: bold;
            margin: 5px 8px 18px;
        }

        .welcome {
            min-height: 100px;
            border-radius: 13px;
            background: linear-gradient(100deg, #e1fbd4, #b5ef8d);
            display: flex;
            align-items: center;
            padding: 18px 25px;
            margin-bottom: 17px;
        }

        .welcome-icon {
            width: 90px;
            font-size: 55px;
            color: var(--hijau);
        }

        .welcome h2 {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .welcome p {
            font-size: 15px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 19px;
        }

        .stat-card {
            background: linear-gradient(110deg, #e0fbd2, #d8f8c9);
            border-radius: 12px;
            min-height: 90px;
            padding: 15px 18px;
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .stat-icon {
            font-size: 38px;
            color: var(--hijau);
        }

        .stat-label {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .stat-number {
            font-size: 30px;
            font-weight: bold;
        }

        .charts {
            display: grid;
            grid-template-columns: 1.05fr .95fr;
            gap: 18px;
            margin-bottom: 15px;
        }

        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 15px 18px;
            box-shadow: 0 3px 12px #00000008;
        }

        .panel-title {
            font-size: 18px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
        }

        .panel-title i {
            color: var(--hijau);
        }

        .chart-box {
            height: 225px;
            position: relative;
        }

        .status-chart {
            display: flex;
            align-items: center;
            justify-content: space-around;
            height: 225px;
        }

        .donut-wrap {
            position: relative;
            width: 200px;
            height: 200px;
        }

        .donut-center {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            pointer-events: none;
        }

        .donut-center strong {
            font-size: 30px;
        }

        .legend {
            display: flex;
            flex-direction: column;
            gap: 11px;
            font-size: 14px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .legend-color {
            width: 18px;
            height: 18px;
            border-radius: 5px;
        }

        .table-panel {
            padding: 12px;
        }

        .table-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 12px 10px;
        }

        .table-header h3 {
            font-size: 19px;
        }

        .btn-green {
            background: var(--hijau);
            color: white;
            border: none;
            border-radius: 7px;
            padding: 9px 14px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .btn-green:hover {
            background: var(--hijau-gelap);
            transform: translateY(-2px);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        thead {
            background: #dcf8cd;
        }

        th, td {
            padding: 10px 9px;
            text-align: center;
            border-bottom: 1px solid #e3e9e3;
        }

        th {
            font-weight: bold;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 7px;
            min-width: 120px;
        }

        .status-progress {
            background: #ffe28a;
        }

        .status-wait {
            background: #bde7ff;
        }

        .status-done {
            background: #b9f59b;
        }

        /* =====================================
           RESPONSIVE
        ===================================== */

        @media (max-width: 1100px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .charts {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 750px) {
            .sidebar {
                width: 280px;
                transform: translateX(-100%);
            }

            body.mobile-sidebar-open .sidebar {
                transform: translateX(0);
            }

            body.mobile-sidebar-open .sidebar-overlay {
                display: block;
            }

            body.sidebar-collapsed .sidebar {
                width: 280px;
            }

            body.sidebar-collapsed .brand-text,
            body.sidebar-collapsed .menu-label,
            body.sidebar-collapsed .menu-heading,
            body.sidebar-collapsed .menu-arrow {
                display: block;
            }

            body.sidebar-collapsed .menu a,
            body.sidebar-collapsed .menu .menu-toggle {
                justify-content: flex-start;
                padding: 11px 14px;
            }

            .topbar,
            body.sidebar-collapsed .topbar {
                left: 0;
                padding: 0 13px;
            }

            .main,
            body.sidebar-collapsed .main {
                margin-left: 0;
                padding: 82px 12px 20px;
            }

            .top-title {
                font-size: 19px;
            }

            .user-name {
                display: none;
            }

            .stats {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .stat-card {
                padding: 12px;
                gap: 10px;
            }

            .stat-icon {
                font-size: 28px;
            }

            .stat-number {
                font-size: 25px;
            }

            .welcome-icon {
                width: 55px;
                font-size: 38px;
            }

            .welcome h2 {
                font-size: 19px;
            }

            .welcome p {
                font-size: 13px;
            }

            .status-chart {
                flex-direction: column;
                height: auto;
            }

            .table-panel {
                overflow-x: auto;
            }

            table {
                min-width: 800px;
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

    @stack('styles')
</head>

<body>

<!-- OVERLAY MOBILE -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">

    <div class="brand">
        <div class="brand-logo">
            <i class="fas fa-laptop"></i>
        </div>

        <div class="brand-text">
            <div class="brand-title">SIMSERVIKOM</div>
            <div class="brand-sub">Sistem Servis Komputer</div>
        </div>
    </div>

    <nav class="menu">

        <div class="menu-heading">MENU UTAMA</div>

            {{-- ======================================================
            DASHBOARD BERDASARKAN HAK AKSES
        ====================================================== --}}

        @if(auth()->check() && auth()->user()->level === 'admin')

            {{-- DASHBOARD ADMIN --}}
            <a href="{{ route('dashboard.admin') }}"
            class="{{ request()->routeIs('dashboard.admin') ? 'active' : '' }}">
                <i class="fas fa-house"></i>
                <span class="menu-label">Dashboard</span>
            </a>

        @elseif(auth()->check() && auth()->user()->level === 'pelanggan')

            {{-- DASHBOARD PELANGGAN --}}
            <a href="{{ route('dashboard.pelanggan') }}"
            class="{{ request()->routeIs('dashboard.pelanggan') ? 'active' : '' }}">
                <i class="fas fa-house"></i>
                <span class="menu-label">Dashboard</span>
            </a>

        @elseif(auth()->check() && auth()->user()->level === 'kasir')

            {{-- DASHBOARD KASIR --}}
            <a href="{{ route('dashboard.kasir') }}"
            class="{{ request()->routeIs('dashboard.kasir') ? 'active' : '' }}">
                <i class="fas fa-house"></i>
                <span class="menu-label">Dashboard</span>
            </a>

        @elseif(auth()->check() && auth()->user()->level === 'teknisi')

            {{-- DASHBOARD TEKNISI --}}
            <a href="{{ route('dashboard.teknisi') }}"
            class="{{ request()->routeIs('dashboard.teknisi') ? 'active' : '' }}">
                <i class="fas fa-house"></i>
                <span class="menu-label">Dashboard</span>
            </a>

        @elseif(auth()->check() && auth()->user()->level === 'pemilik_toko')

            {{-- DASHBOARD PEMILIK TOKO --}}
            <a href="{{ route('dashboard.pemilik') }}"
            class="{{ request()->routeIs('dashboard.pemilik') ? 'active' : '' }}">
                <i class="fas fa-house"></i>
                <span class="menu-label">Dashboard</span>
            </a>

        @endif
                    

        <!-- PENGAJUAN SERVIS -->
        <a href="{{ url('/pengajuan-servis/buat') }}"
           class="{{ Request::is('pengajuan-servis*') ? 'active' : '' }}">
            <i class="fas fa-file-circle-plus"></i>
            <span class="menu-label">Pengajuan Servis</span>
        </a>

        <!-- PEMERIKSAAN PERMINTAAN -->
        <div class="nav-item">

            <button class="menu-toggle"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#menuPemeriksaan"
                    aria-expanded="{{ Request::is('pemeriksaan*') ? 'true' : 'false' }}">

                <i class="bi bi-clipboard-check"></i>
                <span class="menu-label">Pemeriksaan Permintaan</span>
                <i class="bi bi-chevron-down menu-arrow"></i>
            </button>

            <div class="collapse {{ Request::is('pemeriksaan*') ? 'show' : '' }}"
                 id="menuPemeriksaan">

                <div class="submenu">

                    <a href="{{ route('pemeriksaan.index') }}">
                        <i class="bi bi-list-ul"></i>
                        <span class="menu-label">Daftar Permintaan Servis</span>
                    </a>

                    <a href="{{ route('pemeriksaan.kelengkapan') }}">
                        <i class="bi bi-clipboard-check"></i>
                        <span class="menu-label">Periksa Kelengkapan</span>
                    </a>

                    <a href="{{ route('pemeriksaan.perubahanStatus') }}">
                        <i class="bi bi-arrow-repeat"></i>
                        <span class="menu-label">Perubahan Status</span>
                    </a>

                </div>
            </div>
        </div>

        <!-- PENERIMAAN PERANGKAT -->
        <a href="{{ route('penerimaan-perangkat.index') }}">
            <i class="bi bi-box-seam"></i>
            <span class="menu-label">Penerimaan Perangkat</span>
        </a>

        <!-- DIAGNOSIS -->
        <a href="{{ url('/diagnosis') }}">
            <i class="fas fa-magnifying-glass"></i>
            <span class="menu-label">Diagnosis</span>
        </a>

        <!-- ESTIMASI BIAYA -->
        <a href="{{ url('/estimasi-biaya') }}">
            <i class="fas fa-calculator"></i>
            <span class="menu-label">Estimasi Biaya</span>
        </a>

      <!-- PERSETUJUAN ESTIMASI -->
    {{-- PERSETUJUAN ESTIMASI --}}
        @if(Auth::check() && Auth::user()->level == 'teknisi')
            <a href="{{ route('persetujuan-estimasi.teknisi.index') }}">
                <i class="bi bi-clipboard-check"></i>
                <span class="menu-label">Persetujuan Estimasi</span>
            </a>

        @elseif(Auth::check() && Auth::user()->level == 'pelanggan')
            <a href="{{ route('persetujuan-estimasi.pelanggan.index') }}">
                <i class="bi bi-clipboard-check"></i>
                <span class="menu-label">Persetujuan Estimasi</span>
            </a>
        @endif

        <!-- PENUGASAN TEKNISI -->
        <a href="{{ url('/penugasan-teknisi') }}">
            <i class="fas fa-users"></i>
            <span class="menu-label">Penugasan Teknisi</span>
        </a>

        <!-- PENGERJAAN SERVIS -->
        <a href="{{ url('/pengerjaan-servis') }}">
            <i class="fas fa-screwdriver-wrench"></i>
            <span class="menu-label">Pengerjaan Servis</span>
        </a>

        <!-- PEMBAYARAN SERVIS -->
        <a href="{{ url('/pembayaran-servis') }}">
            <i class="fas fa-wallet"></i>
            <span class="menu-label">Pembayaran Servis</span>
        </a>

        <!-- PENGEMBALIAN PERANGKAT -->
        <a href="{{ url('/pengembalian-perangkat') }}">
            <i class="fas fa-box-open"></i>
            <span class="menu-label">Pengembalian Perangkat</span>
        </a>

       
<!-- STATUS SERVIS & RIWAYAT SERVIS (PELANGGAN) -->
        @if(Auth::check() && Auth::user()->level == 'pelanggan')

            <div class="nav-item">

                <button class="menu-toggle"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#menuRiwayatServis"
                        aria-expanded="{{ Request::is('status-servis*') || Request::is('riwayat-servis*') ? 'true' : 'false' }}">

                    <i class="bi bi-clock-history"></i>
                    <span class="menu-label">Riwayat Servis</span>
                    <i class="bi bi-chevron-down menu-arrow"></i>
                </button>

                <div class="collapse {{ Request::is('status-servis*') || Request::is('riwayat-servis*') ? 'show' : '' }}"
                    id="menuRiwayatServis">

                    <div class="submenu">

                        <!-- STATUS SERVIS -->
                        <a href="{{ route('pemantauan.status') }}"
                        class="{{ Request::is('status-servis*') ? 'active' : '' }}">
                            <i class="bi bi-clipboard-check"></i>
                            <span class="menu-label">Status Servis</span>
                        </a>

                        <!-- RIWAYAT SERVIS -->
                        <a href="{{ route('pemantauan.riwayat') }}"
                        class="{{ Request::is('riwayat-servis*') ? 'active' : '' }}">
                            <i class="bi bi-clock-history"></i>
                            <span class="menu-label">Daftar Riwayat</span>
                        </a>

                    </div>
                </div>
            </div>

        @endif


        {{-- MENU PERUBAHAN STATUS SERVIS ADMIN --}}
        @if(Auth::check() && Auth::user()->level == 'admin')

            <li class="nav-item">
                <a href="{{ route('pemantauan.admin.index') }}"
                class="nav-link {{ request()->routeIs('pemantauan.admin.*') ? 'active' : '' }}">

                    <i class="bi bi-pencil-square"></i>
                    <span>Perubahan Status Servis</span>

                </a>
            </li>

        @endif


        {{-- MENU NOTIFIKASI SERVIS PELANGGAN --}}
        @if(Auth::check() && Auth::user()->level == 'pelanggan')

            <li class="nav-item">
                <a href="{{ route('notifikasi.index') }}"
                class="nav-link {{ request()->routeIs('notifikasi.*') ? 'active' : '' }}">

                    <i class="bi bi-bell"></i>
                    <span>Notifikasi Servis</span>

                </a>
            </li>

        @endif


        <li class="nav-item">
            <a href="{{ route('pelanggan.chatbot.index') }}"
            class="nav-link {{ request()->routeIs('pelanggan.chatbot.*') ? 'active' : '' }}">

                <i class="fas fa-robot"></i>
                <span>Chatbot</span>

            </a>
        </li>




        <div class="menu-heading">PENGELOLAAN</div>

       
@if(Auth::check() && Auth::user()->level === 'admin')

    {{-- MASTER DATA --}}
    <li class="nav-item">
        <a class="nav-link collapsed"
           data-bs-toggle="collapse"
           href="#menuMasterData"
           role="button"
           aria-expanded="false"
           aria-controls="menuMasterData">

            <i class="fas fa-database"></i>
            <span class="menu-label">Master Data</span>
            <i class="fas fa-chevron-down ms-auto"></i>
        </a>

        <div class="collapse" id="menuMasterData">
            <ul class="nav flex-column ms-3">

                {{-- JENIS LAYANAN SERVIS --}}
                <li class="nav-item">
                    <a href="{{ route('admin.service-types.index') }}"
                       class="nav-link">
                        <i class="fas fa-tools"></i>
                        <span class="menu-label">Jenis Layanan Servis</span>
                    </a>
                </li>

                {{-- PROSEDUR LAYANAN SERVIS --}}
                <li class="nav-item">
                    <a href="{{ route('admin.service-procedures.index') }}"
                       class="nav-link">
                        <i class="fas fa-list-ol"></i>
                        <span class="menu-label">Prosedur Layanan</span>
                    </a>
                </li>

                {{-- KEAHLIAN TEKNISI --}}
                <li class="nav-item">
                    <a href="{{ route('admin.technician-skills.index') }}"
                       class="nav-link">
                        <i class="fas fa-user-cog"></i>
                        <span class="menu-label">Keahlian Teknisi</span>
                    </a>
                </li>

                {{-- KETERSEDIAAN TEKNISI --}}
                <li class="nav-item">
                    <a href="{{ route('admin.technician-availabilities.index') }}"
                       class="nav-link">
                        <i class="fas fa-user-clock"></i>
                        <span class="menu-label">Ketersediaan Teknisi</span>
                    </a>
                </li>

            </ul>
        </div>
    </li>

@endif

       

{{-- MENU KHUSUS PEMILIK TOKO --}}
@if(Auth::check() && Auth::user()->level === 'pemilik_toko')

    {{-- DASHBOARD --}}
    <li class="nav-item">
        <a href="{{ route('pemilik.dashboard.aktivitas') }}"
           class="nav-link {{ request()->routeIs('pemilik.dashboard.aktivitas') ? 'active' : '' }}">
            <i class="fas fa-chart-pie"></i>
            <span>Dashboard</span>
        </a>
    </li>

    {{-- MENU LAPORAN --}}
    <li class="nav-item">
        <a data-bs-toggle="collapse"
           href="#menuLaporanPemilik"
           role="button"
           aria-expanded="{{ request()->routeIs('pemilik.laporan.*') ? 'true' : 'false' }}"
           class="nav-link {{ request()->routeIs('pemilik.laporan.*') ? 'active' : '' }}">
            <i class="fas fa-chart-bar"></i>
            <span>Laporan</span>
            <i class="fas fa-chevron-down ms-auto"></i>
        </a>

        <div class="collapse {{ request()->routeIs('pemilik.laporan.*') ? 'show' : '' }}"
             id="menuLaporanPemilik">

            <ul class="nav flex-column ms-3">

                {{-- S5-2-a --}}
                <li class="nav-item">
                    <a href="{{ route('pemilik.laporan.operasional') }}"
                       class="nav-link {{ request()->routeIs('pemilik.laporan.operasional') ? 'active' : '' }}">
                        <i class="fas fa-file-alt"></i>
                        <span>Laporan Operasional</span>
                    </a>
                </li>

                {{-- S5-3-a --}}
                <li class="nav-item">
                    <a href="{{ route('pemilik.laporan.pembayaran') }}"
                       class="nav-link {{ request()->routeIs('pemilik.laporan.pembayaran') ? 'active' : '' }}">
                        <i class="fas fa-money-bill-wave"></i>
                        <span>Laporan Pembayaran dan Pendapatan</span>
                    </a>
                </li>

                {{-- S5-6-a --}}
                <li class="nav-item">
                    <a href="{{ route('pemilik.laporan.cetak') }}"
                       class="nav-link {{ request()->routeIs('pemilik.laporan.cetak') ? 'active' : '' }}">
                        <i class="fas fa-print"></i>
                        <span>Cetak dan Unduh Laporan</span>
                    </a>
                </li>

            </ul>
        </div>
    </li>

    {{-- S5-4-a --}}
    <li class="nav-item">
        <a href="{{ route('pemilik.pemantauan.penugasan') }}"
           class="nav-link {{ request()->routeIs('pemilik.pemantauan.penugasan') ? 'active' : '' }}">
            <i class="fas fa-tasks"></i>
            <span>Penugasan dan Pengembalian</span>
        </a>
    </li>

    {{-- S5-5-a --}}
    <li class="nav-item">
        <a href="{{ route('pemilik.rekap.teknisi') }}"
           class="nav-link {{ request()->routeIs('pemilik.rekap.teknisi') ? 'active' : '' }}">
            <i class="fas fa-user-cog"></i>
            <span>Rekap Pekerjaan Teknisi</span>
        </a>
    </li>

    {{-- PENGATURAN --}}
    <li class="nav-item">
        <a href="#" class="nav-link">
            <i class="fas fa-cog"></i>
            <span>Pengaturan</span>
        </a>
    </li>

@endif


       
    </nav>
</aside>

<!-- NAVBAR -->
<header class="topbar">

    <button type="button"
            class="hamburger"
            id="toggleSidebar"
            aria-label="Buka atau tutup sidebar">
        <i class="fas fa-bars"></i>
    </button>

    <div class="top-title">SIMSERVIKOM</div>

    <div class="top-right">

        <i class="far fa-bell notification-icon"></i>

        <div class="user dropdown">

            <div class="user-icon">
                <i class="fas fa-circle-user"></i>
            </div>

            <span class="user-name">
                {{ auth()->user()?->name ?? 'Admin' }}
            </span>

            <i class="fas fa-chevron-down"></i>

            <div class="user-dropdown">

                <div class="dropdown-header">
                    <strong>{{ auth()->user()?->name ?? 'Admin' }}</strong>
                    <small>Pengguna SIMSERVIKOM</small>
                </div>

                <hr>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="logout-button">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </button>
                </form>

            </div>
        </div>
    </div>
</header>


@if(session('success'))
    <div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show shadow-sm"
             role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}

            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"></button>
        </div>
    </div>
@endif

@if(session('error'))
    <div class="container mt-3">
        <div class="alert alert-danger alert-dismissible fade show shadow-sm"
             role="alert">
            {{ session('error') }}

            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"></button>
        </div>
    </div>
@endif


<!-- KONTEN HALAMAN -->
<main class="main">
    @yield('content')
</main>

<!-- JAVASCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const body = document.body;
    const sidebar = document.getElementById('sidebar');
    const toggleButton = document.getElementById('toggleSidebar');
    const overlay = document.getElementById('sidebarOverlay');

    const isMobile = () => window.innerWidth <= 750;

    // Buka / tutup sidebar
    toggleButton.addEventListener('click', function () {

        if (isMobile()) {
            body.classList.toggle('mobile-sidebar-open');

            if (body.classList.contains('mobile-sidebar-open')) {
                sidebar.classList.add('animate-menu');
            }
        } else {
            body.classList.toggle('sidebar-collapsed');

            if (!body.classList.contains('sidebar-collapsed')) {
                sidebar.classList.remove('animate-menu');

                // Restart animasi menu saat sidebar dibuka
                void sidebar.offsetWidth;
                sidebar.classList.add('animate-menu');
            } else {
                sidebar.classList.remove('animate-menu');
            }
        }
    });

    // Tutup sidebar saat overlay diklik
    overlay.addEventListener('click', function () {
        body.classList.remove('mobile-sidebar-open');
    });

    // Tutup sidebar mobile setelah memilih menu
    sidebar.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            if (isMobile()) {
                body.classList.remove('mobile-sidebar-open');
            }
        });
    });

    // Atur ulang saat ukuran layar berubah
    window.addEventListener('resize', function () {
        if (!isMobile()) {
            body.classList.remove('mobile-sidebar-open');
        } else {
            body.classList.remove('sidebar-collapsed');
        }
    });

    // Animasi awal menu
    sidebar.classList.add('animate-menu');

});
</script>

@stack('scripts')

</body>
</html>
