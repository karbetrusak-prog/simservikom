@extends('layouts.app')

@section('content')

@php
    $step1 = $data['step1'] ?? [];
    $step2 = $data['step2'] ?? [];
    $step3 = $data['step3'] ?? [];

    $kelengkapanTerpilih = old(
        'kelengkapan',
        $step2['kelengkapan'] ?? []
    );

    $daftarKelengkapan = [
        'Charger',
        'Baterai',
        'Tas Laptop',
        'Kabel Power',
        'Mouse',
        'Keyboard',
        'Cartridge',
        'Kabel USB',
        'Lainnya'
    ];

    $jenisPerangkat = [
        'laptop' => 'Laptop',
        'komputer_desktop' => 'Komputer Desktop',
        'printer' => 'Printer'
    ];
@endphp

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    /* ================================
       TOKEN WARNA & PENGATURAN UTAMA
    ================================= */

    .pengajuan-wrapper {
        --hijau: #14804a;
        --hijau-tua: #0b3d2c;
        --hijau-hover: #0f6a3d;
        --mint: #e9f7ef;
        --mint-tipis: #f4faf6;
        --tinta: #14241b;
        --abu: #66756c;
        --garis: #e2ebe5;
        --kertas: #f8fbf9;

        width: 100%;
        max-width: 1050px;
        margin: 0 auto;
        padding: 5px 12px 36px;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
        color: var(--tinta);
        animation: fadeIn .45s ease;
    }

    .pengajuan-wrapper .form-control,
    .pengajuan-wrapper .form-select,
    .pengajuan-wrapper .btn {
        font-family: inherit;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* ================================
       HEADER
    ================================= */

    .pengajuan-header {
        position: relative;
        overflow: hidden;
        margin-bottom: 22px;
        padding: 30px 34px;
        border: 0;
        border-radius: 22px;
        background:
            radial-gradient(circle at 92% 8%, rgba(182,240,156,.28), transparent 38%),
            linear-gradient(125deg, #0b3d2c 0%, #0f5a3c 55%, #14804a 100%);
        box-shadow: 0 14px 34px rgba(11,61,44,.22);
    }

    .pengajuan-header::before {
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

    .pengajuan-header::after {
        content: "";
        position: absolute;
        width: 150px;
        height: 150px;
        right: 20px;
        bottom: -90px;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 50%;
        background: transparent;
        pointer-events: none;
    }

    .pengajuan-header h3 {
        position: relative;
        z-index: 1;
        margin-bottom: 8px;
        color: #fff;
        font-size: 27px;
        font-weight: 800;
        letter-spacing: -.02em;
    }

    .pengajuan-header p {
        position: relative;
        z-index: 1;
        max-width: 520px;
        margin: 0;
        color: rgba(255,255,255,.8);
        font-size: 14px;
        line-height: 1.65;
    }

    /* ================================
       STEPPER
    ================================= */

    .stepper {
        --sp: 14px;
        --seg: calc((100% - 2 * var(--sp)) / 4);

        position: relative;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 5px;
        margin-bottom: 22px;
        padding: 20px var(--sp);
        border: 1px solid var(--garis);
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 4px 18px rgba(20,70,45,.05);
    }

    /* jalur dasar */
    .stepper::before {
        content: "";
        position: absolute;
        top: 38px;
        left: calc(var(--sp) + var(--seg) / 2);
        width: calc(var(--seg) * 3);
        height: 3px;
        border-radius: 3px;
        background: var(--garis);
        z-index: 0;
    }

    /* jalur terisi sesuai langkah aktif */
    .stepper::after {
        content: "";
        position: absolute;
        top: 38px;
        left: calc(var(--sp) + var(--seg) / 2);
        width: 0;
        height: 3px;
        border-radius: 3px;
        background: var(--hijau);
        z-index: 0;
        transition: width .6s cubic-bezier(.22,.8,.3,1);
    }

    .stepper:has(.step-item:nth-child(2).active)::after { width: var(--seg); }
    .stepper:has(.step-item:nth-child(3).active)::after { width: calc(var(--seg) * 2); }
    .stepper:has(.step-item:nth-child(4).active)::after { width: calc(var(--seg) * 3); }

    .step-item {
        position: relative;
        z-index: 1;
        padding: 0 4px;
        text-align: center;
    }

    .step-number {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        margin: 0 auto 9px;
        border: 2px solid #d3dfd7;
        border-radius: 50%;
        background: #fff;
        color: #8a978f;
        font-size: 14px;
        font-weight: 700;
        transition: background .25s ease, border-color .25s ease, box-shadow .25s ease;
    }

    .step-item.completed .step-number {
        border-color: var(--hijau);
        background: var(--hijau);
        color: #fff;
    }

    .step-item.active .step-number {
        border-color: var(--hijau);
        background: var(--hijau);
        color: #fff;
        box-shadow: 0 0 0 5px rgba(20,128,74,.16);
    }

    .step-label {
        color: #86938b;
        font-size: 12px;
        font-weight: 500;
    }

    .step-item.active .step-label {
        color: var(--tinta);
        font-weight: 700;
    }

    .step-item.completed .step-label {
        color: var(--hijau);
        font-weight: 600;
    }

    /* ================================
       KARTU FORM
    ================================= */

    .form-card {
        overflow: hidden;
        border: 1px solid var(--garis);
        border-radius: 20px;
        background: #fff;
        box-shadow:
            0 1px 2px rgba(20,70,45,.04),
            0 14px 36px rgba(20,70,45,.07);
    }

    .form-card .card-header {
        display: flex;
        align-items: center;
        min-height: 64px;
        padding: 16px 26px;
        border: 0;
        border-bottom: 1px solid var(--garis);
        background: var(--mint-tipis);
        color: var(--tinta);
        font-size: 15px;
        font-weight: 700;
        letter-spacing: -.005em;
    }

    .form-card .card-header i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        margin-right: 12px !important;
        border-radius: 11px;
        background: var(--hijau);
        color: #fff;
        font-size: 16px;
        box-shadow: 0 5px 12px rgba(20,128,74,.28);
    }

    .form-card .card-body {
        padding: 30px 28px;
    }

    /* ================================
       INPUT
    ================================= */

    .form-label {
        display: inline-block;
        margin-bottom: 8px;
        color: var(--tinta);
        font-size: 13px;
        font-weight: 700;
    }

    .form-control,
    .form-select {
        width: 100%;
        min-height: 46px;
        padding: 10px 15px;
        border: 1.5px solid var(--garis);
        border-radius: 12px;
        background-color: var(--kertas);
        color: var(--tinta);
        font-size: 14px;
        transition: border-color .2s ease, box-shadow .2s ease, background-color .2s ease;
    }

    .form-control::placeholder {
        color: #a3aea7;
    }

    textarea.form-control {
        min-height: 100px;
        resize: vertical;
    }

    .form-control:hover,
    .form-select:hover {
        border-color: #b7d3c3;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--hijau);
        background-color: #fff;
        color: var(--tinta);
        box-shadow: 0 0 0 4px rgba(20,128,74,.13);
        outline: 0;
    }

    .optional-label {
        display: inline-block;
        margin-left: 6px;
        padding: 3px 8px;
        border-radius: 20px;
        background: #eef2ef;
        color: #738079;
        font-size: 10px;
        font-weight: 600;
        vertical-align: middle;
    }

    /* ================================
       KELENGKAPAN & METODE PENYERAHAN
    ================================= */

    .equipment-option {
        display: flex;
        align-items: center;
        min-height: 50px;
        height: calc(100% - 10px);
        margin-bottom: 10px;
        padding: 12px 15px;
        border: 1.5px solid var(--garis);
        border-radius: 13px;
        background: #fff;
        color: #33443a;
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
        transition: border-color .2s ease, background-color .2s ease, box-shadow .2s ease;
    }

    .equipment-option.h-100 {
        height: 100% !important;
        margin-bottom: 0;
        padding: 18px 18px;
    }

    /* kotak centang & radio kustom */
    .equipment-option input {
        appearance: none;
        -webkit-appearance: none;
        position: relative;
        flex: 0 0 auto;
        width: 21px;
        height: 21px;
        margin: 0 12px 0 0;
        border: 2px solid #c4d3c9;
        background-color: #fff;
        background-repeat: no-repeat;
        background-position: center;
        background-size: 13px;
        cursor: pointer;
        transition: background-color .15s ease, border-color .15s ease, box-shadow .15s ease;
    }

    .equipment-option input[type="checkbox"] {
        border-radius: 7px;
    }

    .equipment-option input[type="radio"] {
        border-radius: 50%;
    }

    .equipment-option input[type="checkbox"]:checked {
        border-color: var(--hijau);
        background-color: var(--hijau);
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath fill='none' stroke='%23fff' stroke-width='2.4' stroke-linecap='round' stroke-linejoin='round' d='M3.5 8.5l3 3 6-7'/%3E%3C/svg%3E");
    }

    .equipment-option input[type="radio"]:checked {
        border-color: var(--hijau);
        background-color: var(--hijau);
        box-shadow: inset 0 0 0 4px #fff;
    }

    .equipment-option input:focus-visible {
        outline: 3px solid rgba(20,128,74,.3);
        outline-offset: 2px;
    }

    .equipment-option:hover {
        border-color: #8fc4a5;
        background: var(--mint-tipis);
    }

    .equipment-option:has(input:checked) {
        border-color: var(--hijau);
        background: var(--mint);
        color: #0f5a37;
        box-shadow: 0 0 0 3px rgba(20,128,74,.1);
    }

    .equipment-option strong {
        color: var(--tinta);
        font-size: 14.5px;
    }

    .equipment-option strong i {
        color: var(--hijau);
    }

    .equipment-option .text-muted {
        color: var(--abu) !important;
        font-weight: 500;
        line-height: 1.5;
    }

    /* ================================
       JUDUL BAGIAN
    ================================= */

    .section-title {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--garis);
        color: var(--tinta);
        font-size: 16px;
        font-weight: 800;
        letter-spacing: -.01em;
    }

    .section-title i {
        color: var(--hijau);
        font-size: 18px;
    }

    /* sub judul di halaman konfirmasi */
    .form-card .card-body h6.fw-bold.text-success {
        display: flex;
        align-items: center;
        color: var(--hijau-tua) !important;
        font-size: 14.5px;
        font-weight: 800 !important;
    }

    .form-card .card-body h6.fw-bold.text-success i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        margin-right: 10px !important;
        border-radius: 9px;
        background: var(--mint);
        color: var(--hijau);
        font-size: 14px;
    }

    /* ================================
       RINGKASAN
    ================================= */

    .summary-item {
        height: 100%;
        margin-bottom: 12px;
        padding: 14px 17px;
        border: 1px solid var(--garis);
        border-left: 4px solid #a6d4b8;
        border-radius: 12px;
        background: var(--kertas);
        transition: border-color .2s ease, background-color .2s ease;
    }

    .summary-item:hover {
        border-left-color: var(--hijau);
        background: #fff;
    }

    .summary-label {
        margin-bottom: 5px;
        color: var(--abu);
        font-size: 11.5px;
        font-weight: 600;
    }

    .summary-value {
        color: var(--tinta);
        font-size: 14px;
        font-weight: 700;
        line-height: 1.55;
        overflow-wrap: anywhere;
        white-space: pre-line;
    }

    /* ================================
       PENJEMPUTAN
    ================================= */

    .pickup-section {
        display: none;
        margin-top: 18px;
        padding: 22px;
        border: 1px solid #cfe6d8;
        border-left: 4px solid var(--hijau);
        border-radius: 14px;
        background: var(--mint-tipis);
    }

    .pickup-section.show {
        display: block;
        animation: fadeIn .3s ease;
    }

    .pickup-section .section-title {
        font-size: 15px;
    }

    /* ================================
       ALERT
    ================================= */

    .alert {
        padding: 15px 18px;
        border: 1px solid transparent;
        border-radius: 14px;
        font-size: 13.5px;
        line-height: 1.6;
    }

    .alert-success {
        border-color: #bfe3cd;
        background: #eaf7ef;
        color: #0f5a37;
    }

    .alert-danger {
        border-color: #f2c9c9;
        background: #fdf0f0;
        color: #8f2323;
    }

    .alert-warning {
        border-color: #f1dfaa;
        background: #fff8e4;
        color: #7a5a06;
    }

    /* ================================
       TOMBOL
    ================================= */

    .btn {
        min-height: 44px;
        padding: 10px 20px;
        border-radius: 12px;
        font-size: 13.5px;
        font-weight: 700;
        transition: background-color .2s ease, border-color .2s ease, box-shadow .2s ease, transform .15s ease;
    }

    .btn-success {
        border-color: var(--hijau);
        background: var(--hijau);
        color: #fff;
        box-shadow: 0 6px 16px rgba(20,128,74,.25);
    }

    .btn-success:hover,
    .btn-success:focus {
        border-color: var(--hijau-hover);
        background: var(--hijau-hover);
        color: #fff;
        box-shadow: 0 8px 20px rgba(20,128,74,.32);
    }

    .btn-success .bi-arrow-right {
        display: inline-block;
        transition: transform .2s ease;
    }

    .btn-success:hover .bi-arrow-right {
        transform: translateX(3px);
    }

    .btn-outline-secondary {
        border: 1.5px solid #d3ddd7;
        background: #fff;
        color: #4d5d53;
    }

    .btn-outline-secondary:hover {
        border-color: #a9bbb0;
        background: var(--kertas);
        color: var(--tinta);
    }

    .btn:focus-visible {
        outline: 3px solid rgba(20,128,74,.35);
        outline-offset: 2px;
    }

    .btn:active {
        transform: scale(.98);
    }

    /* ================================
       MODAL (KONFIRMASI & BERHASIL)
    ================================= */

    .modal-konfirmasi .modal-content {
        border: 0;
        border-radius: 22px;
        box-shadow: 0 24px 60px rgba(11,61,44,.28);
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
    }

    .konfirmasi-ikon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 64px;
        height: 64px;
        margin-bottom: 18px;
        border-radius: 50%;
        background: #e9f7ef;
        color: #14804a;
        font-size: 28px;
        box-shadow: 0 0 0 8px rgba(20,128,74,.1);
    }

    .konfirmasi-judul {
        margin-bottom: 8px;
        color: #14241b;
        font-size: 19px;
        font-weight: 800;
        letter-spacing: -.01em;
    }

    .konfirmasi-teks {
        margin-bottom: 24px;
        color: #66756c;
        font-size: 14px;
        line-height: 1.65;
    }

    .modal-konfirmasi .btn {
        min-height: 44px;
        border-radius: 12px;
        font-family: inherit;
        font-size: 13.5px;
        font-weight: 700;
    }

    .modal-konfirmasi .btn-success {
        border-color: #14804a;
        background: #14804a;
        color: #fff;
    }

    .modal-konfirmasi .btn-success:hover {
        border-color: #0f6a3d;
        background: #0f6a3d;
        color: #fff;
    }

    /* ================================
       RESPONSIF
    ================================= */

    @media (max-width: 768px) {
        .pengajuan-wrapper {
            padding: 0 5px 24px;
        }

        .pengajuan-header {
            padding: 24px 22px;
            border-radius: 18px;
        }

        .stepper {
            --sp: 8px;
            padding: 18px var(--sp);
        }

        .stepper::before,
        .stepper::after {
            top: 35px;
        }

        .step-number {
            width: 36px;
            height: 36px;
        }

        .form-card .card-body {
            padding: 22px 20px;
        }
    }

    @media (max-width: 576px) {
        .pengajuan-wrapper {
            padding: 0 2px 20px;
        }

        .pengajuan-header {
            padding: 22px 20px;
        }

        .pengajuan-header h3 {
            font-size: 22px;
        }

        .pengajuan-header p {
            font-size: 12.5px;
        }

        .stepper {
            --sp: 4px;
            gap: 2px;
            padding: 16px var(--sp);
        }

        .stepper::before,
        .stepper::after {
            top: 30px;
        }

        .step-number {
            width: 30px;
            height: 30px;
            font-size: 12px;
        }

        .step-item.active .step-number {
            box-shadow: 0 0 0 4px rgba(20,128,74,.16);
        }

        .step-label {
            font-size: 9.5px;
            line-height: 1.4;
        }

        .form-card .card-header {
            min-height: 56px;
            padding: 13px 16px;
            font-size: 13px;
        }

        .form-card .card-header i {
            width: 32px;
            height: 32px;
        }

        .form-card .card-body {
            padding: 18px 15px;
        }

        .form-control,
        .form-select {
            min-height: 44px;
            font-size: 13px;
        }

        .pickup-section {
            padding: 16px;
        }

        .d-flex.justify-content-between.flex-wrap {
            gap: 10px !important;
        }

        .d-flex.justify-content-between.flex-wrap > a,
        .d-flex.justify-content-between.flex-wrap > form {
            width: 100%;
        }

        .d-flex.justify-content-between.flex-wrap > form .btn,
        .d-flex.justify-content-between.flex-wrap > a {
            width: 100%;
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

<div class="container-fluid py-4">
    <div class="pengajuan-wrapper">

        {{-- HEADER --}}
        <div class="pengajuan-header">
            <h3>Pengajuan Servis</h3>
            <p>Silakan lengkapi data pengajuan servis perangkat Anda.</p>
        </div>

        {{-- NOTIFIKASI BERHASIL ditampilkan sebagai modal di bagian bawah halaman --}}

        {{-- NOTIFIKASI GAGAL --}}
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-circle-fill me-2"></i>
                {{ session('error') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- VALIDASI --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data yang diisi:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- STEPPER --}}
        <div class="stepper">
            @foreach([
                1 => 'Data Pelanggan',
                2 => 'Data Perangkat',
                3 => 'Penyerahan',
                4 => 'Konfirmasi'
            ] as $nomor => $judul)

                <div class="step-item
                    {{ $step == $nomor ? 'active' : '' }}
                    {{ $step > $nomor ? 'completed' : '' }}">

                    <div class="step-number">
                        @if($step > $nomor)
                            <i class="bi bi-check-lg"></i>
                        @else
                            {{ $nomor }}
                        @endif
                    </div>

                    <div class="step-label">{{ $judul }}</div>
                </div>
            @endforeach
        </div>

        <div class="card form-card">

            {{-- JUDUL CARD --}}
            <div class="card-header">
                @if($step == 1)
                    <i class="bi bi-person me-2"></i>
                    Langkah 1 - Data Pelanggan
                @elseif($step == 2)
                    <i class="bi bi-laptop me-2"></i>
                    Langkah 2 - Data Perangkat
                @elseif($step == 3)
                    <i class="bi bi-truck me-2"></i>
                    Langkah 3 - Metode Penyerahan
                @else
                    <i class="bi bi-clipboard-check me-2"></i>
                    Langkah 4 - Konfirmasi Pengajuan
                @endif
            </div>

            <div class="card-body">

                {{-- LANGKAH 1: DATA PELANGGAN --}}
                @if($step == 1)

                    <form action="{{ route('pengajuan.storeStep1') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nama Pelanggan</label>
                            <input type="text"
                                   name="nama_pelanggan"
                                   class="form-control"
                                   value="{{ old('nama_pelanggan', $step1['nama_pelanggan'] ?? auth()->user()->name ?? '') }}"
                                   placeholder="Masukkan nama lengkap"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor Telepon</label>
                            <input type="text"
                                   name="nomor_telepon"
                                   class="form-control"
                                   value="{{ old('nomor_telepon', $step1['nomor_telepon'] ?? '') }}"
                                   placeholder="Contoh: 08xxxxxxxxxx"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat Pelanggan</label>
                            <textarea name="alamat"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Masukkan alamat lengkap"
                                      required>{{ old('alamat', $step1['alamat'] ?? '') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Keluhan / Kerusakan Perangkat</label>
                            <textarea name="keluhan"
                                      class="form-control"
                                      rows="4"
                                      placeholder="Jelaskan kerusakan atau kendala perangkat"
                                      required>{{ old('keluhan', $step1['keluhan'] ?? '') }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-success px-4">
                                Selanjutnya
                                <i class="bi bi-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </form>

                {{-- LANGKAH 2: DATA PERANGKAT --}}
                @elseif($step == 2)

                    <form action="{{ route('pengajuan.storeStep2') }}" method="POST">
                        @csrf

                        <h5 class="section-title">
                            <i class="bi bi-laptop"></i>
                            Informasi Perangkat
                        </h5>

                        <div class="mb-3">
                            <label class="form-label">Jenis Perangkat</label>

                            <select name="jenis_perangkat"
                                    class="form-select"
                                    required>
                                <option value="">-- Pilih Jenis Perangkat --</option>

                                @foreach($jenisPerangkat as $nilai => $label)
                                    <option value="{{ $nilai }}"
                                        {{ old('jenis_perangkat', $step2['jenis_perangkat'] ?? '') == $nilai ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Merek Perangkat
                                <span class="optional-label">Opsional</span>
                            </label>

                            <input type="text"
                                   name="merek_perangkat"
                                   class="form-control"
                                   value="{{ old('merek_perangkat', $step2['merek_perangkat'] ?? '') }}"
                                   placeholder="Contoh: Asus, Acer, Lenovo, HP">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Tipe / Model Perangkat
                                <span class="optional-label">Opsional</span>
                            </label>

                            <input type="text"
                                   name="model_perangkat"
                                   class="form-control"
                                   value="{{ old('model_perangkat', $step2['model_perangkat'] ?? '') }}"
                                   placeholder="Masukkan tipe atau model perangkat">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kelengkapan Perangkat</label>
                            <p class="text-muted small">
                                Pilih kelengkapan yang disertakan bersama perangkat.
                            </p>

                            <div class="row">
                                @foreach($daftarKelengkapan as $item)
                                    <div class="col-md-6">
                                        <label class="equipment-option">
                                            <input type="checkbox"
                                                   name="kelengkapan[]"
                                                   value="{{ $item }}"
                                                   {{ in_array($item, $kelengkapanTerpilih) ? 'checked' : '' }}>
                                            {{ $item }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">
                                Catatan Perangkat
                                <span class="optional-label">Opsional</span>
                            </label>

                            <textarea name="catatan_perangkat"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Tambahkan informasi lain jika diperlukan">{{ old('catatan_perangkat', $step2['catatan_perangkat'] ?? '') }}</textarea>
                        </div>

                        <div class="d-flex justify-content-between flex-wrap gap-2">
                            <a href="{{ route('pengajuan.step1') }}"
                               class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i>
                                Kembali
                            </a>

                            <button type="submit" class="btn btn-success px-4">
                                Selanjutnya
                                <i class="bi bi-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </form>

                {{-- LANGKAH 3: METODE PENYERAHAN --}}
                @elseif($step == 3)

                    <form action="{{ route('pengajuan.storeStep3') }}" method="POST">
                        @csrf

                        <h5 class="section-title">
                            <i class="bi bi-truck"></i>
                            Pilih Metode Penyerahan Perangkat
                        </h5>

                        <div class="row g-3 mb-3">

                            <div class="col-md-6">
                                <label class="equipment-option h-100">
                                    <input type="radio"
                                           name="metode_penyerahan"
                                           value="antar_ke_toko"
                                           {{ old('metode_penyerahan', $step3['metode_penyerahan'] ?? '') == 'antar_ke_toko' ? 'checked' : '' }}
                                           required>

                                    <div>
                                        <strong>
                                            <i class="bi bi-shop me-2"></i>
                                            Antar ke Toko
                                        </strong>
                                        <div class="text-muted small mt-1">
                                            Pelanggan mengantarkan perangkat langsung ke toko.
                                        </div>
                                    </div>
                                </label>
                            </div>

                            <div class="col-md-6">
                                <label class="equipment-option h-100">
                                    <input type="radio"
                                           name="metode_penyerahan"
                                           value="jemput_perangkat"
                                           {{ old('metode_penyerahan', $step3['metode_penyerahan'] ?? '') == 'jemput_perangkat' ? 'checked' : '' }}
                                           required>

                                    <div>
                                        <strong>
                                            <i class="bi bi-truck me-2"></i>
                                            Jemput Perangkat
                                        </strong>
                                        <div class="text-muted small mt-1">
                                            Pihak toko menjemput perangkat ke alamat pelanggan.
                                        </div>
                                    </div>
                                </label>
                            </div>

                        </div>

                        <div id="pickupSection"
                             class="pickup-section {{ old('metode_penyerahan', $step3['metode_penyerahan'] ?? '') == 'jemput_perangkat' ? 'show' : '' }}">

                            <h6 class="section-title">
                                <i class="bi bi-geo-alt"></i>
                                Informasi Penjemputan
                            </h6>

                            <div class="mb-3">
                                <label class="form-label">Alamat Penjemputan</label>

                                <textarea name="alamat_penjemputan"
                                          id="alamat_penjemputan"
                                          class="form-control"
                                          rows="3"
                                          placeholder="Masukkan alamat penjemputan">{{ old('alamat_penjemputan', $step3['alamat_penjemputan'] ?? $step1['alamat'] ?? '') }}</textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tanggal Penjemputan</label>

                                    <input type="date"
                                           name="tanggal_penjemputan"
                                           id="tanggal_penjemputan"
                                           class="form-control"
                                           min="{{ date('Y-m-d') }}"
                                           value="{{ old('tanggal_penjemputan', $step3['tanggal_penjemputan'] ?? '') }}">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Jam Penjemputan</label>

                                    <input type="time"
                                           name="jam_penjemputan"
                                           id="jam_penjemputan"
                                           class="form-control"
                                           value="{{ old('jam_penjemputan', $step3['jam_penjemputan'] ?? '') }}">
                                </div>
                            </div>

                            <div class="mb-2">
                                <label class="form-label">
                                    Catatan Penjemputan
                                    <span class="optional-label">Opsional</span>
                                </label>

                                <textarea name="catatan_penjemputan"
                                          class="form-control"
                                          rows="2"
                                          placeholder="Catatan tambahan jika ada">{{ old('catatan_penjemputan', $step3['catatan_penjemputan'] ?? '') }}</textarea>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between flex-wrap gap-2 mt-4">
                            <a href="{{ route('pengajuan.step2') }}"
                               class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i>
                                Kembali
                            </a>

                            <button type="submit" class="btn btn-success px-4">
                                Selanjutnya
                                <i class="bi bi-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </form>

                {{-- LANGKAH 4: KONFIRMASI --}}
                @elseif($step == 4)

                    <h5 class="section-title">
                        <i class="bi bi-clipboard-check"></i>
                        Periksa Kembali Data Pengajuan
                    </h5>

                    <p class="text-muted small mb-4">
                        Pastikan seluruh informasi berikut sudah benar sebelum mengirim pengajuan servis.
                    </p>

                    {{-- DATA PELANGGAN --}}
                    <h6 class="fw-bold text-success mb-3">
                        <i class="bi bi-person me-2"></i>
                        Data Pelanggan
                    </h6>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="summary-item">
                                <div class="summary-label">Nama Pelanggan</div>
                                <div class="summary-value">
                                    {{ $step1['nama_pelanggan'] ?? '-' }}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="summary-item">
                                <div class="summary-label">Nomor Telepon</div>
                                <div class="summary-value">
                                    {{ $step1['nomor_telepon'] ?? '-' }}
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="summary-item">
                                <div class="summary-label">Alamat Pelanggan</div>
                                <div class="summary-value">
                                    {{ $step1['alamat'] ?? '-' }}
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="summary-item">
                                <div class="summary-label">Keluhan / Kerusakan</div>
                                <div class="summary-value">
                                    {{ $step1['keluhan'] ?? '-' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- DATA PERANGKAT --}}
                    <h6 class="fw-bold text-success mt-4 mb-3">
                        <i class="bi bi-laptop me-2"></i>
                        Data Perangkat
                    </h6>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="summary-item">
                                <div class="summary-label">Jenis Perangkat</div>
                                <div class="summary-value">
                                    {{ $jenisPerangkat[$step2['jenis_perangkat'] ?? ''] ?? '-' }}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="summary-item">
                                <div class="summary-label">Merek Perangkat</div>
                                <div class="summary-value">
                                    {{ $step2['merek_perangkat'] ?? '-' ?: '-' }}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="summary-item">
                                <div class="summary-label">Tipe / Model</div>
                                <div class="summary-value">
                                    {{ $step2['model_perangkat'] ?? '-' ?: '-' }}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="summary-item">
                                <div class="summary-label">Kelengkapan</div>
                                <div class="summary-value">
                                    {{ !empty($step2['kelengkapan']) ? implode(', ', $step2['kelengkapan']) : '-' }}
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="summary-item">
                                <div class="summary-label">Catatan Perangkat</div>
                                <div class="summary-value">
                                    {{ $step2['catatan_perangkat'] ?? '-' ?: '-' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- METODE PENYERAHAN --}}
                    <h6 class="fw-bold text-success mt-4 mb-3">
                        <i class="bi bi-truck me-2"></i>
                        Metode Penyerahan
                    </h6>

                    <div class="row">
                        <div class="col-12">
                            <div class="summary-item">
                                <div class="summary-label">Metode Penyerahan</div>
                                <div class="summary-value">
                                    @if(($step3['metode_penyerahan'] ?? '') == 'antar_ke_toko')
                                        Antar langsung ke toko
                                    @elseif(($step3['metode_penyerahan'] ?? '') == 'jemput_perangkat')
                                        Penjemputan perangkat
                                    @else
                                        -
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if(($step3['metode_penyerahan'] ?? '') == 'jemput_perangkat')
                            <div class="col-12">
                                <div class="summary-item">
                                    <div class="summary-label">Alamat Penjemputan</div>
                                    <div class="summary-value">
                                        {{ $step3['alamat_penjemputan'] ?? '-' }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="summary-item">
                                    <div class="summary-label">Tanggal Penjemputan</div>
                                    <div class="summary-value">
                                        {{ $step3['tanggal_penjemputan'] ?? '-' }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="summary-item">
                                    <div class="summary-label">Jam Penjemputan</div>
                                    <div class="summary-value">
                                        {{ $step3['jam_penjemputan'] ?? '-' }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="summary-item">
                                    <div class="summary-label">Catatan Penjemputan</div>
                                    <div class="summary-value">
                                        {{ $step3['catatan_penjemputan'] ?? '-' ?: '-' }}
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- KONFIRMASI --}}
                    <div class="alert alert-warning mt-4">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <strong>Konfirmasi Pengajuan Servis</strong>
                        <p class="mb-0 mt-1">
                            Apakah data pengajuan servis ini sudah benar dan akan disimpan?
                        </p>
                    </div>

                    <div class="d-flex justify-content-between flex-wrap gap-2 mt-4">

                        <a href="{{ route('pengajuan.step3') }}"
                           class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali
                        </a>

                        <form action="{{ route('pengajuan.store') }}"
                              method="POST"
                              id="formKonfirmasi">
                            @csrf

                            <button type="submit"
                                    class="btn btn-success px-4">
                                <i class="bi bi-check-circle me-1"></i>
                                Simpan Pengajuan
                            </button>
                        </form>

                    </div>

                @endif

            </div>
        </div>
    </div>
</div>

{{-- MODAL KONFIRMASI SIMPAN --}}
@if($step == 4)
<div class="modal fade modal-konfirmasi"
     id="modalKonfirmasi"
     tabindex="-1"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center p-4 p-md-5">

                <div class="konfirmasi-ikon">
                    <i class="bi bi-clipboard-check"></i>
                </div>

                <h5 class="konfirmasi-judul">Simpan pengajuan servis?</h5>

                <p class="konfirmasi-teks">
                    Pastikan seluruh data sudah benar. Setelah disimpan,
                    pengajuan akan diteruskan ke pihak toko.
                </p>

                <div class="d-flex gap-2 justify-content-center">
                    <button type="button"
                            class="btn btn-outline-secondary px-4"
                            data-bs-dismiss="modal">
                        Periksa lagi
                    </button>

                    <button type="button"
                            class="btn btn-success px-4"
                            id="btnYaSimpan">
                        Ya, simpan
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>
@endif

{{-- MODAL BERHASIL --}}
@if(session('success'))
<div class="modal fade modal-konfirmasi"
     id="modalSukses"
     tabindex="-1"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center p-4 p-md-5">

                <div class="konfirmasi-ikon">
                    <i class="bi bi-check-lg"></i>
                </div>

                <h5 class="konfirmasi-judul">Pengajuan berhasil disimpan</h5>

                <p class="konfirmasi-teks">{{ session('success') }}</p>

                <div class="d-flex gap-2 justify-content-center">
                    <button type="button"
                            class="btn btn-outline-secondary px-4"
                            data-bs-dismiss="modal">
                        Tutup
                    </button>

                    <a href="{{ route('pengajuan.create') }}"
                       class="btn btn-success px-4">
                        Tambah pengajuan baru
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {

    /* =====================================
       PILIHAN METODE PENYERAHAN
    ===================================== */

    const radioMetode = document.querySelectorAll(
        'input[name="metode_penyerahan"]'
    );

    const pickupSection = document.getElementById('pickupSection');

    const alamat = document.getElementById('alamat_penjemputan');
    const tanggal = document.getElementById('tanggal_penjemputan');
    const jam = document.getElementById('jam_penjemputan');

    function aturPenjemputan() {

        const pilihan = document.querySelector(
            'input[name="metode_penyerahan"]:checked'
        );

        const aktif = pilihan &&
                      pilihan.value === 'jemput_perangkat';

        if (!pickupSection) return;

        pickupSection.classList.toggle('show', aktif);

        if (alamat) alamat.required = aktif;
        if (tanggal) tanggal.required = aktif;
        if (jam) jam.required = aktif;
    }

    radioMetode.forEach(function (radio) {
        radio.addEventListener('change', aturPenjemputan);
    });

    aturPenjemputan();


    /* =====================================
       MODAL KONFIRMASI SEBELUM SIMPAN
    ===================================== */

    const formKonfirmasi = document.getElementById('formKonfirmasi');
    const modalKonfirmasiEl = document.getElementById('modalKonfirmasi');

    if (formKonfirmasi && modalKonfirmasiEl) {

        // pindahkan modal ke body supaya selalu tampil di tengah layar
        document.body.appendChild(modalKonfirmasiEl);

        const modalKonfirmasi = new bootstrap.Modal(modalKonfirmasiEl);
        const btnYaSimpan = document.getElementById('btnYaSimpan');

        formKonfirmasi.addEventListener('submit', function (event) {
            event.preventDefault();
            modalKonfirmasi.show();
        });

        btnYaSimpan.addEventListener('click', function () {
            btnYaSimpan.disabled = true;
            btnYaSimpan.textContent = 'Menyimpan...';
            formKonfirmasi.submit();
        });
    }


    /* =====================================
       MODAL BERHASIL
    ===================================== */

    const modalSuksesEl = document.getElementById('modalSukses');

    if (modalSuksesEl) {
        document.body.appendChild(modalSuksesEl);
        new bootstrap.Modal(modalSuksesEl).show();
    }

});
</script>

@endsection
