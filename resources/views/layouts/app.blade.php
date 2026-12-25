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

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--hijau-gelap), #033a20);
            color: white;
            z-index: 1050;
            overflow-x: hidden;
            overflow-y: auto;
            transition: width .35s ease, transform .35s ease;
            box-shadow: 4px 0 18px rgba(0,0,0,.10);
        }

        .sidebar::-webkit-scrollbar { width: 5px; }
        .sidebar::-webkit-scrollbar-thumb { background: #ffffff40; border-radius: 10px; }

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

        .brand-text { transition: opacity .2s ease; }
        .brand-title { font-size: 20px; font-weight: 800; letter-spacing: .3px; }
        .brand-sub { font-size: 12px; margin-top: 4px; color: #d6f5d9; }

        .menu { padding: 17px 11px 25px; }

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
            transition: background .25s ease, color .25s ease, transform .25s ease, box-shadow .25s ease;
        }

        .menu a i,
        .menu .menu-toggle i:first-child {
            width: 23px;
            min-width: 23px;
            text-align: center;
            font-size: 18px;
            transition: transform .25s ease;
        }

        .menu a:hover,
        .menu .menu-toggle:hover {
            background: #ffffff20;
            color: var(--hijau-muda);
            transform: translateX(6px);
        }

        .menu a:hover i,
        .menu .menu-toggle:hover i:first-child { transform: scale(1.15); }

        .menu a.active,
        .menu .menu-toggle.active {
            background: linear-gradient(90deg, #c9f5ae, #a9e987);
            color: #073b20;
            box-shadow: 0 4px 12px #00000020;
        }

        .menu a.active i { color: #07572b; }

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

        .menu-toggle[aria-expanded="true"] .menu-arrow { transform: rotate(180deg); }

        .submenu { padding-left: 13px; overflow: hidden; }

        .submenu a {
            min-height: 39px;
            font-size: 12px;
            padding: 9px 12px;
            margin: 3px 0;
            color: #e1f4e5;
        }

        .submenu a i { font-size: 15px; }

        .submenu a.active {
            background: #c9f5ae;
            color: #073b20;
        }

        @keyframes menuMuncul {
            from { opacity: 0; transform: translateX(-12px); }
            to   { opacity: 1; transform: translateX(0); }
        }

        .sidebar.animate-menu .menu > a,
        .sidebar.animate-menu .menu > .nav-item {
            animation: menuMuncul .35s ease both;
        }

        .sidebar.animate-menu .menu > :nth-child(1)  { animation-delay: .04s; }
        .sidebar.animate-menu .menu > :nth-child(2)  { animation-delay: .08s; }
        .sidebar.animate-menu .menu > :nth-child(3)  { animation-delay: .12s; }
        .sidebar.animate-menu .menu > :nth-child(4)  { animation-delay: .16s; }
        .sidebar.animate-menu .menu > :nth-child(5)  { animation-delay: .20s; }
        .sidebar.animate-menu .menu > :nth-child(6)  { animation-delay: .24s; }
        .sidebar.animate-menu .menu > :nth-child(7)  { animation-delay: .28s; }
        .sidebar.animate-menu .menu > :nth-child(8)  { animation-delay: .32s; }
        .sidebar.animate-menu .menu > :nth-child(9)  { animation-delay: .36s; }
        .sidebar.animate-menu .menu > :nth-child(10) { animation-delay: .40s; }
        .sidebar.animate-menu .menu > :nth-child(11) { animation-delay: .44s; }
        .sidebar.animate-menu .menu > :nth-child(12) { animation-delay: .48s; }
        .sidebar.animate-menu .menu > :nth-child(13) { animation-delay: .52s; }
        .sidebar.animate-menu .menu > :nth-child(14) { animation-delay: .56s; }
        .sidebar.animate-menu .menu > :nth-child(15) { animation-delay: .60s; }
        .sidebar.animate-menu .menu > :nth-child(16) { animation-delay: .64s; }

        .topbar {
            height: var(--navbar-height);
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            background: linear-gradient(100deg, var(--hijau-gelap), var(--hijau-navbar));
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
            border: none;
            color: white;
            font-size: 25px;
            cursor: pointer;
            transition: background .25s ease, transform .25s ease;
        }

        .hamburger:hover { background: #ffffff25; transform: scale(1.08); }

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

        .notif-wrapper { position: relative; }
        .notif-bell-btn {
            background: transparent;
            border: none;
            color: white;
            position: relative;
            padding: 4px;
            cursor: pointer;
        }
        .notif-badge {
            position: absolute;
            top: -2px;
            right: -4px;
            background: #ff3b30;
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            border-radius: 999px;
            padding: 2px 6px;
            line-height: 1.2;
            box-shadow: 0 0 0 2px #064b2b;
        }
        .notif-dropdown {
            display: none;
            position: absolute;
            top: calc(100% + 12px);
            right: 0;
            width: 340px;
            background: #fff;
            color: #17251b;
            border-radius: 12px;
            box-shadow: 0 12px 32px rgba(0,0,0,.18);
            overflow: hidden;
            z-index: 2100;
        }
        .notif-dropdown.show { display: block; }
        .notif-dropdown-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 15px;
            border-bottom: 1px solid #edf0ee;
            font-size: 13px;
        }
        .notif-dropdown-header a {
            color: #119447;
            font-weight: 600;
            text-decoration: none;
            font-size: 12px;
        }
        .notif-dropdown-body {
            max-height: 360px;
            overflow-y: auto;
        }
        .notif-item {
            display: block;
            padding: 11px 15px;
            border-bottom: 1px solid #f1f4f2;
            text-decoration: none;
            color: #17251b;
            transition: background .15s;
        }
        .notif-item:hover { background: #f5fbf2; }
        .notif-item.unread { background: #f0fbf4; }
        .notif-item-title {
            font-size: 13px;
            font-weight: 700;
            color: #0b3d2c;
            margin-bottom: 3px;
        }
        .notif-item-msg {
            font-size: 12px;
            color: #5d6b61;
            line-height: 1.4;
            margin-bottom: 4px;
        }
        .notif-item-time {
            font-size: 11px;
            color: #8c9a90;
        }
        .notif-empty {
            padding: 20px;
            text-align: center;
            color: #8c9a90;
            font-size: 13px;
        }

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

        .user-name { font-weight: bold; font-size: 14px; }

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
        .user.dropdown:focus-within .user-dropdown { display: block; }

        .dropdown-header {
            display: flex;
            flex-direction: column;
            gap: 4px;
            padding: 8px;
        }

        .dropdown-header strong { font-size: 14px; color: #173b2c; }
        .dropdown-header small { color: #87918b; font-size: 11px; }

        .user-dropdown hr { margin: 8px 0; border-color: #edf0ee; }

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

        .logout-button:hover { background: #fff0f0; padding-left: 15px; }
        .logout-button i { margin-right: 8px; }

        .main {
            margin-left: var(--sidebar-width);
            padding: 85px 22px 25px;
            min-height: 100vh;
            transition: margin-left .35s ease;
        }

        body.sidebar-collapsed .sidebar { width: var(--sidebar-mini); }
        body.sidebar-collapsed .topbar { left: var(--sidebar-mini); }
        body.sidebar-collapsed .main { margin-left: var(--sidebar-mini); }
        body.sidebar-collapsed .brand { padding: 15px 18px; }

        body.sidebar-collapsed .brand-text,
        body.sidebar-collapsed .menu-label,
        body.sidebar-collapsed .menu-heading,
        body.sidebar-collapsed .menu-arrow { display: none; }

        body.sidebar-collapsed .menu a,
        body.sidebar-collapsed .menu .menu-toggle {
            justify-content: center;
            padding: 12px 0;
        }

        body.sidebar-collapsed .menu a i,
        body.sidebar-collapsed .menu .menu-toggle i:first-child { margin: 0; }

        body.sidebar-collapsed .submenu { display: none !important; }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.45);
            z-index: 1030;
        }

        @media (max-width: 750px) {
            .sidebar { width: 280px; transform: translateX(-100%); }
            body.mobile-sidebar-open .sidebar { transform: translateX(0); }
            body.mobile-sidebar-open .sidebar-overlay { display: block; }
            body.sidebar-collapsed .sidebar { width: 280px; }

            body.sidebar-collapsed .brand-text,
            body.sidebar-collapsed .menu-label,
            body.sidebar-collapsed .menu-heading,
            body.sidebar-collapsed .menu-arrow { display: block; }

            body.sidebar-collapsed .menu a,
            body.sidebar-collapsed .menu .menu-toggle {
                justify-content: flex-start;
                padding: 11px 14px;
            }

            .topbar,
            body.sidebar-collapsed .topbar { left: 0; padding: 0 13px; }

            .main,
            body.sidebar-collapsed .main { margin-left: 0; padding: 82px 12px 20px; }

            .top-title { font-size: 19px; }
            .user-name { display: none; }
            .notif-dropdown { width: 290px; right: -50px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<aside class="sidebar" id="sidebar">

    <div class="brand">
        <div class="brand-logo"><i class="fas fa-laptop"></i></div>
        <div class="brand-text">
            <div class="brand-title">SIMSERVIKOM</div>
            <div class="brand-sub">Sistem Servis Komputer</div>
        </div>
    </div>

    <nav class="menu">

        <div class="menu-heading">MENU UTAMA</div>

        @if(auth()->check() && auth()->user()->level === 'admin')
            <a href="{{ route('dashboard.admin') }}" class="{{ request()->routeIs('dashboard.admin') ? 'active' : '' }}">
                <i class="fas fa-house"></i><span class="menu-label">Dashboard</span>
            </a>
        @elseif(auth()->check() && auth()->user()->level === 'pelanggan')
            <a href="{{ route('dashboard.pelanggan') }}" class="{{ request()->routeIs('dashboard.pelanggan') ? 'active' : '' }}">
                <i class="fas fa-house"></i><span class="menu-label">Dashboard</span>
            </a>
        @elseif(auth()->check() && auth()->user()->level === 'kasir')
            <a href="{{ route('dashboard.kasir') }}" class="{{ request()->routeIs('dashboard.kasir') ? 'active' : '' }}">
                <i class="fas fa-house"></i><span class="menu-label">Dashboard</span>
            </a>
        @elseif(auth()->check() && auth()->user()->level === 'teknisi')
            <a href="{{ route('dashboard.teknisi') }}" class="{{ request()->routeIs('dashboard.teknisi') ? 'active' : '' }}">
                <i class="fas fa-house"></i><span class="menu-label">Dashboard</span>
            </a>
        @elseif(auth()->check() && auth()->user()->level === 'pemilik_toko')
            <a href="{{ route('dashboard.pemilik') }}" class="{{ request()->routeIs('dashboard.pemilik') ? 'active' : '' }}">
                <i class="fas fa-house"></i><span class="menu-label">Dashboard</span>
            </a>
        @endif

        <a href="{{ url('/pengajuan-servis/buat') }}" class="{{ Request::is('pengajuan-servis*') ? 'active' : '' }}">
            <i class="fas fa-file-circle-plus"></i><span class="menu-label">Pengajuan Servis</span>
        </a>

        <div class="nav-item">
            <button class="menu-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#menuPemeriksaan" aria-expanded="{{ Request::is('pemeriksaan*') ? 'true' : 'false' }}">
                <i class="bi bi-clipboard-check"></i>
                <span class="menu-label">Pemeriksaan Permintaan</span>
                <i class="bi bi-chevron-down menu-arrow"></i>
            </button>

            <div class="collapse {{ Request::is('pemeriksaan*') ? 'show' : '' }}" id="menuPemeriksaan">
                <div class="submenu">
                    <a href="{{ route('pemeriksaan.index') }}"><i class="bi bi-list-ul"></i><span class="menu-label">Daftar Permintaan Servis</span></a>
                    <a href="{{ route('pemeriksaan.kelengkapan') }}"><i class="bi bi-clipboard-check"></i><span class="menu-label">Periksa Kelengkapan</span></a>
                    <a href="{{ route('pemeriksaan.perubahanStatus') }}"><i class="bi bi-arrow-repeat"></i><span class="menu-label">Perubahan Status</span></a>
                </div>
            </div>
        </div>

        <a href="{{ route('penerimaan-perangkat.index') }}" class="{{ request()->routeIs('penerimaan-perangkat.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i><span class="menu-label">Penerimaan Perangkat</span>
        </a>

        <a href="{{ url('/diagnosis') }}"><i class="fas fa-magnifying-glass"></i><span class="menu-label">Diagnosis</span></a>

        <a href="{{ url('/estimasi-biaya') }}"><i class="fas fa-calculator"></i><span class="menu-label">Estimasi Biaya</span></a>

        @if(Auth::check() && Auth::user()->level == 'teknisi')
            <a href="{{ route('persetujuan-estimasi.teknisi.index') }}"><i class="bi bi-clipboard-check"></i><span class="menu-label">Persetujuan Estimasi</span></a>
        @elseif(Auth::check() && Auth::user()->level == 'pelanggan')
            <a href="{{ route('persetujuan-estimasi.pelanggan.index') }}"><i class="bi bi-clipboard-check"></i><span class="menu-label">Persetujuan Estimasi</span></a>
        @endif

        <a href="{{ url('/penugasan-teknisi') }}"><i class="fas fa-users"></i><span class="menu-label">Penugasan Teknisi</span></a>
        <a href="{{ url('/pengerjaan-servis') }}"><i class="fas fa-screwdriver-wrench"></i><span class="menu-label">Pengerjaan Servis</span></a>

        {{-- MENU PEMBAYARAN SERVIS — HANYA UNTUK NON-PELANGGAN --}}
        @if(Auth::check() && Auth::user()->level !== 'pelanggan')
            <a href="{{ url('/pembayaran-servis') }}" class="{{ request()->is('pembayaran-servis*') ? 'active' : '' }}">
                <i class="fas fa-wallet"></i><span class="menu-label">Pembayaran Servis</span>
            </a>
        @endif

        <a href="{{ url('/pengembalian-perangkat') }}"><i class="fas fa-box-open"></i><span class="menu-label">Pengembalian Perangkat</span></a>

        @if(Auth::check() && Auth::user()->level == 'pelanggan')
            <div class="nav-item">
                <button class="menu-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#menuRiwayatServis" aria-expanded="{{ Request::is('pemantauan-servis/status*') || Request::is('pemantauan-servis/riwayat*') ? 'true' : 'false' }}">
                    <i class="bi bi-clock-history"></i>
                    <span class="menu-label">Riwayat Servis</span>
                    <i class="bi bi-chevron-down menu-arrow"></i>
                </button>

                <div class="collapse {{ Request::is('pemantauan-servis/status*') || Request::is('pemantauan-servis/riwayat*') ? 'show' : '' }}" id="menuRiwayatServis">
                    <div class="submenu">
                        <a href="{{ route('pemantauan.status') }}" class="{{ request()->routeIs('pemantauan.status*') ? 'active' : '' }}">
                            <i class="bi bi-clipboard-check"></i><span class="menu-label">Status Servis</span>
                        </a>
                        <a href="{{ route('pemantauan.riwayat') }}" class="{{ request()->routeIs('pemantauan.riwayat*') ? 'active' : '' }}">
                            <i class="bi bi-clock-history"></i><span class="menu-label">Daftar Riwayat</span>
                        </a>
                    </div>
                </div>
            </div>
        @endif

        @if(Auth::check() && Auth::user()->level == 'admin')
            <div class="nav-item">
                <a href="{{ route('pemantauan.admin.index') }}" class="{{ request()->routeIs('pemantauan.admin.*') ? 'active' : '' }}">
                    <i class="bi bi-pencil-square"></i><span class="menu-label">Perubahan Status Servis</span>
                </a>
            </div>
        @endif

        @if(Auth::check() && Auth::user()->level == 'pelanggan')
            <div class="nav-item">
                <a href="{{ route('notifikasi.index') }}" class="{{ request()->routeIs('notifikasi.*') ? 'active' : '' }}">
                    <i class="bi bi-bell"></i><span class="menu-label">Notifikasi Servis</span>
                </a>
            </div>
        @endif

        {{-- MENU TAGIHAN SAYA — PELANGGAN --}}
        @if(Auth::check() && Auth::user()->level == 'pelanggan')
            <div class="nav-item">
                <a href="{{ route('pembayaran-servis.pelanggan.index') }}"
                   class="{{ request()->routeIs('pembayaran-servis.pelanggan.*') ? 'active' : '' }}">
                    <i class="fas fa-file-invoice-dollar"></i>
                    <span class="menu-label">Tagihan Saya</span>
                </a>
            </div>
        @endif

        <div class="nav-item">
            <a href="{{ route('pelanggan.chatbot.index') }}" class="{{ request()->routeIs('pelanggan.chatbot.*') ? 'active' : '' }}">
                <i class="fas fa-robot"></i><span class="menu-label">Chatbot</span>
            </a>
        </div>

        <div class="menu-heading">PENGELOLAAN</div>

        @if(Auth::check() && Auth::user()->level === 'admin')
            {{-- MASTER DATA --}}
            <div class="nav-item">
                <button class="menu-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#menuMasterData" aria-expanded="{{ request()->routeIs('admin.*') ? 'true' : 'false' }}">
                    <i class="fas fa-database"></i>
                    <span class="menu-label">Master Data</span>
                    <i class="fas fa-chevron-down menu-arrow"></i>
                </button>

                <div class="collapse {{ request()->routeIs('admin.*') ? 'show' : '' }}" id="menuMasterData">
                    <div class="submenu">
                        <a href="{{ route('admin.service-types.index') }}" class="{{ request()->routeIs('admin.service-types.*') ? 'active' : '' }}">
                            <i class="fas fa-tools"></i><span class="menu-label">Jenis Layanan Servis</span>
                        </a>
                        <a href="{{ route('admin.service-procedures.index') }}" class="{{ request()->routeIs('admin.service-procedures.*') ? 'active' : '' }}">
                            <i class="fas fa-list-ol"></i><span class="menu-label">Prosedur Layanan</span>
                        </a>
                        <a href="{{ route('admin.technician-skills.index') }}" class="{{ request()->routeIs('admin.technician-skills.*') ? 'active' : '' }}">
                            <i class="fas fa-user-cog"></i><span class="menu-label">Keahlian Teknisi</span>
                        </a>
                        <a href="{{ route('admin.technician-availabilities.index') }}" class="{{ request()->routeIs('admin.technician-availabilities.*') ? 'active' : '' }}">
                            <i class="fas fa-user-clock"></i><span class="menu-label">Ketersediaan Teknisi</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- KELOLA AKUN INTERNAL --}}
            <div class="nav-item">
                <a href="{{ route('akun-internal.index') }}"
                   class="{{ request()->routeIs('akun-internal.*') ? 'active' : '' }}">
                    <i class="fas fa-user-shield"></i>
                    <span class="menu-label">Kelola Akun Internal</span>
                </a>
            </div>
        @endif

        @if(Auth::check() && Auth::user()->level === 'pemilik_toko')
            <div class="nav-item">
                <a href="{{ route('pemilik.dashboard.aktivitas') }}" class="{{ request()->routeIs('pemilik.dashboard.aktivitas') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie"></i><span class="menu-label">Dashboard</span>
                </a>
            </div>

            <div class="nav-item">
                <button class="menu-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#menuLaporanPemilik" aria-expanded="{{ request()->routeIs('pemilik.laporan.*') ? 'true' : 'false' }}">
                    <i class="fas fa-chart-bar"></i>
                    <span class="menu-label">Laporan</span>
                    <i class="fas fa-chevron-down menu-arrow"></i>
                </button>

                <div class="collapse {{ request()->routeIs('pemilik.laporan.*') ? 'show' : '' }}" id="menuLaporanPemilik">
                    <div class="submenu">
                        <a href="{{ route('pemilik.laporan.operasional') }}" class="{{ request()->routeIs('pemilik.laporan.operasional') ? 'active' : '' }}">
                            <i class="fas fa-file-alt"></i><span class="menu-label">Laporan Operasional</span>
                        </a>
                        <a href="{{ route('pemilik.laporan.pembayaran') }}" class="{{ request()->routeIs('pemilik.laporan.pembayaran') ? 'active' : '' }}">
                            <i class="fas fa-money-bill-wave"></i><span class="menu-label">Laporan Pembayaran</span>
                        </a>
                        <a href="{{ route('pemilik.laporan.cetak') }}" class="{{ request()->routeIs('pemilik.laporan.cetak') ? 'active' : '' }}">
                            <i class="fas fa-print"></i><span class="menu-label">Cetak dan Unduh Laporan</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="nav-item">
                <a href="{{ route('pemilik.pemantauan.penugasan') }}" class="{{ request()->routeIs('pemilik.pemantauan.penugasan') ? 'active' : '' }}">
                    <i class="fas fa-tasks"></i><span class="menu-label">Penugasan dan Pengembalian</span>
                </a>
            </div>

            <div class="nav-item">
                <a href="{{ route('pemilik.rekap.teknisi') }}" class="{{ request()->routeIs('pemilik.rekap.teknisi') ? 'active' : '' }}">
                    <i class="fas fa-user-cog"></i><span class="menu-label">Rekap Pekerjaan Teknisi</span>
                </a>
            </div>

            <div class="nav-item">
                <a href="#"><i class="fas fa-cog"></i><span class="menu-label">Pengaturan</span></a>
            </div>
        @endif

    </nav>
</aside>

<header class="topbar">
    <button type="button" class="hamburger" id="toggleSidebar" aria-label="Buka atau tutup sidebar">
        <i class="fas fa-bars"></i>
    </button>

    <div class="top-title">SIMSERVIKOM</div>

    <div class="top-right">
        @if(Auth::check() && Auth::user()->level === 'pelanggan')
            <div class="notif-wrapper" id="notifWrapper">
                <button type="button" class="notif-bell-btn" id="notifBellBtn" aria-label="Notifikasi">
                    <i class="far fa-bell notification-icon"></i>
                    <span class="notif-badge" id="notifBadge" style="display:none;">0</span>
                </button>

                <div class="notif-dropdown" id="notifDropdown">
                    <div class="notif-dropdown-header">
                        <strong>Notifikasi</strong>
                        <a href="{{ route('notifikasi.index') }}">Lihat Semua</a>
                    </div>
                    <div class="notif-dropdown-body" id="notifDropdownBody">
                        <div class="notif-empty">Memuat...</div>
                    </div>
                </div>
            </div>
        @else
            <i class="far fa-bell notification-icon"></i>
        @endif

        <div class="user dropdown">
            <div class="user-icon"><i class="fas fa-circle-user"></i></div>
            <span class="user-name">{{ auth()->user()?->name ?? 'Admin' }}</span>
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
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>

@if(session('success'))
    <div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
@endif

@if(session('error'))
    <div class="container mt-3">
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
@endif

@if(session('berhasil'))
    <div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('berhasil') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
@endif

@if(session('gagal'))
    <div class="container mt-3">
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            {{ session('gagal') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
@endif

<main class="main">
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const body = document.body;
    const sidebar = document.getElementById('sidebar');
    const toggleButton = document.getElementById('toggleSidebar');
    const overlay = document.getElementById('sidebarOverlay');

    const isMobile = () => window.innerWidth <= 750;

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
                void sidebar.offsetWidth;
                sidebar.classList.add('animate-menu');
            } else {
                sidebar.classList.remove('animate-menu');
            }
        }
    });

    overlay.addEventListener('click', function () {
        body.classList.remove('mobile-sidebar-open');
    });

    sidebar.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            if (isMobile()) {
                body.classList.remove('mobile-sidebar-open');
            }
        });
    });

    window.addEventListener('resize', function () {
        if (!isMobile()) {
            body.classList.remove('mobile-sidebar-open');
        } else {
            body.classList.remove('sidebar-collapsed');
        }
    });

    sidebar.classList.add('animate-menu');
});
</script>

@if(Auth::check() && Auth::user()->level === 'pelanggan')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const bellBtn = document.getElementById('notifBellBtn');
    const dropdown = document.getElementById('notifDropdown');
    const badge = document.getElementById('notifBadge');
    const bodyBox = document.getElementById('notifDropdownBody');

    if (!bellBtn || !dropdown) return;

    function renderNotif(data) {
        if (data.unread > 0) {
            badge.textContent = data.unread;
            badge.style.display = 'inline-block';
        } else {
            badge.style.display = 'none';
        }

        if (!data.items || data.items.length === 0) {
            bodyBox.innerHTML = '<div class="notif-empty">Belum ada notifikasi.</div>';
            return;
        }

        bodyBox.innerHTML = data.items.map(item => `
            <a href="${item.url}" class="notif-item ${item.is_read ? '' : 'unread'}">
                <div class="notif-item-title">${item.title}</div>
                <div class="notif-item-msg">${item.message}</div>
                <div class="notif-item-time">${item.time}</div>
            </a>
        `).join('');
    }

    function loadNotif() {
        fetch("{{ route('notifikasi.dropdown') }}", {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(renderNotif)
        .catch(() => {
            bodyBox.innerHTML = '<div class="notif-empty">Gagal memuat notifikasi.</div>';
        });
    }

    bellBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        dropdown.classList.toggle('show');
        if (dropdown.classList.contains('show')) {
            loadNotif();
        }
    });

    document.addEventListener('click', function (e) {
        if (!dropdown.contains(e.target) && e.target !== bellBtn) {
            dropdown.classList.remove('show');
        }
    });

    loadNotif();
    setInterval(loadNotif, 30000);
});
</script>
@endif

@stack('scripts')

</body>
</html>