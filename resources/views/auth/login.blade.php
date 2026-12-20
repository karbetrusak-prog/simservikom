
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - SIMSERVIKOM</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --green-dark: #003d27;
            --green-main: #087a4b;
            --green-light: #b9f6ca;
            --green-soft: #e4f8eb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 20px;
            overflow-x: hidden;
            position: relative;
            background:
                radial-gradient(circle at 15% 20%, #37d88b55, transparent 30%),
                radial-gradient(circle at 85% 80%, #a8f5c355, transparent 30%),
                linear-gradient(135deg, #003d27, #087a4b, #b9eecb);
        }

        /* BACKGROUND ORNAMENT */

        .glow {
            position: fixed;
            border-radius: 50%;
            filter: blur(3px);
            pointer-events: none;
            animation: floating 8s ease-in-out infinite;
        }

        .glow-one {
            width: 250px;
            height: 250px;
            background: #a5ffcb30;
            top: 5%;
            left: 5%;
        }

        .glow-two {
            width: 350px;
            height: 350px;
            background: #ffffff20;
            right: 4%;
            bottom: 5%;
            animation-delay: 2s;
        }

        .glow-three {
            width: 130px;
            height: 130px;
            background: #00ff9950;
            right: 25%;
            top: 10%;
            animation-delay: 4s;
        }

        @keyframes floating {
            0%, 100% {
                transform: translateY(0) translateX(0);
            }
            50% {
                transform: translateY(-25px) translateX(15px);
            }
        }

        /* LOGIN WRAPPER */

        .login-wrapper {
            width: 90%;
            max-width: 800px;
            min-height: 700px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            position: relative;
            z-index: 2;
            overflow: hidden;
            border-radius: 28px;
            background: #ffffff20;
            border: 1px solid #ffffff70;
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            box-shadow: 0 25px 80px #002d1f55;
            animation: appear .8s ease;
        }

        @keyframes appear {
            from {
                opacity: 0;
                transform: translateY(35px) scale(.97);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* PANEL KIRI */

        .login-info {
            position: relative;
            padding: 48px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            background: linear-gradient(
                145deg,
                #003d27ed,
                #087a4be8
            );
        }

        .login-info::before {
            content: "";
            position: absolute;
            width: 330px;
            height: 330px;
            border: 1px solid #ffffff25;
            border-radius: 50%;
            right: -120px;
            top: 80px;
        }

        .login-info::after {
            content: "";
            position: absolute;
            width: 230px;
            height: 230px;
            border: 1px solid #ffffff20;
            border-radius: 50%;
            right: -65px;
            top: 130px;
        }

        .info-content,
        .info-footer {
            position: relative;
            z-index: 2;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-icon {
            width: 55px;
            height: 55px;
            border-radius: 17px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 28px;
            color: white;
            background: #ffffff20;
            border: 1px solid #ffffff40;
            box-shadow: 0 5px 20px #00000020;
        }

        .brand h4 {
            margin: 0;
            font-size: 23px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .brand small {
            display: block;
            margin-top: 4px;
            font-size: 10px;
            opacity: .8;
        }

        .welcome-section {
            margin-top: 75px;
        }

        .welcome-badge {
            display: inline-block;
            padding: 7px 15px;
            border-radius: 30px;
            background: #ffffff20;
            border: 1px solid #ffffff35;
            font-size: 11px;
            letter-spacing: 1px;
            margin-bottom: 22px;
        }

        .welcome-section h1 {
            font-size: 36px;
            font-weight: 800;
            line-height: 1.3;
            margin-bottom: 17px;
        }

        .welcome-section h1 span {
            color: #a9ffca;
        }

        .welcome-section > p {
            font-size: 13px;
            line-height: 1.9;
            color: #e1f7e9;
            max-width: 360px;
        }

        .access-list {
            margin-top: 35px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .access-item {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 11px 13px;
            border-radius: 12px;
            background: #ffffff12;
            border: 1px solid #ffffff20;
            font-size: 12px;
            transition: .3s;
        }

        .access-item i {
            color: #a9ffca;
            font-size: 17px;
        }

        .access-item:hover {
            background: #ffffff28;
            transform: translateX(5px);
        }

        .info-footer {
            font-size: 11px;
            color: #d3f2df;
            border-top: 1px solid #ffffff25;
            padding-top: 20px;
        }

        /* PANEL KANAN */

        .login-form {
            padding: 55px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #ffffffd9;
            position: relative;
        }

        .form-heading {
            text-align: center;
            margin-bottom: 35px;
        }

        .form-heading .login-icon {
            width: 65px;
            height: 65px;
            margin: 0 auto 18px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 29px;
            background: linear-gradient(135deg, #087a4b, #31b875);
            box-shadow: 0 8px 20px #087a4b35;
        }

        .form-heading h3 {
            font-size: 27px;
            font-weight: 800;
            color: #075b37;
            margin-bottom: 8px;
        }

        .form-heading p {
            font-size: 12px;
            color: #82918a;
        }

        /* ALERT */

        .alert {
            font-size: 12px;
            border-radius: 12px;
        }

        /* INPUT */

        .form-label {
            font-size: 12px;
            font-weight: 600;
            color: #344b3e;
            margin-bottom: 9px;
        }

        .input-group-custom {
            position: relative;
            margin-bottom: 23px;
        }

        .input-icon {
            position: absolute;
            top: 50%;
            left: 16px;
            transform: translateY(-50%);
            z-index: 3;
            color: #70a68a;
            font-size: 17px;
            transition: .3s;
        }

        .form-control {
            height: 53px;
            padding: 12px 45px;
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            color: #234a35;
            border-radius: 12px !important;
            border: 1px solid #dcebe1;
            background: #f7fbf8;
            transition: .3s;
            box-shadow: none !important;
        }

        .form-control:focus {
            border-color: #159b61;
            background: white;
            box-shadow: 0 0 0 4px #159b611c !important;
        }

        .input-group-custom:focus-within .input-icon {
            color: #087a4b;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #79a28a;
            z-index: 4;
            cursor: pointer;
            font-size: 17px;
        }

        .password-toggle:hover {
            color: #087a4b;
        }

        /* CHECKBOX */

        .form-check-label {
            font-size: 11px;
            color: #6c8174;
        }

        .form-check-input:checked {
            background-color: #087a4b;
            border-color: #087a4b;
        }

        .forgot-link {
            color: #087a4b;
            font-size: 11px;
            text-decoration: none;
            font-weight: 600;
        }

        .forgot-link:hover {
            color: #003d27;
            text-decoration: underline;
        }

        /* BUTTON */

        .btn-green {
            height: 52px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(110deg, #006b3d, #10a765);
            color: white;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: .3px;
            box-shadow: 0 8px 20px #087a4b30;
            transition: .3s ease;
        }

        .btn-green:hover {
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 13px 25px #087a4b45;
            background: linear-gradient(110deg, #004d30, #087a4b);
        }

        .btn-green:active {
            transform: scale(.98);
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #9aa9a0;
            font-size: 11px;
            margin: 22px 0;
        }

        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #dce9e0;
        }

        .btn-register {
            height: 49px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            border: 1px solid #b9d9c5;
            border-radius: 12px;
            color: #087a4b;
            background: #f6fcf8;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: .3s;
        }

        .btn-register:hover {
            color: white;
            background: #087a4b;
            border-color: #087a4b;
            transform: translateY(-2px);
        }

        .back-home {
            margin-top: 28px;
            text-align: center;
        }

        .back-home a {
            color: #7a9383;
            text-decoration: none;
            font-size: 11px;
            transition: .3s;
        }

        .back-home a:hover {
            color: #087a4b;
        }

        /* RESPONSIVE */

        @media(max-width: 800px) {
            .login-wrapper {
                max-width: 520px;
                grid-template-columns: 1fr;
            }

            .login-info {
                min-height: auto;
                padding: 30px;
            }

            .welcome-section {
                margin-top: 40px;
            }

            .welcome-section h1 {
                font-size: 29px;
            }

            .access-list {
                margin-top: 22px;
            }

            .info-footer {
                margin-top: 30px;
            }

            .login-form {
                padding: 40px 30px;
            }
        }

        @media(max-width: 480px) {
            body {
                padding: 15px;
            }

            .login-wrapper {
                border-radius: 20px;
            }

            .login-info {
                padding: 25px;
            }

            .login-form {
                padding: 35px 23px;
            }

            .access-list {
                grid-template-columns: 1fr 1fr;
                gap: 8px;
            }

            .access-item {
                padding: 10px;
                font-size: 10px;
            }

            .welcome-section h1 {
                font-size: 26px;
            }

            .form-heading h3 {
                font-size: 24px;
            }
        }

        @media(prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }


/* =================================
   UKURAN LOGIN LEBIH KECIL
================================= */

body {
    padding: 15px;
}

.login-wrapper {
    width: 92%;
    max-width: 680px;
    min-height: 0;
    margin: auto;
    border-radius: 22px;
}

.login-info {
    padding: 28px;
}

.brand-icon {
    width: 45px;
    height: 45px;
    font-size: 23px;
}

.brand h4 {
    font-size: 19px;
}

.welcome-section {
    margin-top: 35px;
}

.welcome-section h1 {
    font-size: 29px;
    margin-bottom: 12px;
}

.welcome-section > p {
    font-size: 12px;
    line-height: 1.7;
}

.welcome-badge {
    margin-bottom: 15px;
    padding: 6px 12px;
}

.access-list {
    margin-top: 22px;
    gap: 9px;
}

.access-item {
    padding: 9px 11px;
    font-size: 11px;
}

.info-footer {
    padding-top: 13px;
}

.login-form {
    padding: 28px 30px;
}

.form-heading {
    margin-bottom: 22px;
}

.form-heading .login-icon {
    width: 50px;
    height: 50px;
    font-size: 23px;
    margin-bottom: 12px;
    border-radius: 15px;
}

.form-heading h3 {
    font-size: 23px;
}

.input-group-custom {
    margin-bottom: 16px;
}

.form-control {
    height: 44px;
    padding: 10px 42px;
}

.btn-green {
    height: 44px;
}

.divider {
    margin: 14px 0;
}

.btn-register {
    height: 42px;
}

.back-home {
    margin-top: 17px;
}

/* RESPONSIVE */
@media(max-width: 800px) {
    .login-wrapper {
        max-width: 480px;
        grid-template-columns: 1fr;
    }

    .login-info {
        padding: 25px;
    }

    .login-form {
        padding: 28px 25px;
    }

    .welcome-section {
        margin-top: 25px;
    }
}

    </style>
</head>

<body>

    <!-- BACKGROUND -->
    <div class="glow glow-one"></div>
    <div class="glow glow-two"></div>
    <div class="glow glow-three"></div>

    <div class="login-wrapper">

        <!-- PANEL INFORMASI -->
        <section class="login-info">

            <div class="info-content">

                <div class="brand">
                    <div class="brand-icon">
                        <i class="bi bi-pc-display"></i>
                    </div>

                    <div>
                        <h4>SIMSERVIKOM</h4>
                        <small>Sistem Informasi Manajemen Servis Komputer</small>
                    </div>
                </div>

                <div class="welcome-section">

                    <span class="welcome-badge">
                        <i class="bi bi-shield-check me-1"></i>
                        SISTEM PELAYANAN SERVIS
                    </span>

                    <h1>
                        Selamat Datang di
                        <span>SIMSERVIKOM</span>
                    </h1>

                    <p>
                        Kelola layanan servis komputer, laptop, dan printer
                        dengan lebih mudah, cepat, dan terorganisir.
                        Silakan masuk untuk melanjutkan.
                    </p>

                    <div class="access-list">

                        <div class="access-item">
                            <i class="bi bi-person"></i>
                            <span>Pelanggan</span>
                        </div>

                        <div class="access-item">
                            <i class="bi bi-shield-lock"></i>
                            <span>Admin</span>
                        </div>

                        <div class="access-item">
                            <i class="bi bi-calculator"></i>
                            <span>Kasir</span>
                        </div>

                        <div class="access-item">
                            <i class="bi bi-tools"></i>
                            <span>Teknisi</span>
                        </div>

                        <div class="access-item">
                            <i class="bi bi-person-badge"></i>
                            <span>Pemilik Toko</span>
                        </div>

                    </div>

                </div>

            </div>

            <div class="info-footer">
                <i class="bi bi-c-circle"></i>
                2026 SIMSERVIKOM. All Rights Reserved.
            </div>

        </section>


        <!-- FORM LOGIN -->
        <section class="login-form">

            <div class="form-heading">

                <div class="login-icon">
                    <i class="bi bi-person-lock"></i>
                </div>

                <h3>Login Sistem</h3>

                <p>Masukkan akun Anda untuk mengakses sistem.</p>

            </div>


            <!-- PESAN BERHASIL -->
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                </div>
            @endif


            <!-- PESAN ERROR -->
            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif


            <form method="POST" action="{{ route('login.process') }}">
                @csrf

                <!-- EMAIL / USERNAME -->
                <div class="mb-3">

                    <label class="form-label">
                        Email atau Username
                    </label>

                    <div class="input-group-custom">

                        <i class="bi bi-person input-icon"></i>

                        <input
                            type="text"
                            name="login"
                            class="form-control"
                            value="{{ old('login') }}"
                            placeholder="Masukkan email atau username"
                            autocomplete="username"
                            required
                        >

                    </div>

                </div>


                <!-- PASSWORD -->
                <div class="mb-3">

                    <label class="form-label">
                        Kata Sandi
                    </label>

                    <div class="input-group-custom">

                        <i class="bi bi-lock input-icon"></i>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            placeholder="Masukkan kata sandi"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            id="togglePassword"
                            aria-label="Tampilkan kata sandi"
                        >
                            <i class="bi bi-eye" id="passwordIcon"></i>
                        </button>

                    </div>

                </div>


                <!-- INGAT SAYA -->
                <div class="d-flex justify-content-between align-items-center mb-4">

                    <div class="form-check">
                        <input
                            type="checkbox"
                            class="form-check-input"
                            id="ingat"
                            name="remember"
                            value="1"
                        >

                        <label class="form-check-label" for="ingat">
                            Ingat saya
                        </label>
                    </div>

                    <a href="#" class="forgot-link">
                        Lupa kata sandi?
                    </a>

                </div>


                <!-- TOMBOL LOGIN -->
                <button type="submit" class="btn btn-green w-100">

                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    Masuk ke Sistem

                </button>

            </form>


            <div class="divider">
                ATAU
            </div>


            <!-- REGISTRASI -->
            <a href="{{ route('register') }}" class="btn-register">

                <i class="bi bi-person-plus"></i>
                Registrasi Akun Pelanggan

            </a>


            <!-- KEMBALI -->
            <div class="back-home">

                <a href="{{ route('beranda') }}">
                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali ke Beranda
                </a>

            </div>

        </section>

    </div>


    <!-- JAVASCRIPT -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const password = document.getElementById('password');
            const togglePassword = document.getElementById('togglePassword');
            const passwordIcon = document.getElementById('passwordIcon');

            togglePassword.addEventListener('click', function () {

                const isPassword = password.type === 'password';

                password.type = isPassword ? 'text' : 'password';

                passwordIcon.classList.toggle('bi-eye', !isPassword);
                passwordIcon.classList.toggle('bi-eye-slash', isPassword);

                togglePassword.setAttribute(
                    'aria-label',
                    isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
                );

            });

        });
    </script>

</body>
</html>
