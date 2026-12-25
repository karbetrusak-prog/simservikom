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

    $notif = null;

    if (session('success')) {
        $notif = ['tipe' => 'success', 'pesan' => session('success')];
    } elseif (session('error')) {
        $notif = ['tipe' => 'error', 'pesan' => session('error')];
    } elseif ($errors->any()) {
        $notif = ['tipe' => 'validasi', 'daftar' => $errors->all()];
    }
@endphp

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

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
        padding: 5px clamp(2px, 2vw, 12px) 36px;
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

    .pengajuan-header {
        position: relative;
        overflow: hidden;
        margin-bottom: clamp(14px, 3vw, 22px);
        padding: clamp(20px, 4vw, 30px) clamp(18px, 4vw, 34px);
        border-radius: clamp(16px, 3vw, 22px);
        background:
            radial-gradient(circle at 92% 8%, rgba(182,240,156,.28), transparent 38%),
            linear-gradient(125deg, #0b3d2c 0%, #0f5a3c 55%, #14804a 100%);
        box-shadow: 0 14px 34px rgba(11,61,44,.22);
    }

    .pengajuan-header::before,
    .pengajuan-header::after {
        content: "";
        position: absolute;
        border: 1px solid rgba(255,255,255,.14);
        border-radius: 50%;
        pointer-events: none;
    }

    .pengajuan-header::before { width: 260px; height: 260px; right: -60px; bottom: -150px; }
    .pengajuan-header::after  { width: 150px; height: 150px; right: 20px; bottom: -90px; }

    .pengajuan-header h3 {
        position: relative;
        z-index: 1;
        margin-bottom: 8px;
        color: #fff;
        font-size: clamp(21px, 4.5vw, 27px);
        font-weight: 800;
        letter-spacing: -.02em;
    }

    .pengajuan-header p {
        position: relative;
        z-index: 1;
        max-width: 520px;
        margin: 0;
        color: rgba(255,255,255,.8);
        font-size: clamp(12.5px, 2.6vw, 14px);
        line-height: 1.65;
    }

    .stepper {
        --sp: 14px;
        --pad-y: 20px;
        --num: 40px;
        --seg: calc((100% - 2 * var(--sp)) / 4);
        --line-top: calc(var(--pad-y) + var(--num) / 2 - 1.5px);

        position: relative;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 5px;
        margin-bottom: clamp(14px, 3vw, 22px);
        padding: var(--pad-y) var(--sp);
        border: 1px solid var(--garis);
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 4px 18px rgba(20,70,45,.05);
    }

    .stepper::before,
    .stepper::after {
        content: "";
        position: absolute;
        top: var(--line-top);
        left: calc(var(--sp) + var(--seg) / 2);
        height: 3px;
        border-radius: 3px;
        z-index: 0;
    }

    .stepper::before { width: calc(var(--seg) * 3); background: var(--garis); }

    .stepper::after {
        width: 0;
        background: var(--hijau);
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
        width: var(--num);
        height: var(--num);
        margin: 0 auto 9px;
        border: 2px solid #d3dfd7;
        border-radius: 50%;
        background: #fff;
        color: #8a978f;
        font-size: 14px;
        font-weight: 700;
        transition: background .25s ease, border-color .25s ease, box-shadow .25s ease;
    }

    .step-item.completed .step-number,
    .step-item.active .step-number {
        border-color: var(--hijau);
        background: var(--hijau);
        color: #fff;
    }

    .step-item.active .step-number {
        box-shadow: 0 0 0 5px rgba(20,128,74,.16);
    }

    .step-label {
        color: #86938b;
        font-size: 12px;
        font-weight: 500;
    }

    .step-item.active .step-label { color: var(--tinta); font-weight: 700; }
    .step-item.completed .step-label { color: var(--hijau); font-weight: 600; }

    .form-card {
        overflow: hidden;
        border: 1px solid var(--garis);
        border-radius: clamp(16px, 3vw, 20px);
        background: #fff;
        box-shadow: 0 1px 2px rgba(20,70,45,.04), 0 14px 36px rgba(20,70,45,.07);
    }

    .form-card .card-header {
        display: flex;
        align-items: center;
        min-height: 64px;
        padding: 16px clamp(14px, 3vw, 26px);
        border: 0;
        border-bottom: 1px solid var(--garis);
        background: var(--mint-tipis);
        color: var(--tinta);
        font-size: clamp(13px, 2.6vw, 15px);
        font-weight: 700;
    }

    .form-card .card-header i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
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
        padding: clamp(18px, 4vw, 30px) clamp(15px, 3.5vw, 28px);
    }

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

    .form-control::placeholder { color: #a3aea7; }

    textarea.form-control { min-height: 100px; resize: vertical; }

    .form-control:hover,
    .form-select:hover { border-color: #b7d3c3; }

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
        padding: 18px;
    }

    .equipment-option input {
        appearance: none;
        -webkit-appearance: none;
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
        transition: background-color .15s ease, border-color .15s ease;
    }

    .equipment-option input[type="checkbox"] { border-radius: 7px; }
    .equipment-option input[type="radio"] { border-radius: 50%; }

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

    .equipment-option:hover { border-color: #8fc4a5; background: var(--mint-tipis); }

    .equipment-option:has(input:checked) {
        border-color: var(--hijau);
        background: var(--mint);
        color: #0f5a37;
        box-shadow: 0 0 0 3px rgba(20,128,74,.1);
    }

    .equipment-option strong { color: var(--tinta); font-size: 14.5px; }
    .equipment-option strong i { color: var(--hijau); }

    .equipment-option .text-muted {
        color: var(--abu) !important;
        font-weight: 500;
        line-height: 1.5;
    }

    .section-title {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--garis);
        color: var(--tinta);
        font-size: clamp(14.5px, 3vw, 16px);
        font-weight: 800;
        letter-spacing: -.01em;
    }

    .section-title i { color: var(--hijau); font-size: 18px; }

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

    .summary-item:hover { border-left-color: var(--hijau); background: #fff; }

    .summary-label { margin-bottom: 5px; color: var(--abu); font-size: 11.5px; font-weight: 600; }

    .summary-value {
        color: var(--tinta);
        font-size: 14px;
        font-weight: 700;
        line-height: 1.55;
        overflow-wrap: anywhere;
        white-space: pre-line;
    }

    .pickup-section {
        display: none;
        margin-top: 18px;
        padding: clamp(16px, 3vw, 22px);
        border: 1px solid #cfe6d8;
        border-left: 4px solid var(--hijau);
        border-radius: 14px;
        background: var(--mint-tipis);
    }

    .pickup-section.show { display: block; animation: fadeIn .3s ease; }
    .pickup-section .section-title { font-size: 15px; }

    .map-container {
        width: 100%;
        height: 380px;
        border-radius: 14px;
        border: 1px solid var(--garis);
        background: #e5e3df;
        margin-bottom: 8px;
        position: relative;
        overflow: hidden;
        cursor: crosshair;
        touch-action: manipulation;
    }

    .map-search-row {
        display: flex;
        gap: 8px;
        margin-bottom: 10px;
        align-items: center;
    }

    #pacContainer {
        flex: 1;
        width: 100%;
    }
    #pacContainer place-autocomplete-element,
    #pacContainer .place-autocomplete-element {
        width: 100%;
        display: block;
        --gmp-input-border-radius: 12px;
        --gmp-input-height: 46px;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
    }

    .map-accuracy-box {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 12px;
        color: #14532d;
        margin-bottom: 12px;
    }
    .map-accuracy-box strong { color: #065f46; }
    .map-coords-info {
        font-size: 11.5px;
        color: #6b7280;
        margin-top: -4px;
        margin-bottom: 12px;
    }

    .alert {
        padding: 15px 18px;
        border: 1px solid transparent;
        border-radius: 14px;
        font-size: 13.5px;
        line-height: 1.6;
    }

    .alert-warning { border-color: #f1dfaa; background: #fff8e4; color: #7a5a06; }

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

    .btn-outline-secondary { border: 1.5px solid #d3ddd7; background: #fff; color: #4d5d53; }
    .btn-outline-secondary:hover { border-color: #a9bbb0; background: var(--kertas); color: var(--tinta); }

    .btn:focus-visible { outline: 3px solid rgba(20,128,74,.35); outline-offset: 2px; }
    .btn:active { transform: scale(.98); }

    .aksi {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }

    .aksi.aksi-end { justify-content: flex-end; }

    .swal2-popup {
        width: min(92vw, 430px);
        padding: 26px 22px 22px;
        border-radius: 22px;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
        box-shadow: 0 24px 60px rgba(11,61,44,.28);
    }

    .swal2-title { color: #14241b; font-size: clamp(17px, 4.5vw, 20px); font-weight: 800; }
    .swal2-html-container { color: #66756c; font-size: 14px; line-height: 1.65; }
    .swal2-styled { min-height: 44px; border-radius: 12px !important; font-size: 13.5px !important; font-weight: 700 !important; }
    .swal2-styled:focus { box-shadow: 0 0 0 4px rgba(20,128,74,.25) !important; }

    .swal-daftar-error {
        max-height: 220px;
        margin: 0;
        padding: 0 0 0 20px;
        overflow-y: auto;
        text-align: left;
    }

    .swal-daftar-error li { margin-bottom: 6px; }

    @media (min-width: 1400px) {
        .pengajuan-wrapper { max-width: 1120px; }
    }

    @media (max-width: 768px) {
        .stepper { --sp: 8px; --pad-y: 18px; --num: 36px; }
        .step-label { font-size: 11px; }
    }

    @media (max-width: 576px) {
        .stepper { --sp: 4px; --pad-y: 16px; --num: 30px; gap: 2px; }
        .step-number { font-size: 12px; margin-bottom: 7px; }
        .step-item.active .step-number { box-shadow: 0 0 0 4px rgba(20,128,74,.16); }
        .step-label { font-size: 10px; line-height: 1.35; }

        .form-card .card-header { min-height: 56px; }
        .form-card .card-header i { width: 32px; height: 32px; margin-right: 10px !important; }

        .form-control,
        .form-select { min-height: 46px; font-size: 16px; }

        .equipment-option { font-size: 13px; padding: 11px 12px; }
        .equipment-option.h-100 { padding: 15px; }

        .aksi { flex-direction: column-reverse; align-items: stretch; }
        .aksi .btn,
        .aksi > a,
        .aksi > form { width: 100%; }

        .summary-item { padding: 12px 14px; }

        .map-container { height: 280px; }
    }

    @media (max-width: 400px) {
        .step-label { display: none; }
        .stepper { --pad-y: 14px; }
        .step-number { margin-bottom: 0; }
        .section-title { font-size: 14px; }
    }

    @media (max-height: 480px) and (orientation: landscape) {
        .pengajuan-header { padding: 14px 20px; }
        .pengajuan-header p { display: none; }
        .swal2-popup { padding: 16px; }
    }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            animation-duration: .01ms !important;
            transition-duration: .01ms !important;
        }
    }
</style>

<div class="container-fluid py-4">
    <div class="pengajuan-wrapper">

        <div class="pengajuan-header">
            <h3>Pengajuan Servis</h3>
            <p>Silakan lengkapi data pengajuan servis perangkat Anda.</p>
        </div>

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
                                   inputmode="tel"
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

                        <div class="aksi aksi-end">
                            <button type="submit" class="btn btn-success px-4">
                                Selanjutnya
                                <i class="bi bi-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </form>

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
                                    <div class="col-12 col-sm-6 col-lg-4">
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

                        <div class="aksi">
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

                @elseif($step == 3)
                    <form action="{{ route('pengajuan.storeStep3') }}" method="POST" id="formStep3">
                        @csrf

                        <h5 class="section-title">
                            <i class="bi bi-truck"></i>
                            Pilih Metode Penyerahan Perangkat
                        </h5>

                        <div class="row g-3 mb-3">

                            <div class="col-12 col-md-6">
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

                            <div class="col-12 col-md-6">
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
                                Tentukan Lokasi Penjemputan
                            </h6>

                            <div class="map-search-row">
                                <div id="pacContainer"></div>
                            </div>

                            <div id="pickupMap" class="map-container"></div>

                            <div class="map-accuracy-box">
                                Klik peta atau pilih hasil pencarian untuk mendapatkan titik yang lebih akurat.
                                Anda juga bisa mengklik nama jalan/toko yang muncul di peta.
                            </div>

                            <div class="map-coords-info" id="mapCoords">
                                Koordinat terpilih: -
                            </div>

                            <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', $step3['latitude'] ?? '') }}">
                            <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $step3['longitude'] ?? '') }}">
                            <input type="hidden" name="kelurahan" id="kelurahan" value="{{ old('kelurahan', $step3['kelurahan'] ?? '') }}">
                            <input type="hidden" name="kecamatan" id="kecamatan" value="{{ old('kecamatan', $step3['kecamatan'] ?? '') }}">
                            <input type="hidden" name="kota" id="kota" value="{{ old('kota', $step3['kota'] ?? '') }}">
                            <input type="hidden" name="provinsi" id="provinsi" value="{{ old('provinsi', $step3['provinsi'] ?? '') }}">
                            <input type="hidden" name="kode_pos" id="kode_pos" value="{{ old('kode_pos', $step3['kode_pos'] ?? '') }}">

                            <div class="mb-3">
                                <label class="form-label">Alamat Penjemputan (Otomatis dari Peta)</label>
                                <textarea name="alamat_penjemputan"
                                          id="alamat_penjemputan"
                                          class="form-control"
                                          rows="2"
                                          placeholder="Klik titik di peta atau cari alamat...">{{ old('alamat_penjemputan', $step3['alamat_penjemputan'] ?? $step1['alamat'] ?? '') }}</textarea>
                                <small class="text-muted">Kolom ini terisi otomatis saat Anda memilih titik lokasi di peta Google Maps. Anda tetap bisa mengedit manual jika perlu.</small>
                            </div>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1 flex-wrap gap-2">
                                    <label class="form-label mb-0">
                                        Detail Alamat Tambahan / Patokan
                                        <span class="optional-label">Opsional</span>
                                    </label>
                                    <button type="button" id="btnUseCustomerAddress" class="btn btn-sm btn-outline-secondary py-1 px-2">
                                        <i class="bi bi-person-lines-fill me-1"></i> Gunakan Alamat Pelanggan
                                    </button>
                                </div>
                                <textarea name="patokan"
                                          id="patokan"
                                          class="form-control"
                                          rows="2"
                                          placeholder="Contoh: Pagar hitam, rumah sebelah warung, RT 02/RW 05, lantai 2, dll.">{{ old('patokan', $step3['patokan'] ?? '') }}</textarea>
                                <small class="text-muted">Isi jika titik pada peta kurang akurat, atau klik tombol "Gunakan Alamat Pelanggan" untuk menyalin alamat Anda ke kolom ini.</small>
                            </div>

                            <div class="row">
                                <div class="col-12 col-sm-6 mb-3">
                                    <label class="form-label">Tanggal Penjemputan</label>
                                    <input type="date" name="tanggal_penjemputan" id="tanggal_penjemputan"
                                           class="form-control" min="{{ date('Y-m-d') }}"
                                           value="{{ old('tanggal_penjemputan', $step3['tanggal_penjemputan'] ?? '') }}">
                                </div>
                                <div class="col-12 col-sm-6 mb-3">
                                    <label class="form-label">Jam Penjemputan</label>
                                    <input type="time" name="jam_penjemputan" id="jam_penjemputan"
                                           class="form-control"
                                           value="{{ old('jam_penjemputan', $step3['jam_penjemputan'] ?? '') }}">
                                </div>
                            </div>

                            <div class="mb-2">
                                <label class="form-label">Catatan Penjemputan <span class="optional-label">Opsional</span></label>
                                <textarea name="catatan_penjemputan" class="form-control" rows="2"
                                          placeholder="Catatan tambahan jika ada">{{ old('catatan_penjemputan', $step3['catatan_penjemputan'] ?? '') }}</textarea>
                            </div>
                        </div>

                        <div class="aksi mt-4">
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

                @elseif($step == 4)
                    <h5 class="section-title">
                        <i class="bi bi-clipboard-check"></i>
                        Periksa Kembali Data Pengajuan
                    </h5>

                    <p class="text-muted small mb-4">
                        Pastikan seluruh informasi berikut sudah benar sebelum mengirim pengajuan servis.
                    </p>

                    <h6 class="fw-bold text-success mb-3">
                        <i class="bi bi-person me-2"></i>
                        Data Pelanggan
                    </h6>

                    <div class="row">
                        <div class="col-12 col-md-6">
                            <div class="summary-item">
                                <div class="summary-label">Nama Pelanggan</div>
                                <div class="summary-value">{{ $step1['nama_pelanggan'] ?? '-' }}</div>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="summary-item">
                                <div class="summary-label">Nomor Telepon</div>
                                <div class="summary-value">{{ $step1['nomor_telepon'] ?? '-' }}</div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="summary-item">
                                <div class="summary-label">Alamat Pelanggan</div>
                                <div class="summary-value">{{ $step1['alamat'] ?? '-' }}</div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="summary-item">
                                <div class="summary-label">Keluhan / Kerusakan</div>
                                <div class="summary-value">{{ $step1['keluhan'] ?? '-' }}</div>
                            </div>
                        </div>
                    </div>

                    <h6 class="fw-bold text-success mt-4 mb-3">
                        <i class="bi bi-laptop me-2"></i>
                        Data Perangkat
                    </h6>

                    <div class="row">
                        <div class="col-12 col-md-6">
                            <div class="summary-item">
                                <div class="summary-label">Jenis Perangkat</div>
                                <div class="summary-value">{{ $jenisPerangkat[$step2['jenis_perangkat'] ?? ''] ?? '-' }}</div>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="summary-item">
                                <div class="summary-label">Merek Perangkat</div>
                                <div class="summary-value">{{ $step2['merek_perangkat'] ?? '-' ?: '-' }}</div>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="summary-item">
                                <div class="summary-label">Tipe / Model</div>
                                <div class="summary-value">{{ $step2['model_perangkat'] ?? '-' ?: '-' }}</div>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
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
                                <div class="summary-value">{{ $step2['catatan_perangkat'] ?? '-' ?: '-' }}</div>
                            </div>
                        </div>
                    </div>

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
                                    <div class="summary-value">{{ $step3['alamat_penjemputan'] ?? '-' }}</div>
                                </div>
                            </div>

                            @if(!empty($step3['patokan']))
                                <div class="col-12">
                                    <div class="summary-item">
                                        <div class="summary-label">Detail Alamat Tambahan / Patokan</div>
                                        <div class="summary-value">{{ $step3['patokan'] }}</div>
                                    </div>
                                </div>
                            @endif

                            <div class="col-12 col-md-6">
                                <div class="summary-item">
                                    <div class="summary-label">Tanggal Penjemputan</div>
                                    <div class="summary-value">{{ $step3['tanggal_penjemputan'] ?? '-' }}</div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="summary-item">
                                    <div class="summary-label">Jam Penjemputan</div>
                                    <div class="summary-value">{{ $step3['jam_penjemputan'] ?? '-' }}</div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="summary-item">
                                    <div class="summary-label">Catatan Penjemputan</div>
                                    <div class="summary-value">{{ $step3['catatan_penjemputan'] ?? '-' ?: '-' }}</div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="alert alert-warning mt-4">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <strong>Konfirmasi Pengajuan Servis</strong>
                        <p class="mb-0 mt-1">
                            Apakah data pengajuan servis ini sudah benar dan akan disimpan?
                        </p>
                    </div>

                    <div class="aksi mt-4">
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
                                    class="btn btn-success px-4 w-100">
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

<script>
document.addEventListener('DOMContentLoaded', function () {

    const adaSwal = typeof Swal !== 'undefined';

    const Alert = adaSwal ? Swal.mixin({
        confirmButtonColor: '#14804a',
        cancelButtonColor: '#6c7a72',
        heightAuto: false
    }) : null;

    function esc(teks) {
        const el = document.createElement('div');
        el.textContent = teks;
        return el.innerHTML;
    }

    const radioMetode = document.querySelectorAll('input[name="metode_penyerahan"]');
    const pickupSection = document.getElementById('pickupSection');
    const alamat = document.getElementById('alamat_penjemputan');
    const tanggal = document.getElementById('tanggal_penjemputan');
    const jam = document.getElementById('jam_penjemputan');

    function aturPenjemputan() {
        const pilihan = document.querySelector('input[name="metode_penyerahan"]:checked');
        const aktif = pilihan && pilihan.value === 'jemput_perangkat';

        if (!pickupSection) return;

        pickupSection.classList.toggle('show', aktif);

        if (alamat) alamat.required = aktif;
        if (tanggal) tanggal.required = aktif;
        if (jam) jam.required = aktif;

        if (aktif && typeof window.initPickupMap === 'function') {
            window.initPickupMap();
        }
    }

    radioMetode.forEach(function (radio) {
        radio.addEventListener('change', aturPenjemputan);
    });

    aturPenjemputan();

    const formKonfirmasi = document.getElementById('formKonfirmasi');

    if (formKonfirmasi && adaSwal) {
        formKonfirmasi.addEventListener('submit', function (event) {
            event.preventDefault();

            Alert.fire({
                icon: 'question',
                title: 'Simpan pengajuan servis?',
                text: 'Pastikan seluruh data sudah benar. Setelah disimpan, pengajuan akan diteruskan ke pihak toko.',
                showCancelButton: true,
                confirmButtonText: 'Ya, simpan',
                cancelButtonText: 'Periksa lagi',
                reverseButtons: true,
                focusCancel: true
            }).then(function (hasil) {
                if (!hasil.isConfirmed) return;

                Alert.fire({
                    title: 'Menyimpan pengajuan...',
                    text: 'Mohon tunggu sebentar.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: function () { Swal.showLoading(); }
                });

                formKonfirmasi.submit();
            });
        });
    }

    const notif = @json($notif);

    if (notif && adaSwal) {
        if (notif.tipe === 'success') {
            Alert.fire({
                icon: 'success',
                title: 'Pengajuan berhasil disimpan',
                text: notif.pesan,
                showCancelButton: true,
                confirmButtonText: 'Tambah pengajuan baru',
                cancelButtonText: 'Tutup',
                reverseButtons: true
            }).then(function (hasil) {
                if (hasil.isConfirmed) {
                    window.location.href = @json(route('pengajuan.create'));
                }
            });

        } else if (notif.tipe === 'error') {
            Alert.fire({
                icon: 'error',
                title: 'Terjadi kesalahan',
                text: notif.pesan,
                confirmButtonText: 'Mengerti'
            });

        } else if (notif.tipe === 'validasi') {
            Alert.fire({
                icon: 'warning',
                title: 'Periksa kembali data yang diisi',
                html: '<ul class="swal-daftar-error">' +
                      notif.daftar.map(function (e) {
                          return '<li>' + esc(e) + '</li>';
                      }).join('') +
                      '</ul>',
                confirmButtonText: 'Perbaiki data'
            });
        }
    }
});
</script>

@if($step == 3)
<script>
window.initPickupMap = function () {
    if (window.__pickupMapInitialized) return;
    window.__pickupMapInitialized = true;

    const mapDiv = document.getElementById('pickupMap');
    const pacContainer = document.getElementById('pacContainer');
    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    const alamatTextarea = document.getElementById('alamat_penjemputan');
    const patokanTextarea = document.getElementById('patokan');
    const coordsInfo = document.getElementById('mapCoords');
    const btnUseCustomer = document.getElementById('btnUseCustomerAddress');

    if (!mapDiv || !pacContainer) return;
    if (typeof google === 'undefined' || !google.maps) return;

    let map, marker, geocoder, geocodeTimeout, reverseTimeout;

    const startPos = {
        lat: parseFloat(latInput?.value) || -6.200000,
        lng: parseFloat(lngInput?.value) || 106.816666
    };

    map = new google.maps.Map(mapDiv, {
        center: startPos,
        zoom: 15,
        mapTypeId: 'roadmap',
        mapTypeControl: true,
        streetViewControl: true,
        fullscreenControl: true,
        zoomControl: true,
        gestureHandling: 'greedy',
        clickableIcons: false
    });

    marker = new google.maps.Marker({
        position: startPos,
        map: map,
        title: 'Lokasi Penjemputan',
        draggable: true
    });

    geocoder = new google.maps.Geocoder();

    google.maps.event.addListener(map, 'click', function (e) {
        if (e.latLng) {
            marker.setPosition(e.latLng);
            updateCoordsAndAddress(e.latLng);
        }
    });

    google.maps.event.addListener(marker, 'dragend', function () {
        const loc = marker.getPosition();
        if (loc) {
            updateCoordsAndAddress(loc);
        }
    });

    if (google.maps.places && google.maps.places.PlaceAutocompleteElement) {
        const placeAutocomplete = new google.maps.places.PlaceAutocompleteElement();
        placeAutocomplete.style.width = '100%';
        pacContainer.appendChild(placeAutocomplete);

        placeAutocomplete.addEventListener('gmp-select', async (event) => {
            const place = event.placePrediction.toPlace();
            await place.fetchFields({
                fields: ['location', 'formattedAddress', 'addressComponents', 'displayName']
            });
            if (!place.location) return;

            map.panTo(place.location);
            map.setZoom(17);
            marker.setPosition(place.location);
            latInput.value = place.location.lat();
            lngInput.value = place.location.lng();

            if (coordsInfo) {
                coordsInfo.textContent = 'Koordinat terpilih: ' +
                    place.location.lat().toFixed(6) + ', ' + place.location.lng().toFixed(6);
            }

            const nama = place.displayName?.text ? place.displayName.text + ', ' : '';
            alamatTextarea.value = (nama + (place.formattedAddress || '')).trim();

            if (place.addressComponents && place.addressComponents.length) {
                fillRegionComponents(place.addressComponents);
            } else {
                reverseGeocodeNominatim(place.location.lat(), place.location.lng());
            }
        });
    }

    if (btnUseCustomer) {
        btnUseCustomer.addEventListener('click', function () {
            const alamatPelanggan = @json($step1['alamat'] ?? '');
            if (alamatPelanggan) {
                patokanTextarea.value = alamatPelanggan;
                patokanTextarea.focus();
            }
        });
    }

    function reverseGeocodeNominatim(lat, lng) {
        const url = `{{ url('/api/reverse-geocode') }}?lat=${encodeURIComponent(lat)}&lon=${encodeURIComponent(lng)}`;

        alamatTextarea.value = 'Mencari alamat...';

        fetch(url, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data && data.display_name) {
                const a = data.address || {};

                let bagian = [];

                const road = a.road || a.pedestrian || a.neighbourhood || '';
                if (road) bagian.push(road);

                const desa = a.village || a.suburb || a.neighbourhood || a.hamlet || '';
                if (desa && desa !== road) bagian.push(desa);

                const kec = a.city_district || a.district || a.county || '';
                if (kec) bagian.push(kec);

                const kota = a.city || a.town || a.municipality || a.county || '';
                if (kota && kota !== kec) bagian.push(kota);

                const prov = a.state || a.region || '';
                if (prov) bagian.push(prov);

                const pos = a.postcode || '';
                if (pos) bagian.push(pos);

                const alamatLengkap = bagian.length
                    ? bagian.join(', ')
                    : data.display_name;

                alamatTextarea.value = alamatLengkap;

                if (a.village || a.suburb || a.neighbourhood) {
                    document.getElementById('kelurahan').value = a.village || a.suburb || a.neighbourhood;
                }
                if (a.city_district || a.district || a.county) {
                    document.getElementById('kecamatan').value = a.city_district || a.district || a.county;
                }
                if (a.city || a.town || a.municipality) {
                    document.getElementById('kota').value = a.city || a.town || a.municipality;
                }
                if (a.state || a.region) {
                    document.getElementById('provinsi').value = a.state || a.region;
                }
                if (a.postcode) {
                    document.getElementById('kode_pos').value = a.postcode;
                }
            } else {
                alamatTextarea.value = 'Lokasi terpilih (' +
                    Number(lat).toFixed(6) + ', ' + Number(lng).toFixed(6) + ')';
            }
        })
        .catch(() => {
            alamatTextarea.value = 'Lokasi terpilih (' +
                Number(lat).toFixed(6) + ', ' + Number(lng).toFixed(6) + ')';
        });
    }

    function updateCoordsAndAddress(latLng) {
        const lat = typeof latLng.lat === 'function' ? latLng.lat() : latLng.lat;
        const lng = typeof latLng.lng === 'function' ? latLng.lng() : latLng.lng();

        latInput.value = lat;
        lngInput.value = lng;

        if (coordsInfo) {
            coordsInfo.textContent = 'Koordinat terpilih: ' +
                Number(lat).toFixed(6) + ', ' + Number(lng).toFixed(6);
        }

        alamatTextarea.value = 'Mencari alamat...';

        clearTimeout(geocodeTimeout);
        geocodeTimeout = setTimeout(function () {
            if (geocoder) {
                geocoder.geocode({ location: latLng }, function (results, status) {
                    if (status === 'OK' && results && results[0]) {
                        setAlamatFromGeocode(results[0]);
                    } else {
                        reverseGeocodeNominatim(lat, lng);
                    }
                });
            } else {
                reverseGeocodeNominatim(lat, lng);
            }
        }, 350);
    }

    function setAlamatFromGeocode(res) {
        let namaJalan = '';
        (res.address_components || []).forEach(function (c) {
            if ((c.types || []).includes('route')) {
                namaJalan = c.long_name;
            }
        });

        let alamatLengkap = res.formatted_address || '';
        if (namaJalan && alamatLengkap && !alamatLengkap.toLowerCase().includes(namaJalan.toLowerCase())) {
            alamatLengkap = namaJalan + ', ' + alamatLengkap;
        }

        if (alamatLengkap) {
            alamatTextarea.value = alamatLengkap;
        }

        fillRegionComponents(res.address_components || []);
    }

    function fillRegionComponents(comp) {
        let kel = '', kec = '', kota = '', prov = '', pos = '';
        comp.forEach(function (c) {
            const types = c.types || [];
            const nama = c.longText || c.long_name || '';
            if (types.includes('administrative_area_level_4') || types.includes('sublocality_level_1')) kel = nama;
            if (types.includes('administrative_area_level_3')) kec = nama;
            if (types.includes('administrative_area_level_2') || types.includes('locality')) kota = nama;
            if (types.includes('administrative_area_level_1')) prov = nama;
            if (types.includes('postal_code')) pos = nama;
        });

        if (kel && document.getElementById('kelurahan')) document.getElementById('kelurahan').value = kel;
        if (kec && document.getElementById('kecamatan')) document.getElementById('kecamatan').value = kec;
        if (kota && document.getElementById('kota')) document.getElementById('kota').value = kota;
        if (prov && document.getElementById('provinsi')) document.getElementById('provinsi').value = prov;
        if (pos && document.getElementById('kode_pos')) document.getElementById('kode_pos').value = pos;
    }
};
</script>
<script>
(function loadGoogleMapsWhenNeeded() {
    if (window.__gmapsLoaded) return;
    window.__gmapsLoaded = true;

    const apiKey = @json(config('services.google_maps.api_key'));
    const script = document.createElement('script');
    script.src = `https://maps.googleapis.com/maps/api/js?key=${apiKey}&libraries=places,geocoding&loading=async&v=weekly`;
    script.async = true;
    script.defer = true;
    script.onload = function () {
        const pilihan = document.querySelector('input[name="metode_penyerahan"]:checked');
        if (pilihan && pilihan.value === 'jemput_perangkat') {
            window.initPickupMap();
        }
    };
    document.head.appendChild(script);
})();
</script>
@endif

@endsection