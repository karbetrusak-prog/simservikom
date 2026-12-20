<!DOCTYPE html>

<html lang="id">



<head>



    <meta charset="utf-8">



    <meta http-equiv="X-UA-Compatible" content="IE=edge">



    <meta name="viewport"

          content="width=device-width, initial-scale=1">



    <title>SIMSERVIKOM - Sistem Informasi Servis Komputer</title>





    <!-- Bootstrap -->

    <link rel="stylesheet"

          href="{{ asset('assets/css/bootstrap.min.css') }}">





    <!-- Google Font -->

    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700"

          rel="stylesheet">





    <!-- Ovio CSS -->

    <link rel="stylesheet"

          href="{{ asset('assets/dist/css/style.css') }}">



    <link rel="stylesheet"

          href="{{ asset('assets/dist/et-line-font/et-line-font.css') }}">



    <link rel="stylesheet"

          href="{{ asset('assets/dist/font-awesome/css/font-awesome.min.css') }}">





    <!-- =========================

         CUSTOM CSS SIMSERVIKOM

    ========================== -->

<style>



    /* ==================================================

       WARNA UTAMA SIMSERVIKOM

    ================================================== */



    :root {

        --hijau-tua: #073b35;

        --hijau: #0f766e;

        --hijau-hover: #12665d;

        --hijau-muda: #159c7c;

        --hijau-terang: #eef6f4;

        --putih: #ffffff;

    }





    /* ==================================================

       HEADER ATAS

    ================================================== */



    .main-header {

        background: var(--hijau-tua) !important;

        border: none !important;

    }





    /* Bagian logo / nama Pokdarwis */



    .main-header .logo {

        width: 230px !important;

        height: 80px !important;



        background: var(--hijau-tua) !important;

        color: var(--putih) !important;



        display: flex !important;

        align-items: center !important;

        justify-content: center !important;



        padding: 0 !important;

        margin: 0 !important;



        text-align: center !important;

    }





    /* Nama Pokdarwis */



    .nama-pokdarwis {

        width: 230px;

        height: 80px;



        display: flex;



        flex-direction: column;



        align-items: center;

        justify-content: center;



        color: var(--putih);



        font-size: 16px;

        font-weight: 600;



        line-height: 22px;



        text-align: center;



        margin: 0;

        padding: 0;

    }





    /* Navbar */



    .main-header .navbar {

        background: var(--hijau-tua) !important;

    }





    /* Tombol buka/tutup sidebar */



    .main-header .navbar .sidebar-toggle {

        color: var(--putih) !important;

    }





    .main-header .navbar .sidebar-toggle:hover {

        background: var(--hijau-hover) !important;

    }





    /* Menu Admin */



    .main-header .navbar-nav > li > a {

        color: var(--putih) !important;

    }





    .main-header .navbar-nav > li > a:hover {

        background: var(--hijau-hover) !important;

    }







    /* ==================================================

       SIDEBAR

    ================================================== */



    .main-sidebar {

        background: var(--hijau-tua) !important;

        border: none !important;

    }





    .main-sidebar .sidebar {

        background: var(--hijau-tua) !important;



        padding-top: 0 !important;

    }





    /* Semua tulisan menu */



    .main-sidebar .sidebar-menu > li > a {

        color: var(--putih) !important;

    }





    /* Hover menu */



    .main-sidebar .sidebar-menu > li > a:hover {

        background: var(--hijau-hover) !important;

        color: var(--putih) !important;

    }





    /* Menu aktif */



    .main-sidebar .sidebar-menu > li.active > a {

        background: var(--hijau) !important;



        color: var(--putih) !important;



        border-radius: 8px;



        margin-left: 10px;

        margin-right: 10px;

    }





    /* Header MENU UTAMA */



    .main-sidebar .sidebar-menu .header {

        color: #b8d8d2 !important;



        background: transparent !important;



        margin-top: 0 !important;



        padding-top: 9px !important;

        padding-bottom: 10px !important;

    }





    /* Jarak antara menu */



    .main-sidebar .sidebar-menu {

        padding-top: 10px;

    }







    /* ==================================================

       AREA CONTENT

    ================================================== */



    .content-wrapper {

        background: var(--hijau-terang) !important;

    }







    /* ==================================================

       TOMBOL PRIMARY

    ================================================== */



    .btn-primary {

        background-color: var(--hijau) !important;



        border-color: var(--hijau) !important;

    }





    .btn-primary:hover {

        background-color: var(--hijau-hover) !important;



        border-color: var(--hijau-hover) !important;

    }







    /* ==================================================

       BOX

    ================================================== */



    .box-primary {

        border-top-color: var(--hijau) !important;

    }







    /* ==================================================

       JUDUL

    ================================================== */



    .box-title {

        color: var(--hijau-tua);

    }







    /* ==================================================

       LINK

    ================================================== */



    a {

        color: var(--hijau);

    }





    a:hover {

        color: var(--hijau-hover);

    }



   /* SIDEBAR TOGGLE */

    .main-sidebar,

    .content-wrapper,

    .main-header .logo,

    .main-header .navbar {

        transition: all 0.3s ease !important;

    }



    /* SIDEBAR TERTUTUP */

    body.sidebar-tutup .main-sidebar {

        transform: translateX(-100%);

    }



    /* CONTENT MELEBAR */

    body.sidebar-tutup .content-wrapper {

        margin-left: 0 !important;

    }



    /* HEADER MELEBAR */

    body.sidebar-tutup .main-header .navbar {

        margin-left: 0 !important;

    }



    body.sidebar-tutup .main-header .logo {

        width: 0 !important;

        padding: 0 !important;

        overflow: hidden !important;

    }



    /* ALERT SISTEM */

    .alert-sistem {

        border: none !important;

        border-radius: 10px !important;

        padding: 13px 18px !important;

        margin-bottom: 20px !important;

        box-shadow: 0 4px 15px rgba(0,0,0,0.08);

        font-size: 14px;

    }



    .alert-sistem i {

        font-size: 18px;

        margin-right: 8px;

    }



    .alert-sistem .close {

        font-size: 22px;

        opacity: 0.7;

    }



    .alert-success.alert-sistem {

        background: #dff6e9 !important;

        color: #087443 !important;

        border-left: 5px solid #159c7c !important;

    }



    .alert-danger.alert-sistem {

        background: #fde2e2 !important;

        color: #b42318 !important;

        border-left: 5px solid #dc3545 !important;

    }



    .alert-warning.alert-sistem {

        background: #fff3cd !important;

        color: #856404 !important;

        border-left: 5px solid #ffc107 !important;

    }



    /* =========================

    KONFIRMASI LOGOUT

    ========================= */



    .logout-overlay {

        display: none;

        position: fixed;

        z-index: 99999;

        inset: 0;

        background: rgba(0,0,0,0.55);

        align-items: center;

        justify-content: center;

    }



    .logout-overlay.show {

        display: flex;

    }



    .logout-box {

        width: 360px;

        background: white;

        border-radius: 18px;

        padding: 30px;

        text-align: center;

        box-shadow: 0 15px 40px rgba(0,0,0,0.25);

        animation: logoutPop 0.25s ease;

    }



    .logout-icon {

        width: 65px;

        height: 65px;

        margin: 0 auto 15px;

        border-radius: 50%;

        background: #e8f5f2;

        color: #0f766e;

        display: flex;

        align-items: center;

        justify-content: center;

        font-size: 27px;

    }



    .logout-box h3 {

        margin: 0 0 10px;

        color: #073b35;

        font-weight: 600;

    }



    .logout-box p {

        color: #777;

        font-size: 14px;

        margin-bottom: 25px;

    }



    .logout-buttons {

        display: flex;

        justify-content: center;

        gap: 10px;

    }



    .btn-batal,

    .btn-keluar {

        border: none;

        padding: 10px 20px;

        border-radius: 8px;

        font-size: 13px;

        cursor: pointer;

        text-decoration: none !important;

    }



    .btn-batal {

        background: #e9ecef;

        color: #555 !important;

    }



    .btn-keluar {

        background: #0f766e;

        color: white !important;

    }



    .btn-keluar:hover {

        background: #073b35;

    }



    @keyframes logoutPop {

        from {

            opacity: 0;

            transform: scale(0.85);

        }



        to {

            opacity: 1;

            transform: scale(1);

        }

    }



/* =========================================

   RESPONSIVE HP - HEADER DIPERKECIL

\========================================= */



@media (max-width: 768px) {



    /* =====================================

       HEADER UTAMA

    ===================================== */



    .main-header {

        position: fixed !important;



        top: 0 !important;

        left: 0 !important;

        right: 0 !important;



        width: 100% !important;



        height: 50px !important;

        min-height: 50px !important;

        max-height: 50px !important;



        margin: 0 !important;

        padding: 0 !important;



        z-index: 9999 !important;



        overflow: visible !important;

    }





    /* =====================================

       LOGO DI HP

    ===================================== */



    .main-header .logo {

        display: none !important;



        width: 0 !important;

        height: 50px !important;



        min-height: 50px !important;

        max-height: 50px !important;



        padding: 0 !important;

        margin: 0 !important;



        overflow: hidden !important;

    }





    /* =====================================

       NAVBAR

    ===================================== */



    .main-header .navbar {

        position: absolute !important;



        top: 0 !important;

        left: 0 !important;

        right: 0 !important;



        width: 100% !important;



        height: 50px !important;

        min-height: 50px !important;

        max-height: 50px !important;



        margin: 0 !important;

        padding: 0 !important;



        background: var(--hijau-tua) !important;

    }





    /* =====================================

       TOMBOL 3 GARIS

    ===================================== */



    .main-header .navbar .sidebar-toggle {

        display: flex !important;



        align-items: center !important;

        justify-content: center !important;



        position: absolute !important;



        left: 0 !important;

        top: 0 !important;



        width: 55px !important;

        height: 50px !important;



        min-height: 50px !important;



        margin: 0 !important;

        padding: 0 !important;



        color: white !important;



        font-size: 20px !important;



        line-height: 50px !important;

    }





    .main-header .navbar .sidebar-toggle:hover {

        background: var(--hijau-hover) !important;

    }





    /* =====================================

       ADMIN KANAN

    ===================================== */



    .navbar-custom-menu {

        position: absolute !important;



        top: 0 !important;

        right: 0 !important;



        height: 50px !important;



        margin: 0 !important;

        padding: 0 !important;

    }





    .navbar-custom-menu .navbar-nav {

        height: 50px !important;



        margin: 0 !important;

    }





    .navbar-custom-menu .navbar-nav > li {

        height: 50px !important;

    }





    .navbar-custom-menu .navbar-nav > li > a {

        display: flex !important;



        align-items: center !important;



        height: 50px !important;



        min-height: 50px !important;



        padding: 0 12px !important;



        margin: 0 !important;



        color: white !important;



        font-size: 13px !important;



        line-height: 50px !important;



        white-space: nowrap !important;

    }





    /* =====================================

       SIDEBAR

    ===================================== */



    .main-sidebar {

    position: fixed !important;

    top: 50px !important;

    left: 0 !important;

    width: 230px !important;



    height: calc(100vh - 30px) !important;

    max-height: none !important;



    z-index: 9998 !important;

    overflow-y: auto !important;

    background-color: #073b35 !important;



    transform: translateX(0);

    transition: transform 0.3s ease !important;

}





    /* Sidebar tertutup */



    body.sidebar-tutup .main-sidebar {

        transform: translateX(-100%) !important;

    }





    /* =====================================

       CONTENT

    ===================================== */



    .content-wrapper {

        width: 100% !important;



        margin-left: 0 !important;



        padding-top: 50px !important;



        min-height: calc(100vh - 50px) !important;



        background: var(--hijau-terang) !important;

    }





    .content {

        width: 100% !important;



        padding: 12px !important;



        margin: 0 !important;

    }





    /* =====================================

       DASHBOARD ROW

    ===================================== */



    .content .row {

        width: 100% !important;



        margin-left: 0 !important;

        margin-right: 0 !important;

    }





    .content .row > [class*="col-"] {

        width: 100% !important;



        float: none !important;



        display: block !important;



        clear: both !important;



        padding-left: 0 !important;

        padding-right: 0 !important;



        margin-left: 0 !important;

        margin-right: 0 !important;

    }





    /* =====================================

       TABLE

    ===================================== */



    .table-responsive {

        width: 100% !important;



        overflow-x: auto !important;



        -webkit-overflow-scrolling: touch !important;

    }





    table {

        min-width: 650px !important;

    }





    /* =====================================

       FORM

    ===================================== */



    .form-control {

        width: 100% !important;



        max-width: 100% !important;



        font-size: 13px !important;

    }





    /* =====================================

       BOX

    ===================================== */



    .box {

        width: 100% !important;



        margin-bottom: 15px !important;



        border-radius: 12px !important;

    }





    /* =====================================

       BUTTON

    ===================================== */



    .btn {

        font-size: 12px !important;



        padding: 8px 12px !important;



        border-radius: 7px !important;

    }





    /* =====================================

       LOGOUT

    ===================================== */



    .logout-box {

        width: 90% !important;



        max-width: 350px !important;



        padding: 25px 20px !important;

    }



}

@media (max-width: 767px) {

    .sidebar-menu {

        margin-top: 0 !important;

        padding-top: 0 !important;

        transform: translateY(-140px);

    }

}



</style>



</head>





<body class="sidebar-mini">





<div class="wrapper">





    <!-- ==================================================

         HEADER

    =================================================== -->



    <header class="main-header dark-bg">





        <!-- =========================

             NAMA APLIKASI

        ========================== -->



        <a href="{{ url('/') }}"

           class="logo dark-bg">





            <span class="logo-lg">



                <strong class="nama-pokdarwis">



                    <span>

                        SIMSERVIKOM

                    </span>



                    <span>

                        SISTEM SERVIS KOMPUTER

                    </span>



                </strong>



            </span>





            <!-- Saat sidebar mengecil -->



            <span class="logo-mini">



                <strong style="color:white;">

                    PA

                </strong>



            </span>





        </a>







        <!-- =========================

             NAVBAR

        ========================== -->



        <nav class="navbar navbar-static-top"

             role="navigation">









            <!-- Tombol Sidebar -->

            <a href="javascript:void(0);"

                id="btnSidebar"

                class="sidebar-toggle"

                role="button">



                    <span class="sr-only">Toggle navigation</span>



            </a>



            <!-- Menu kanan -->



            <div class="navbar-custom-menu">



                <ul class="nav navbar-nav">





                    <!-- ADMIN -->



                    <li>



                        <a href="#">



                            <i class="fa fa-user"></i>



                            <span>{{ auth()->user()?->name ?? 'Admin' }}</span>



                        </a>



                    </li>





                </ul>



            </div>





        </nav>



    </header>







    <!-- ==================================================

         SIDEBAR

    =================================================== -->



    <aside class="main-sidebar dark-bg">





        <section class="sidebar">





            <ul class="sidebar-menu"

                data-widget="tree">





                                <!-- MENU UTAMA SIMSERVIKOM -->
                <li class="header">MENU UTAMA</li>

                <li class="{{ Request::is('dashboard*') ? 'active' : '' }}">
                    <a href="{{ url('/dashboard/admin') }}">
                        <i class="fa fa-dashboard"></i><span>Dashboard</span>
                    </a>
                </li>

                <li class="{{ Request::is('pengajuan-servis*') ? 'active' : '' }}">
                    <a href="{{ url('/pengajuan-servis/buat') }}">
                        <i class="fa fa-file-text"></i><span>Pengajuan Servis</span>
                    </a>
                </li>

                <li class="{{ Request::is('pemeriksaan-permintaan*') ? 'active' : '' }}">
                    <a href="{{ url('/pemeriksaan-permintaan') }}">
                        <i class="fa fa-check-square-o"></i><span>Pemeriksaan Permintaan</span>
                    </a>
                </li>

                <li class="{{ Request::is('penerimaan-perangkat*') ? 'active' : '' }}">
                    <a href="{{ url('/penerimaan-perangkat') }}">
                        <i class="fa fa-laptop"></i><span>Penerimaan Perangkat</span>
                    </a>
                </li>

                <li class="{{ Request::is('diagnosis*') ? 'active' : '' }}">
                    <a href="{{ url('/diagnosis') }}">
                        <i class="fa fa-search"></i><span>Diagnosis</span>
                    </a>
                </li>

                <li class="{{ Request::is('estimasi-biaya*') ? 'active' : '' }}">
                    <a href="{{ url('/estimasi-biaya') }}">
                        <i class="fa fa-calculator"></i><span>Estimasi Biaya</span>
                    </a>
                </li>

                <li class="{{ Request::is('persetujuan-estimasi*') ? 'active' : '' }}">
                    <a href="{{ url('/persetujuan-estimasi') }}">
                        <i class="fa fa-check"></i><span>Persetujuan Estimasi</span>
                    </a>
                </li>

                <li class="{{ Request::is('penugasan-teknisi*') ? 'active' : '' }}">
                    <a href="{{ url('/penugasan-teknisi') }}">
                        <i class="fa fa-users"></i><span>Penugasan Teknisi</span>
                    </a>
                </li>

                <li class="{{ Request::is('pengerjaan-servis*') ? 'active' : '' }}">
                    <a href="{{ url('/pengerjaan-servis') }}">
                        <i class="fa fa-wrench"></i><span>Pengerjaan Servis</span>
                    </a>
                </li>

                <li class="{{ Request::is('pembayaran-servis*') ? 'active' : '' }}">
                    <a href="{{ url('/pembayaran-servis') }}">
                        <i class="fa fa-money"></i><span>Pembayaran Servis</span>
                    </a>
                </li>

                <li class="{{ Request::is('pengembalian-perangkat*') ? 'active' : '' }}">
                    <a href="{{ url('/pengembalian-perangkat') }}">
                        <i class="fa fa-undo"></i><span>Pengembalian Perangkat</span>
                    </a>
                </li>

                <li class="{{ Request::is('riwayat-servis*') ? 'active' : '' }}">
                    <a href="{{ url('/riwayat-servis') }}">
                        <i class="fa fa-history"></i><span>Riwayat Servis</span>
                    </a>
                </li>

                <li class="header">PENGELOLAAN</li>

                <li class="{{ Request::is('master-data*') ? 'active' : '' }}">
                    <a href="{{ url('/master-data') }}">
                        <i class="fa fa-database"></i><span>Master Data</span>
                    </a>
                </li>

                <li class="{{ Request::is('laporan*') ? 'active' : '' }}">
                    <a href="{{ url('/laporan') }}">
                        <i class="fa fa-bar-chart"></i><span>Laporan</span>
                    </a>
                </li>

                <li class="{{ Request::is('pengaturan*') ? 'active' : '' }}">
                    <a href="{{ url('/pengaturan') }}">
                        <i class="fa fa-cog"></i><span>Pengaturan</span>
                    </a>
                </li>

                <li>
                    <form action="{{ route('logout') }}" method="POST" id="formLogout">
                        @csrf
                        <button type="submit" id="btnLogout"
                                style="background:none; border:none; color:white; padding:10px 15px;">
                            <i class="fa fa-sign-out"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </li>
            </ul>



        </section>



    </aside>







    <!-- ==================================================

         CONTENT

    =================================================== -->



    <div class="content-wrapper">





        <section class="content">



            @if(session('success'))

    <div class="alert alert-success alert-sistem">

        <i class="fa fa-check-circle"></i>

        <strong>Berhasil!</strong>

        {{ session('success') }}

        <button type="button" class="close" data-dismiss="alert">

            &times;

        </button>

    </div>

@endif



@if(session('error'))

    <div class="alert alert-danger alert-sistem">

        <i class="fa fa-times-circle"></i>

        <strong>Gagal!</strong>

        {{ session('error') }}

        <button type="button" class="close" data-dismiss="alert">

            &times;

        </button>

    </div>

@endif



@if(session('warning'))

    <div class="alert alert-warning alert-sistem">

        <i class="fa fa-exclamation-triangle"></i>

        <strong>Peringatan!</strong>

        {{ session('warning') }}

        <button type="button" class="close" data-dismiss="alert">

            &times;

        </button>

    </div>

@endif









@yield('content')



        </section>





    </div>





</div>







<!-- ==================================================

     JAVASCRIPT

\=================================================== -->



<script src="{{ asset('assets/js/jquery.min.js') }}"></script>



<script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>



<script src="{{ asset('assets/dist/js/ovio.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



<script>

document.addEventListener('DOMContentLoaded', function () {



    if (window.innerWidth <= 767) {

        document.body.classList.add('sidebar-tutup');

    }



});

</script>





<script>

document.addEventListener('DOMContentLoaded', function () {



    var tombol = document.getElementById('btnSidebar');



    tombol.addEventListener('click', function (e) {



        e.preventDefault();



        document.body.classList.toggle('sidebar-tutup');



    });



});

</script>



<script>

document.getElementById('btnLogout').addEventListener('click', function(e) {



    e.preventDefault();



    const urlLogout = this.href;



    Swal.fire({

        title: 'Konfirmasi Logout',

        text: 'Apakah Anda yakin ingin keluar dari sistem?',

        icon: 'warning',

        showCancelButton: true,

        confirmButtonText: 'Ya, Logout',

        cancelButtonText: 'Batal',

        confirmButtonColor: '#0f766e',

        cancelButtonColor: '#6c757d',

        reverseButtons: true,

        background: '#ffffff',

        color: '#073b35',

        allowOutsideClick: false

    }).then((result) => {



        if (result.isConfirmed) {

            window.location.href = urlLogout;

        }



    });



});

</script>





@if(session('login_success'))

<script>

document.addEventListener('DOMContentLoaded', function () {



    Swal.fire({

        icon: 'success',

        title: 'Login Berhasil!',

        text: '{{ session('login_success') }}',

        confirmButtonText: 'Mulai',

        confirmButtonColor: '#0f766e',

        timer: 3000,

        timerProgressBar: true

    });



});

</script>

@endif

@stack('scripts')

</body>



</html>