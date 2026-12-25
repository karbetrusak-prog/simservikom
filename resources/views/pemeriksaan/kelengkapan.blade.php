@extends('layouts.app')

@section('content')

@include('components.notifikasi')

@php
    $cek = $pemeriksaan ?? null;
    $catatan = is_array($catatan ?? null) ? $catatan : [];
@endphp

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    .halaman-kelengkapan {
        --hijau: #14804a;
        --hijau-tua: #0b3d2c;
        --hijau-hover: #0f6a3d;
        --mint: #e9f7ef;
        --mint-tipis: #f4faf6;
        --tinta: #14241b;
        --abu: #66756c;
        --garis: #e2ebe5;
        --kertas: #f8fbf9;

        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
        color: var(--tinta);
        animation: masukHalaman .45s ease;
    }

    .halaman-kelengkapan .form-control,
    .halaman-kelengkapan .form-select,
    .halaman-kelengkapan .btn {
        font-family: inherit;
    }

    @keyframes masukHalaman {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .halaman-kelengkapan > div.mb-4:not(.card) {
        position: relative;
        overflow: hidden;
        padding: 28px 32px;
        border-radius: 22px;
        background:
            radial-gradient(circle at 92% 8%, rgba(182,240,156,.28), transparent 38%),
            linear-gradient(125deg, #0b3d2c 0%, #0f5a3c 55%, #14804a 100%);
        box-shadow: 0 14px 34px rgba(11,61,44,.22);
    }

    .halaman-kelengkapan > div.mb-4:not(.card)::before {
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

    .halaman-kelengkapan > div.mb-4:not(.card)::after {
        content: "";
        position: absolute;
        width: 150px;
        height: 150px;
        right: 20px;
        bottom: -90px;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 50%;
        pointer-events: none;
    }

    .halaman-kelengkapan > div.mb-4:not(.card) h4 {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        margin-bottom: 10px !important;
        color: #fff;
        font-size: 25px;
        font-weight: 800 !important;
        letter-spacing: -.02em;
    }

    .halaman-kelengkapan > div.mb-4:not(.card) h4 i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        width: 42px;
        height: 42px;
        margin-right: 14px !important;
        border-radius: 13px;
        background: rgba(255,255,255,.16);
        color: #fff !important;
        font-size: 20px;
    }

    .halaman-kelengkapan > div.mb-4:not(.card) small {
        position: relative;
        z-index: 1;
        display: block;
        color: rgba(255,255,255,.8) !important;
        font-size: 14px;
        line-height: 1.6;
    }

    .halaman-kelengkapan .card {
        overflow: hidden;
        border: 1px solid var(--garis) !important;
        border-radius: 20px;
        background: #fff;
        box-shadow:
            0 1px 2px rgba(20,70,45,.04),
            0 14px 36px rgba(20,70,45,.07) !important;
    }

    .halaman-kelengkapan .card-body {
        padding: 24px 26px;
    }

    .halaman-kelengkapan .card-header {
        display: flex;
        align-items: center;
        padding: 16px 26px !important;
        border-bottom: 1px solid var(--garis);
        background: var(--mint-tipis) !important;
    }

    .halaman-kelengkapan .card-header h6 {
        display: flex;
        align-items: center;
        color: var(--tinta);
        font-size: 15px;
        font-weight: 800 !important;
        letter-spacing: -.005em;
    }

    .halaman-kelengkapan .card-header h6 i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        margin-right: 12px !important;
        border-radius: 10px;
        background: var(--hijau);
        color: #fff !important;
        font-size: 15px;
        box-shadow: 0 5px 12px rgba(20,128,74,.28);
    }

    .halaman-kelengkapan .form-label {
        margin-bottom: 8px;
        color: var(--tinta);
        font-size: 13px;
        font-weight: 700 !important;
    }

    .halaman-kelengkapan .form-control,
    .halaman-kelengkapan .form-select {
        min-height: 46px;
        padding: 10px 15px;
        border: 1.5px solid var(--garis);
        border-radius: 12px;
        background-color: var(--kertas);
        color: var(--tinta);
        font-size: 14px;
        transition: border-color .2s ease, box-shadow .2s ease, background-color .2s ease;
    }

    .halaman-kelengkapan textarea.form-control {
        min-height: 110px;
        resize: vertical;
    }

    .halaman-kelengkapan .form-control::placeholder {
        color: #a3aea7;
    }

    .halaman-kelengkapan .form-control:hover,
    .halaman-kelengkapan .form-select:hover {
        border-color: #b7d3c3;
    }

    .halaman-kelengkapan .form-control:focus,
    .halaman-kelengkapan .form-select:focus {
        border-color: var(--hijau);
        background-color: #fff;
        box-shadow: 0 0 0 4px rgba(20,128,74,.13);
        outline: 0;
    }

    .halaman-kelengkapan .btn {
        min-height: 46px;
        padding: 10px 20px;
        border-radius: 12px;
        font-size: 13.5px;
        font-weight: 700;
        transition: background-color .2s ease, border-color .2s ease, box-shadow .2s ease, transform .15s ease;
    }

    .halaman-kelengkapan .btn-success {
        border-color: var(--hijau);
        background: var(--hijau);
        color: #fff;
        box-shadow: 0 6px 16px rgba(20,128,74,.25);
    }

    .halaman-kelengkapan .btn-success:hover,
    .halaman-kelengkapan .btn-success:focus {
        border-color: var(--hijau-hover);
        background: var(--hijau-hover);
        color: #fff;
        box-shadow: 0 8px 20px rgba(20,128,74,.32);
    }

    .halaman-kelengkapan .btn-outline-secondary {
        border: 1.5px solid #d3ddd7;
        background: #fff;
        color: #4d5d53;
    }

    .halaman-kelengkapan .btn-outline-secondary:hover {
        border-color: #a9bbb0;
        background: var(--kertas);
        color: var(--tinta);
    }

    .halaman-kelengkapan .btn:focus-visible {
        outline: 3px solid rgba(20,128,74,.35);
        outline-offset: 2px;
    }

    .halaman-kelengkapan .btn:active {
        transform: scale(.98);
    }

    .halaman-kelengkapan .table {
        margin-bottom: 0;
        border-color: transparent;
    }

    .halaman-kelengkapan .table > :not(caption) > * > * {
        padding: 13px 4px;
        border-width: 0 0 1px 0;
        border-color: var(--garis);
        background-color: transparent;
        box-shadow: none;
        vertical-align: top;
    }

    .halaman-kelengkapan .table tr:last-child > * {
        border-bottom: 0;
    }

    .halaman-kelengkapan .table th {
        padding-right: 16px;
        color: var(--abu);
        font-size: 13px;
        font-weight: 600;
    }

    .halaman-kelengkapan .table td {
        color: var(--tinta);
        font-size: 14px;
        font-weight: 700;
        line-height: 1.55;
        overflow-wrap: anywhere;
    }

    .halaman-kelengkapan .form-check {
        display: flex;
        align-items: stretch;
        min-height: 0;
        padding: 0 !important;
        border: 1.5px solid var(--garis) !important;
        border-radius: 14px !important;
        background: #fff;
        transition: border-color .2s ease, background-color .2s ease, box-shadow .2s ease;
    }

    .halaman-kelengkapan .form-check:hover {
        border-color: #8fc4a5 !important;
        background: var(--mint-tipis);
    }

    .halaman-kelengkapan .form-check:has(.form-check-input:checked) {
        border-color: var(--hijau) !important;
        background: var(--mint);
        box-shadow: 0 0 0 3px rgba(20,128,74,.1);
    }

    .halaman-kelengkapan .form-check .form-check-input {
        flex: 0 0 auto;
        align-self: center;
        float: none;
        width: 22px;
        height: 22px;
        margin: 0 0 0 18px;
        border: 2px solid #c4d3c9;
        border-radius: 7px;
        background-color: #fff;
        cursor: pointer;
    }

    .halaman-kelengkapan .form-check .form-check-input:checked {
        border-color: var(--hijau);
        background-color: var(--hijau);
    }

    .halaman-kelengkapan .form-check .form-check-input:focus {
        border-color: var(--hijau);
        box-shadow: 0 0 0 4px rgba(20,128,74,.18);
    }

    .halaman-kelengkapan .form-check .form-check-label {
        flex: 1;
        padding: 16px 18px 16px 14px;
        color: #33443a;
        font-size: 13.5px;
        font-weight: 600 !important;
        cursor: pointer;
    }

    .halaman-kelengkapan .form-check:has(.form-check-input:checked) .form-check-label {
        color: #0f5a37;
    }

    .halaman-kelengkapan hr {
        margin: 22px 0;
        border-color: var(--garis);
        opacity: 1;
    }

    .halaman-kelengkapan .badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 14px !important;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .halaman-kelengkapan .badge::before {
        content: "";
        flex: 0 0 auto;
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .halaman-kelengkapan .badge:has(i)::before {
        display: none;
    }

    .halaman-kelengkapan .badge i {
        margin-right: 0 !important;
    }

    .halaman-kelengkapan .badge.bg-secondary {
        background-color: #eceff1 !important;
        color: #55636b !important;
    }

    .halaman-kelengkapan .badge.bg-success {
        background-color: #e3f6ea !important;
        color: #11703f !important;
    }

    .halaman-kelengkapan .badge.bg-warning {
        background-color: #fff3d6 !important;
        color: #8a5a00 !important;
    }

    .halaman-kelengkapan .card-body.text-center > i.bi {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 78px;
        height: 78px;
        border-radius: 50%;
        background: var(--mint);
        color: var(--hijau) !important;
        font-size: 34px !important;
        box-shadow: 0 0 0 9px rgba(20,128,74,.08);
    }

    .halaman-kelengkapan .card-body.text-center h5 {
        margin-top: 22px !important;
        color: var(--tinta);
        font-size: 19px;
        font-weight: 800 !important;
        letter-spacing: -.01em;
    }

    .halaman-kelengkapan .card-body.text-center p {
        max-width: 460px;
        margin-right: auto;
        margin-left: auto;
        color: var(--abu) !important;
        font-size: 14px;
        line-height: 1.65;
    }

    /* MAP READ-ONLY */
    .map-container {
        width: 100%;
        height: 300px;
        border-radius: 14px;
        border: 1px solid var(--garis);
        overflow: hidden;
        background: #e5e3df;
        margin-bottom: 10px;
    }

    @media (max-width: 768px) {
        .halaman-kelengkapan > div.mb-4:not(.card) {
            padding: 22px;
            border-radius: 18px;
        }

        .halaman-kelengkapan > div.mb-4:not(.card) h4 {
            font-size: 20px;
        }

        .halaman-kelengkapan .card-body {
            padding: 18px 16px;
        }

        .halaman-kelengkapan .card-header {
            padding: 14px 16px !important;
        }

        .map-container {
            height: 240px;
        }
    }

    @media (max-width: 576px) {
        .halaman-kelengkapan .d-flex.justify-content-between.gap-2 {
            flex-wrap: wrap;
        }

        .halaman-kelengkapan .d-flex.justify-content-between.gap-2 > .btn {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            animation-duration: .01ms !important;
            transition-duration: .01ms !important;
        }
    }
</style>

<div class="container-fluid py-4 halaman-kelengkapan">

    {{-- HEADER --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1">
            <i class="bi bi-clipboard-check text-success me-2"></i>
            Pemeriksaan Kelengkapan Pengajuan Servis
        </h4>
        <small class="text-muted">
            Periksa kelengkapan data pelanggan, perangkat, dan dokumen pengajuan servis.
        </small>
    </div>

    {{-- PILIH PENGAJUAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-search text-success me-2"></i>
                Pilih Pengajuan Servis
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('pemeriksaan.kelengkapan') }}">
                <div class="row align-items-end g-3">
                    <div class="col-md-10">
                        <label class="form-label fw-semibold">Nomor Pengajuan</label>
                        <select name="pengajuan_id" class="form-select" required>
                            <option value="">-- Pilih Nomor Pengajuan --</option>
                            @foreach($pengajuanList as $item)
                                <option value="{{ $item->id }}"
                                    @selected(($pengajuan->id ?? '') == $item->id)>
                                    {{ $item->request_code }} - {{ $item->nama_pelanggan ?? 'Pelanggan' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-search me-1"></i> Tampilkan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- DETAIL DAN FORM PEMERIKSAAN --}}
    @if($pengajuan)

    <div class="row g-3">

        {{-- DETAIL PENGAJUAN + PETA READ-ONLY --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-clipboard-data text-success me-2"></i>
                        Detail Pengajuan
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm align-middle">
                            <tr>
                                <th width="40%">No. Pengajuan</th>
                                <td>{{ $pengajuan->request_code }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Pengajuan</th>
                                <td>
                                    {{ $pengajuan->submitted_at
                                        ? \Carbon\Carbon::parse($pengajuan->submitted_at)->format('d/m/Y')
                                        : '-' }}
                                </td>
                            </tr>
                            <tr>
                                <th>Nama Pelanggan</th>
                                <td>{{ $pengajuan->nama_pelanggan ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Nomor Telepon</th>
                                <td>
                                    {{ $pengajuan->nomor_telepon ?? ($catatan['nomor_telepon'] ?? '-') }}
                                </td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td>
                                    {{ $pengajuan->alamat ?? ($catatan['alamat'] ?? '-') }}
                                </td>
                            </tr>
                            <tr>
                                <th>Jenis Perangkat</th>
                                <td>{{ $pengajuan->device_category ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Merek / Model</th>
                                <td>
                                    {{ $pengajuan->device_brand ?? '-' }}
                                    /
                                    {{ $pengajuan->device_model ?? '-' }}
                                </td>
                            </tr>
                            <tr>
                                <th>Nomor Seri</th>
                                <td>{{ $pengajuan->serial_number ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Jenis Layanan</th>
                                <td>{{ $pengajuan->service_name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Keluhan</th>
                                <td>{{ $pengajuan->customer_complaint ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Metode Penyerahan</th>
                                <td>
                                    {{ $pengajuan->request_method
                                        ? ucwords(str_replace('_', ' ', $pengajuan->request_method))
                                        : '-' }}
                                </td>
                            </tr>
                        </table>
                    </div>

                    {{-- PETA READ-ONLY JIKA JEMPUT PERANGKAT --}}
                    @if($pengajuan->request_method === 'jemput_perangkat')
                        <hr>
                        <h6 class="fw-bold text-success mb-3">
                            <i class="bi bi-geo-alt me-1"></i>
                            Lokasi Penjemputan Pelanggan
                        </h6>

                        <div class="mb-3">
                            <div class="text-muted small mb-1">Alamat Penjemputan (Otomatis dari Peta)</div>
                            <div class="fw-semibold">
                                {{ $pickup->address ?? ($catatan['alamat_penjemputan'] ?? '-') }}
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="text-muted small mb-1">Detail Alamat Tambahan / Patokan</div>
                            <div class="fw-semibold">
                                {{ $pickup->patokan ?? ($catatan['patokan'] ?? '-') }}
                            </div>
                        </div>

                        @if($pickup && $pickup->latitude && $pickup->longitude)
                            <div id="readonlyPickupMap" class="map-container"></div>
                            <small class="text-muted">
                                <i class="bi bi-info-circle me-1"></i>
                                Peta hanya dapat digeser/di-zoom. Titik penjemputan bersifat tetap.
                            </small>
                        @else
                            <div class="alert alert-warning mb-0">
                                Koordinat lokasi penjemputan tidak tersedia.
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>

        {{-- FORM PEMERIKSAAN --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-list-check text-success me-2"></i>
                        Form Pemeriksaan Kelengkapan
                    </h6>
                </div>
                <div class="card-body">
                    <form id="formPemeriksaan"
                          method="POST"
                          action="{{ route('pemeriksaan.simpanKelengkapan') }}">
                        @csrf
                        <input type="hidden" name="pengajuan_id" value="{{ $pengajuan->id }}">

                        @php
                            $daftarCek = [
                                'customer_data_complete' => 'Data pelanggan lengkap',
                                'device_data_complete' => 'Data perangkat lengkap',
                                'complaint_data_complete' => 'Keluhan / permasalahan jelas',
                                'delivery_data_complete' => 'Metode penyerahan tersedia',
                                'supporting_document_complete' => 'Dokumen pendukung lengkap (jika diperlukan)',
                            ];
                        @endphp

                        @foreach($daftarCek as $field => $label)
                            <div class="form-check mb-3 p-3 border rounded">
                                <input type="hidden" name="{{ $field }}" value="0">
                                <input class="form-check-input"
                                       type="checkbox"
                                       id="{{ $field }}"
                                       name="{{ $field }}"
                                       value="1"
                                       @checked(old($field, $cek->$field ?? false))>
                                <label class="form-check-label fw-semibold" for="{{ $field }}">
                                    {{ $label }}
                                </label>
                            </div>
                        @endforeach

                        <hr>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Hasil Pemeriksaan Sebelumnya</label>
                            <div>
                                @if($cek)
                                    @if($cek->inspection_result == 'lengkap')
                                        <span class="badge bg-success p-2">
                                            <i class="bi bi-check-circle me-1"></i> Lengkap
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark p-2">Belum Lengkap</span>
                                    @endif
                                @else
                                    <span class="badge bg-secondary p-2">Belum Diperiksa</span>
                                @endif
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Catatan Pemeriksaan</label>
                            <textarea name="inspection_notes"
                                      class="form-control"
                                      rows="4"
                                      placeholder="Masukkan catatan pemeriksaan...">{{ old('inspection_notes', $cek->inspection_notes ?? '') }}</textarea>
                        </div>

                        <div class="d-flex justify-content-between gap-2">
                            <a href="{{ route('pemeriksaan.kelengkapan') }}"
                               class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i> Reset
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-save me-1"></i> Simpan Hasil Pemeriksaan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @else
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-clipboard2-check fs-1 text-success"></i>
                <h5 class="fw-bold mt-3">Silakan Pilih Pengajuan Servis</h5>
                <p class="text-muted mb-0">
                    Pilih nomor pengajuan di atas untuk menampilkan detail dan form pemeriksaan kelengkapan.
                </p>
            </div>
        </div>
    @endif

</div>

{{-- KONFIRMASI SIMPAN --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('formPemeriksaan');
    if (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            Swal.fire({
                title: 'Simpan Hasil Pemeriksaan?',
                text: 'Pastikan seluruh data pemeriksaan sudah sesuai.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Simpan',
                cancelButtonText: 'Periksa Kembali'
            }).then((result) => {
                if (result.isConfirmed) {
                    HTMLFormElement.prototype.submit.call(form);
                }
            });
        });
    }
});
</script>

{{-- PETA READ-ONLY --}}
@if($pengajuan && $pengajuan->request_method === 'jemput_perangkat' && $pickup && $pickup->latitude && $pickup->longitude)
<script>
window.__readonlyPickupCoords = {
    lat: {{ (float) $pickup->latitude }},
    lng: {{ (float) $pickup->longitude }}
};

window.initGoogleMapsReadonly = async function () {
    const mapDiv = document.getElementById('readonlyPickupMap');
    if (!mapDiv || typeof google === 'undefined' || !google.maps) return;

    try {
        const { Map } = await google.maps.importLibrary('maps');
        const { Marker } = await google.maps.importLibrary('marker');

        const map = new Map(mapDiv, {
            center: window.__readonlyPickupCoords,
            zoom: 16,
            mapTypeId: 'roadmap',
            mapTypeControl: true,
            streetViewControl: true,
            fullscreenControl: true,
            zoomControl: true,
            gestureHandling: 'greedy',
            clickableIcons: false
        });

        new Marker({
            position: window.__readonlyPickupCoords,
            map: map,
            title: 'Lokasi Penjemputan Pelanggan'
        });
    } catch (err) {
        console.error('Readonly pickup map init error:', err);
    }
};
</script>
<script async defer
    src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.api_key') }}&libraries=maps,marker&loading=async&v=weekly&callback=initGoogleMapsReadonly">
</script>
@endif

@endsection