
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIMSERVIKOM - Sistem Informasi Manajemen Servis Komputer</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --hijau: #075b32;
            --hijau-muda: #eaf4ed;
            --abu: #f5f6f5;
            --garis: #d9dfda;
            --teks: #252b27;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            color: var(--teks);
            background: #fff;
        }

        a {
            text-decoration: none;
        }

        
/* NAVBAR SIMSERVIKOM */
.navbar-sim {
    background: #fff;
    border-bottom: 1px solid #d9dfda;
    padding: 10px 3%;
    position: sticky;
    top: 0;
    z-index: 1000;
}

.navbar-sim .container-fluid {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

/* LOGO */
.brand-sim {
    display: flex;
    align-items: center;
    gap: 12px;
    color: #111;
    flex-shrink: 0;
}

.brand-sim:hover {
    color: #075b32;
}

.brand-sim i {
    font-size: 38px;
    color: #075b32;
}

.brand-sim strong {
    display: block;
    font-size: 21px;
    line-height: 1.2;
}

.brand-sim small {
    display: block;
    font-size: 11px;
    color: #555;
}

/* MENU TENGAH */
.nav-menu {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.nav-menu a {
    color: #252b27;
    padding: 9px 15px;
    border-radius: 5px;
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
}

.nav-menu a:hover,
.nav-menu a.active {
    background: #eeeeee;
    color: #075b32;
}

/* PENCARIAN DAN LOGIN */
.nav-right {
    display: flex;
    align-items: center;
    gap: 18px;
    flex-shrink: 0;
}

.search-box {
    position: relative;
    width: 190px;
}

.search-box input {
    width: 100%;
    border: 1px solid #bfc7c1;
    border-radius: 5px;
    padding: 8px 10px 8px 34px;
    font-size: 12px;
}

.search-box i {
    position: absolute;
    left: 11px;
    top: 9px;
    color: #555;
}

.btn-login {
    border: 1px solid #333;
    color: #222;
    padding: 8px 16px;
    border-radius: 5px;
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
}

.btn-login:hover {
    background: #075b32;
    border-color: #075b32;
    color: #fff;
}

.btn-register {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 10px 16px;
    border-radius: 5px;
    background: #075b37;
    color: white;
    text-decoration: none;
    font-weight: 600;
    transition: 0.3s;
}

.btn-register:hover {
    background: #034529;
    color: white;
}

/* RESPONSIVE */
@media (max-width: 900px) {
    .navbar-sim .container-fluid {
        flex-wrap: wrap;
    }

    .nav-menu {
        order: 3;
        width: 100%;
    }

    .nav-right {
        margin-left: auto;
    }
}

@media (max-width: 576px) {
    .nav-menu {
        justify-content: space-between;
    }

    .nav-menu a {
        padding: 7px;
        font-size: 11px;
    }

    .search-box {
        width: 140px;
    }

    .brand-sim strong {
        font-size: 17px;
    }

    .brand-sim small {
        font-size: 9px;
    }
}

        /* HERO */
        .hero-section {
            padding: 28px 5%;
            border-bottom: 1px solid var(--garis);
        }

        .hero-content {
            min-height: 205px;
            display: flex;
            align-items: center;
        }

        .hero-title {
            font-size: clamp(25px, 3vw, 34px);
            font-weight: 750;
            line-height: 1.2;
            margin-bottom: 12px;
        }

        .hero-description {
            font-size: 13px;
            line-height: 1.7;
            color: #555;
            max-width: 450px;
            margin-bottom: 18px;
        }

        .btn-ajukan {
            display: inline-block;
            background: var(--hijau);
            color: #fff;
            padding: 10px 25px;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 700;
        }

        .btn-ajukan:hover {
            background: #034523;
            color: #fff;
        }

        .hero-image {
            width: 100%;
            height: 205px;
            border-radius: 7px;
            overflow: hidden;
            background: #e9eeea;
        }

        .hero-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .carousel-control-prev,
        .carousel-control-next {
            width: 8%;
        }

        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            background-color: rgba(0,0,0,.55);
            border-radius: 50%;
            padding: 17px;
            background-size: 55%;
        }

        .carousel-indicators {
            margin-bottom: -22px;
        }

        .carousel-indicators [data-bs-target] {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: var(--hijau);
        }

        /* KEUNGGULAN */
        .feature-section {
            padding: 14px 4%;
            border-bottom: 1px solid var(--garis);
        }

        .feature-card {
            height: 100%;
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 14px;
            border: 1px solid #c9d0cb;
            border-radius: 7px;
            background: #fff;
            transition: .2s;
        }

        .feature-card:hover {
            border-color: var(--hijau);
            background: #f8fcf9;
        }

        .feature-card i {
            font-size: 35px;
            color: var(--hijau);
            min-width: 42px;
            text-align: center;
        }

        .feature-card h6 {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .feature-card p {
            font-size: 11px;
            line-height: 1.5;
            color: #555;
            margin: 0;
        }

        /* JENIS LAYANAN DAN ALUR */
        .main-section {
            padding: 25px 4%;
            border-bottom: 1px solid var(--garis);
        }

        .section-title {
            font-size: 19px;
            font-weight: 750;
            margin-bottom: 15px;
        }

        .service-card {
            height: 100%;
            text-align: center;
            padding: 18px 10px;
            border: 1px solid #c9d0cb;
            border-radius: 7px;
            transition: .2s;
        }

        .service-card:hover {
            border-color: var(--hijau);
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0,0,0,.06);
        }

        .service-card i {
            display: block;
            font-size: 40px;
            color: var(--hijau);
            margin-bottom: 10px;
        }

        .service-card h6 {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .service-card p {
            font-size: 11px;
            color: #555;
            margin: 0;
            line-height: 1.5;
        }

        .workflow {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 5px;
            padding: 15px 0;
        }

        .workflow-item {
            flex: 1;
            text-align: center;
        }

        .workflow-item i {
            display: block;
            font-size: 29px;
            color: var(--hijau);
            margin-bottom: 8px;
        }

        .workflow-item span {
            display: block;
            font-size: 10px;
            line-height: 1.4;
            font-weight: 600;
        }

        .workflow-arrow {
            font-size: 19px;
            color: #777;
        }

        .link-detail {
            font-size: 11px;
            color: var(--hijau);
            font-weight: 700;
        }

        /* TENTANG DAN FOOTER */
        .footer-section {
            padding: 22px 4%;
            background: #f8faf8;
        }

        .footer-title {
            font-size: 17px;
            font-weight: 750;
            margin-bottom: 14px;
        }

        .footer-about {
            display: flex;
            gap: 15px;
        }

        .footer-about-image {
            width: 125px;
            height: 105px;
            flex-shrink: 0;
            border: 1px solid #cbd3cd;
            border-radius: 5px;
            overflow: hidden;
        }

        .footer-about-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .footer-about p {
            font-size: 11px;
            line-height: 1.6;
            color: #555;
        }

        .btn-detail {
            display: inline-block;
            border: 1px solid #555;
            color: #222;
            padding: 6px 16px;
            border-radius: 4px;
            font-size: 11px;
        }

        .btn-detail:hover {
            background: var(--hijau);
            color: #fff;
            border-color: var(--hijau);
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            font-size: 11px;
            margin-bottom: 11px;
            color: #444;
        }

        .contact-item i {
            font-size: 16px;
            color: var(--hijau);
        }

        .map-box {
            height: 105px;
            border: 1px solid #cbd3cd;
            border-radius: 5px;
            overflow: hidden;
        }

        .map-box iframe {
            width: 100%;
            height: 100%;
            border: 0;
        }

        .copyright {
            padding: 12px;
            text-align: center;
            background: var(--hijau);
            color: #fff;
            font-size: 11px;
        }

        @media(max-width: 991px) {
            .navbar-sim .container-fluid {
                flex-wrap: wrap;
                gap: 12px;
            }

            .nav-menu {
                order: 3;
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
            }

            .hero-content {
                padding: 15px 0;
            }

            .hero-image {
                height: 190px;
            }
        }

        @media(max-width: 576px) {
            .brand-sim strong {
                font-size: 17px;
            }

            .brand-sim i {
                font-size: 30px;
            }

            .nav-menu {
                gap: 2px;
            }

            .nav-menu a {
                padding: 7px 9px;
                font-size: 11px;
            }

            .search-box {
                width: 100%;
            }

            .hero-section {
                padding: 20px 5%;
            }

            .hero-image {
                height: 180px;
                margin-top: 15px;
            }

            .workflow {
                flex-wrap: wrap;
            }

            .workflow-item {
                min-width: 28%;
                margin-bottom: 15px;
            }

            .workflow-arrow {
                display: none;
            }

            .footer-about {
                flex-wrap: wrap;
            }
        }


/* =====================================
   RESPONSIVE SIMSERVIKOM - MOBILE
===================================== */

/* Pengaturan dasar */
* {
    box-sizing: border-box;
}

html,
body {
    width: 100%;
    max-width: 100%;
    overflow-x: hidden;
}

img {
    max-width: 100%;
    height: auto;
}

/* Tablet dan HP */
@media (max-width: 768px) {

    body {
        font-size: 14px;
    }

    .container,
    .container-fluid {
        width: 100%;
        max-width: 100%;
        padding-left: 15px;
        padding-right: 15px;
    }

    /* NAVBAR */
    .navbar-sim {
        width: 100%;
        max-width: 100%;
        padding: 12px 15px;
        flex-wrap: wrap;
    }

    .navbar-sim .nav-right {
        width: 100%;
        max-width: 100%;
        flex-wrap: wrap;
        gap: 10px;
    }

    .search-box {
        width: 100%;
        max-width: 100%;
    }

    .search-box input {
        width: 100%;
        min-width: 0;
    }

    /* HERO */
    .hero-section {
        width: 100%;
        max-width: 100%;
        padding: 35px 18px;
    }

    .hero-section h1 {
        font-size: 27px;
        line-height: 1.3;
        overflow-wrap: break-word;
    }

    .hero-section p {
        font-size: 14px;
        line-height: 1.7;
    }

    .hero-section img {
        max-width: 100%;
        height: auto;
    }

    /* FEATURE DAN MAIN */
    .feature-section,
    .main-section,
    .footer-section {
        width: 100%;
        max-width: 100%;
        padding-left: 15px;
        padding-right: 15px;
    }

    /* Semua gambar */
    .feature-section img,
    .main-section img {
        width: 100%;
        max-width: 100%;
        height: auto;
        object-fit: cover;
    }

    /* Judul dan teks */
    h1 {
        font-size: 26px;
    }

    h2 {
        font-size: 22px;
    }

    h3 {
        font-size: 19px;
    }

    p {
        overflow-wrap: break-word;
    }

    /* Tombol */
    .btn {
        max-width: 100%;
        white-space: normal;
    }

    /* Footer */
    .footer-section {
        padding-top: 25px;
        padding-bottom: 25px;
    }
}

/* HP kecil */
@media (max-width: 480px) {

    .hero-section h1 {
        font-size: 24px;
    }

    .hero-section {
        padding: 28px 15px;
    }

    .navbar-sim {
        padding: 10px;
    }
}




    </style>
</head>

<body>


{{-- ================= NAVBAR ================= --}}
<nav class="navbar-sim">
    <div class="container-fluid">

        {{-- LOGO DAN NAMA --}}
        <a href="{{ route('beranda') }}" class="brand-sim">
            <i class="bi bi-pc-display"></i>

            <span>
                <strong>SIMSERVIKOM</strong>
                <small>Sistem Informasi Manajemen Servis Komputer</small>
            </span>
        </a>

        {{-- MENU NAVIGASI --}}
        <div class="nav-menu">

            <a href="{{ route('beranda') }}" class="active">
                Beranda
            </a>

            <a href="#layanan">
                Layanan
            </a>

            <a href="#tentang">
                Tentang
            </a>

        </div>

        {{-- PENCARIAN DAN LOGIN --}}
       <div class="nav-right">

    {{-- PENCARIAN --}}
    <div class="search-box">
        <i class="bi bi-search"></i>

        <input
            type="text"
            id="searchService"
            placeholder="Cari informasi...">
    </div>

    {{-- TOMBOL AKUN --}}
    @auth
        <a href="{{ url('/dashboard') }}" class="btn-login">
            <i class="bi bi-person-circle"></i>
            Akun
        </a>
    @else
        <a href="{{ route('login') }}" class="btn-login">
            <i class="bi bi-person"></i>
            Login
        </a>

        <a href="{{ route('register') }}" class="btn-register">
            <i class="bi bi-person-plus"></i>
            Daftar Akun
        </a>
    @endauth

</div>

</div>
</nav>

{{-- ================= HERO / BANNER ================= --}}
<section class="hero-section" id="beranda">

    <div class="row align-items-center">

        <div class="col-lg-5 hero-content">
            <div>
                <h1 class="hero-title">
                    Layanan Servis Komputer,<br>
                    Laptop, dan Printer
                </h1>

                <p class="hero-description">
                    Solusi perbaikan dan perawatan perangkat Anda
                    dengan teknisi berpengalaman, proses terstruktur,
                    dan layanan terpercaya.
                </p>

                @auth
                    <a href="{{ url('/pengajuan-servis/buat') }}" class="btn-ajukan">
                        Ajukan Servis
                    </a>
                @else
                    <a href="{{ url('/login') }}" class="btn-ajukan">
                        Ajukan Servis
                    </a>
                @endauth
            </div>
        </div>

        <div class="col-lg-7">

            <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">

                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#heroCarousel"
                        data-bs-slide-to="0" class="active"></button>

                    <button type="button" data-bs-target="#heroCarousel"
                        data-bs-slide-to="1"></button>

                    <button type="button" data-bs-target="#heroCarousel"
                        data-bs-slide-to="2"></button>
                </div>

                <div class="carousel-inner">

                    <div class="carousel-item active">
                        <div class="hero-image">
                            <img src="https://images.unsplash.com/photo-1587831990711-23ca6441447b?auto=format&fit=crop&w=1200&q=85"
                                alt="Layanan komputer">
                        </div>
                    </div>

                    <div class="carousel-item">
                        <div class="hero-image">
                            <img src="https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=1200&q=85"
                                alt="Teknisi komputer">
                        </div>
                    </div>

                    <div class="carousel-item">
                        <div class="hero-image">
                            <img src="https://images.unsplash.com/photo-1597872200969-2b65d56bd16b?auto=format&fit=crop&w=1200&q=85"
                                alt="Perangkat komputer">
                        </div>
                    </div>

                </div>

                <button class="carousel-control-prev" type="button"
                    data-bs-target="#heroCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>

                <button class="carousel-control-next" type="button"
                    data-bs-target="#heroCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>

            </div>

        </div>
    </div>
</section>


{{-- ================= KEUNGGULAN LAYANAN ================= --}}
<section class="feature-section">

    <div class="row g-2">

        <div class="col-lg-3 col-6">
            <div class="feature-card">
                <i class="bi bi-wrench-adjustable"></i>
                <div>
                    <h6>Layanan Servis</h6>
                    <p>Servis komputer, laptop, dan printer.</p>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="feature-card">
                <i class="bi bi-truck"></i>
                <div>
                    <h6>Penjemputan Perangkat</h6>
                    <p>Layanan penjemputan ke lokasi Anda.</p>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="feature-card">
                <i class="bi bi-box-seam"></i>
                <div>
                    <h6>Pengembalian Perangkat</h6>
                    <p>Pengambilan di toko atau pengiriman melalui kurir.</p>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="feature-card">
                <i class="bi bi-shield-check"></i>
                <div>
                    <h6>Layanan Terpercaya</h6>
                    <p>Ditangani oleh teknisi berpengalaman.</p>
                </div>
            </div>
        </div>

    </div>
</section>


{{-- ================= JENIS LAYANAN DAN ALUR ================= --}}
<section class="main-section" id="layanan">

    <div class="row g-4">

        {{-- JENIS LAYANAN --}}
        <div class="col-lg-7">

            <h2 class="section-title">Jenis Layanan Servis</h2>

            <div class="row g-2" id="serviceCards">

                <div class="col-md-4 service-item">
                    <div class="service-card">
                        <i class="bi bi-laptop"></i>
                        <h6>Servis Laptop</h6>
                        <p>Perbaikan dan perawatan laptop berbagai merek.</p>
                    </div>
                </div>

                <div class="col-md-4 service-item">
                    <div class="service-card">
                        <i class="bi bi-pc-display-horizontal"></i>
                        <h6>Servis Komputer Desktop</h6>
                        <p>Perbaikan dan perawatan komputer PC.</p>
                    </div>
                </div>

                <div class="col-md-4 service-item">
                    <div class="service-card">
                        <i class="bi bi-printer"></i>
                        <h6>Servis Printer</h6>
                        <p>Perbaikan masalah printer berbagai tipe.</p>
                    </div>
                </div>

            </div>

        </div>


        {{-- ALUR SERVIS --}}
        <div class="col-lg-5">

            <div class="d-flex justify-content-between align-items-center">
                <h2 class="section-title">Alur Layanan Servis</h2>
                <a href="#alur" class="link-detail">Lihat Selengkapnya</a>
            </div>

            <div class="workflow" id="alur">

                <div class="workflow-item">
                    <i class="bi bi-file-earmark-plus"></i>
                    <span>Ajukan<br>Servis</span>
                </div>

                <div class="workflow-arrow">→</div>

                <div class="workflow-item">
                    <i class="bi bi-gear"></i>
                    <span>Diagnosis<br>& Estimasi</span>
                </div>

                <div class="workflow-arrow">→</div>

                <div class="workflow-item">
                    <i class="bi bi-wrench"></i>
                    <span>Pengerjaan<br>Servis</span>
                </div>

                <div class="workflow-arrow">→</div>

                <div class="workflow-item">
                    <i class="bi bi-credit-card"></i>
                    <span>Pembayaran</span>
                </div>

                <div class="workflow-arrow">→</div>

                <div class="workflow-item">
                    <i class="bi bi-truck"></i>
                    <span>Pengembalian<br>Perangkat</span>
                </div>

            </div>

        </div>

    </div>
</section>


{{-- ================= TENTANG DAN KONTAK ================= --}}
<section class="footer-section" id="tentang">

    <div class="row g-4">

        {{-- TENTANG SIMSERVIKOM --}}
        <div class="col-lg-5">

            <h2 class="footer-title">Tentang SIMSERVIKOM</h2>

            <div class="footer-about">

                <div class="footer-about-image">
                    <img src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=500&q=80"
                        alt="Tentang SIMSERVIKOM">
                </div>

                <div>
                    <p>
                        SIMSERVIKOM adalah sistem informasi manajemen
                        layanan servis komputer, laptop, dan printer
                        yang membantu pelanggan mengajukan servis,
                        memantau proses perbaikan, serta mendapatkan
                        informasi layanan secara mudah dan terstruktur.
                    </p>

                    <a href="#layanan" class="btn-detail">
                        Selengkapnya
                    </a>
                </div>

            </div>

        </div>


        {{-- INFORMASI KONTAK --}}
        <div class="col-lg-3">

            <h2 class="footer-title">Informasi Kontak</h2>

            <div class="contact-item">
                <i class="bi bi-geo-alt-fill"></i>
                <span>Alamat toko: isi alamat SIMSERVIKOM</span>
            </div>

            <div class="contact-item">
                <i class="bi bi-telephone-fill"></i>
                <span>Nomor telepon: isi nomor toko</span>
            </div>

            <div class="contact-item">
                <i class="bi bi-envelope-fill"></i>
                <span>Isi email SIMSERVIKOM</span>
            </div>

            <div class="contact-item">
                <i class="bi bi-clock-fill"></i>
                <span>Buka: Senin - Sabtu<br>08.00 - 17.00</span>
            </div>

        </div>


        {{-- LOKASI TOKO --}}
        <div class="col-lg-4">

            <h2 class="footer-title">Lokasi Toko</h2>

            <div class="map-box">
                <iframe
                    src="https://maps.google.com/maps?q=Banjarbaru&t=&z=13&ie=UTF8&iwloc=&output=embed"
                    loading="lazy"
                    title="Peta lokasi Banjarbaru">
                </iframe>
            </div>

            <small class="text-muted">
                Peta sementara. Ganti dengan lokasi toko yang sebenarnya.
            </small>

        </div>

    </div>
</section>


{{-- COPYRIGHT --}}
<div class="copyright">
    © {{ date('Y') }} SIMSERVIKOM. Sistem Informasi Manajemen Servis Komputer.
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Pencarian jenis layanan
    const searchInput = document.getElementById('searchService');

    if (searchInput) {
        searchInput.addEventListener('input', function () {

            const keyword = this.value.toLowerCase();

            document.querySelectorAll('.service-item').forEach(function (item) {

                const text = item.innerText.toLowerCase();

                item.style.display = text.includes(keyword) ? '' : 'none';

            });

        });
    }
</script>

</body>
</html>
