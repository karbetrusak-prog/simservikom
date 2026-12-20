
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrasi Pelanggan - SIMSERVIKOM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            background: #edf5f1;
            font-family: Arial, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .auth-wrapper {
            display: grid;
            grid-template-columns: 1fr 1.15fr;
            max-width: 1000px;
            width: 100%;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 30px #003d271c;
        }

        .auth-info {
            background: linear-gradient(145deg, #00452e, #087847);
            color: white;
            padding: 38px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 620px;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
        }

        .auth-info h2 {
            font-size: 26px;
            font-weight: bold;
            margin-top: 35px;
        }

        .feature {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-top: 20px;
        }

        .feature i {
            background: #ffffff20;
            border-radius: 8px;
            padding: 9px;
            font-size: 19px;
        }

        .auth-form {
            padding: 35px 45px;
        }

        .auth-form h3 {
            color: #075b37;
            font-weight: bold;
        }

        .form-label {
            font-size: 13px;
            font-weight: bold;
        }

        .form-control {
            padding: 11px;
            font-size: 14px;
            border-radius: 7px;
        }

        .form-control:focus {
            border-color: #087a48;
            box-shadow: 0 0 0 .2rem #087a4820;
        }

        .btn-green {
            background: #087647;
            color: white;
            border: none;
            padding: 11px;
            font-weight: bold;
        }

        .btn-green:hover {
            background: #045b35;
            color: white;
        }

        .auth-footer {
            font-size: 13px;
            text-align: center;
            margin-top: 20px;
        }

        @media(max-width: 768px) {
            .auth-wrapper { grid-template-columns: 1fr; }
            .auth-info { min-height: auto; padding: 25px; }
            .auth-info h2 { margin-top: 20px; }
            .auth-form { padding: 28px 22px; }
        }
    </style>
</head>

<body>

<div class="auth-wrapper">

    {{-- PANEL INFORMASI --}}
    <div class="auth-info">

        <div>
            <div class="brand">
                <i class="bi bi-pc-display"></i>
                SIMSERVIKOM
            </div>

            <small>Sistem Informasi Manajemen Servis Komputer</small>

            <h2>Daftar Akun Pelanggan</h2>

            <p class="mt-3">
                Buat akun untuk mengajukan servis, memantau status servis,
                dan mendapatkan informasi layanan.
            </p>

            <div class="feature">
                <i class="bi bi-tools"></i>
                <span>Pengajuan servis online</span>
            </div>

            <div class="feature">
                <i class="bi bi-clipboard-check"></i>
                <span>Pantau status servis</span>
            </div>

            <div class="feature">
                <i class="bi bi-clock-history"></i>
                <span>Riwayat servis</span>
            </div>

            <div class="feature">
                <i class="bi bi-bell"></i>
                <span>Informasi layanan</span>
            </div>
        </div>

        <small>© SIMSERVIKOM - Sistem Layanan Servis Komputer</small>
    </div>


    {{-- FORM REGISTRASI --}}
    <div class="auth-form">

        <div class="text-center mb-4">
            <h3>Registrasi Akun Pelanggan</h3>
            <small class="text-muted">
                Lengkapi data berikut untuk membuat akun SIMSERVIKOM.
            </small>
        </div>

        @if($errors->any())
            <div class="alert alert-danger small">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Lengkap *</label>
                <input type="text" name="name" class="form-control"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-control"
                    value="{{ old('email') }}"
                    placeholder="contoh@email.com" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor Telepon *</label>
                <input type="text" name="whatsapp" class="form-control"
                    value="{{ old('whatsapp') }}"
                    placeholder="Masukkan nomor telepon" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat *</label>
                <textarea name="address" class="form-control"
                    rows="2" placeholder="Masukkan alamat lengkap"
                    required>{{ old('address') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Kata Sandi *</label>
                <input type="password" name="password" class="form-control"
                    placeholder="Minimal 8 karakter" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Konfirmasi Kata Sandi *</label>
                <input type="password" name="password_confirmation"
                    class="form-control"
                    placeholder="Ulangi kata sandi" required>
            </div>

            <div class="form-check mb-3">
                <input type="checkbox" class="form-check-input"
                    id="setuju" required>
                <label class="form-check-label small" for="setuju">
                    Saya menyetujui Syarat dan Ketentuan yang berlaku.
                </label>
            </div>

            <button type="submit" class="btn btn-green w-100">
                <i class="bi bi-person-plus"></i> Daftar Akun
            </button>
        </form>

        <div class="auth-footer">
            Sudah punya akun?
            <a href="{{ route('login') }}">Login di sini</a>

            <div class="mt-3">
                <a href="{{ route('beranda') }}" class="text-muted">
                    Kembali ke Beranda
                </a>
            </div>
        </div>

    </div>
</div>

</body>
</html>
