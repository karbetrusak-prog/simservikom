@extends('layouts.app')

@section('content')
@include('components.notifikasi')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    .halaman-status {
        --hijau: #14804a;
        --hijau-tua: #0b3d2c;
        --hijau-hover: #0f6a3d;
        --mint: #e9f7ef;
        --mint-tipis: #f4faf6;
        --tinta: #14241b;
        --abu: #66756c;
        --garis: #e2ebe5;
        --kertas: #f8fbf9;

        font-family: 'Plus Jakarta Sans', sans-serif;
        color: var(--tinta);
        animation: masukHalaman .45s ease;
    }

    .halaman-status .form-control,
    .halaman-status .form-select,
    .halaman-status .btn {
        font-family: inherit;
    }

    @keyframes masukHalaman {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .halaman-status .header-status {
        position: relative;
        overflow: hidden;
        padding: 28px 32px;
        border-radius: 22px;
        background:
            radial-gradient(circle at 92% 8%, rgba(182,240,156,.28), transparent 38%),
            linear-gradient(125deg, #0b3d2c 0%, #0f5a3c 55%, #14804a 100%);
        box-shadow: 0 14px 34px rgba(11,61,44,.22);
    }

    .halaman-status .header-status h4 {
        color: #fff;
        font-size: 25px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .halaman-status .header-status small {
        color: rgba(255,255,255,.8);
        font-size: 14px;
        line-height: 1.65;
    }

    .halaman-status .card {
        overflow: hidden;
        border: 1px solid var(--garis) !important;
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 1px 2px rgba(20,70,45,.04),
                    0 14px 36px rgba(20,70,45,.07) !important;
    }

    .halaman-status .card-body {
        padding: 24px 26px;
    }

    .halaman-status .card-header {
        display: flex;
        align-items: center;
        padding: 16px 26px !important;
        border-bottom: 1px solid var(--garis);
        background: var(--mint-tipis) !important;
        color: var(--tinta);
        font-size: 15px;
        font-weight: 800 !important;
    }

    .halaman-status .card-header i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        margin-right: 12px;
        border-radius: 10px;
        background: var(--hijau);
        color: #fff;
        box-shadow: 0 5px 12px rgba(20,128,74,.28);
    }

    .halaman-status .form-label {
        margin-bottom: 8px;
        color: var(--tinta);
        font-size: 13px;
        font-weight: 700;
    }

    .halaman-status .form-control,
    .halaman-status .form-select {
        min-height: 46px;
        padding: 10px 15px;
        border: 1.5px solid var(--garis);
        border-radius: 12px;
        background-color: var(--kertas);
        color: var(--tinta);
        font-size: 14px;
        transition: .2s ease;
    }

    .halaman-status textarea.form-control {
        min-height: 110px;
        resize: vertical;
    }

    .halaman-status .form-control:focus,
    .halaman-status .form-select:focus {
        border-color: var(--hijau);
        background-color: #fff;
        box-shadow: 0 0 0 4px rgba(20,128,74,.13);
        outline: 0;
    }

    .halaman-status .form-control[readonly] {
        border-color: transparent;
        background-color: #edf2ee;
        color: var(--abu);
        font-weight: 600;
    }

    .halaman-status .form-control.is-invalid,
    .halaman-status .form-select.is-invalid {
        border-color: #dc3545;
    }

    .halaman-status .invalid-feedback {
        font-size: 12px;
        font-weight: 600;
    }

    .halaman-status .btn {
        min-height: 46px;
        padding: 10px 20px;
        border-radius: 12px;
        font-size: 13.5px;
        font-weight: 700;
        transition: .2s ease;
    }

    .halaman-status .btn-success {
        border-color: var(--hijau);
        background: var(--hijau);
        color: #fff;
        box-shadow: 0 6px 16px rgba(20,128,74,.25);
    }

    .halaman-status .btn-success:hover {
        border-color: var(--hijau-hover);
        background: var(--hijau-hover);
    }

    .halaman-status .btn-outline-secondary {
        border: 1.5px solid #d3ddd7;
        background: #fff;
        color: #4d5d53;
    }

    .halaman-status .table {
        margin-bottom: 0;
        border-color: transparent;
    }

    .halaman-status .table > :not(caption) > * > * {
        padding: 13px 4px;
        border-width: 0 0 1px 0;
        border-color: var(--garis);
        background-color: transparent;
        vertical-align: top;
    }

    .halaman-status .table tr:last-child > * {
        border-bottom: 0;
    }

    .halaman-status .table th {
        padding-right: 16px;
        color: var(--abu);
        font-size: 13px;
        font-weight: 600;
    }

    .halaman-status .table td {
        color: var(--tinta);
        font-size: 14px;
        font-weight: 700;
        line-height: 1.55;
        overflow-wrap: anywhere;
    }

    .halaman-status .badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 13px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        white-space: normal;
    }

    .halaman-status .badge.bg-info {
        background-color: #def4fa !important;
        color: #0a6a80 !important;
    }

    .halaman-status .badge.bg-success {
        background-color: #e3f6ea !important;
        color: #11703f !important;
    }

    .halaman-status .badge.bg-warning {
        background-color: #fff3d6 !important;
        color: #8a5a00 !important;
    }

    .halaman-status .badge.bg-secondary {
        background-color: #eceff1 !important;
        color: #55636b !important;
    }

    /* MAP READ-ONLY */
    .halaman-status .map-container {
        width: 100%;
        height: 300px;
        border-radius: 14px;
        border: 1px solid var(--garis);
        overflow: hidden;
        background: #e5e3df;
        margin-bottom: 10px;
    }

    @media (max-width: 768px) {
        .halaman-status .header-status {
            padding: 22px;
            border-radius: 18px;
        }

        .halaman-status .header-status h4 {
            font-size: 20px;
        }

        .halaman-status .card-body {
            padding: 18px 16px;
        }

        .halaman-status .card-header {
            padding: 14px 16px !important;
        }

        .halaman-status .map-container {
            height: 240px;
        }
    }

    @media (max-width: 576px) {
        .halaman-status .d-flex.justify-content-between.gap-2 {
            flex-wrap: wrap;
        }

        .halaman-status .d-flex.justify-content-between.gap-2 > .btn {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .halaman-status *,
        .halaman-status *::before,
        .halaman-status *::after {
            animation-duration: .01ms !important;
            transition-duration: .01ms !important;
        }
    }
</style>

<div class="container-fluid py-4 halaman-status">

    {{-- HEADER --}}
    <div class="header-status mb-4">
        <h4>Perubahan Status Pengajuan Servis</h4>
        <small>Pilih pengajuan servis untuk melihat detail dan memperbarui statusnya.</small>
    </div>

    {{-- PESAN VALIDASI --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4">
            <strong>
                <i class="bi bi-exclamation-triangle me-2"></i>
                Gagal menyimpan perubahan!
            </strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- PILIH PENGAJUAN --}}
    <div class="card mb-4">
        <div class="card-header">
            <i class="bi bi-search"></i>
            Pilih Pengajuan Servis
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('pemeriksaan.perubahanStatus') }}">
                <div class="row align-items-end g-3">
                    <div class="col-md-9">
                        <label class="form-label">Nomor Pengajuan</label>
                        <select name="pengajuan_id" class="form-select" required>
                            <option value="">-- Pilih Nomor Pengajuan --</option>
                            @foreach ($pengajuanList as $item)
                                <option value="{{ $item->id }}"
                                    @selected(
                                        old('pengajuan_id', request('pengajuan_id', isset($pengajuan) ? $pengajuan->id : '')) == $item->id
                                    )>
                                    {{ $item->request_code }} - {{ $item->nama_pelanggan ?? 'Pelanggan' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-search me-1"></i> Tampilkan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- DETAIL DAN FORM --}}
    @if (isset($pengajuan) && $pengajuan)

        <div class="row g-3">

            {{-- DETAIL PENGAJUAN + PETA READ-ONLY --}}
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header">
                        <i class="bi bi-clipboard-data"></i>
                        Detail Pengajuan
                    </div>
                    <div class="card-body">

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
                                <th>Perangkat</th>
                                <td>{{ $pengajuan->device_category ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Merek / Model</th>
                                <td>
                                    {{ $pengajuan->device_brand ?? '-' }} / {{ $pengajuan->device_model ?? '-' }}
                                </td>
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
                            <tr>
                                <th>Status Saat Ini</th>
                                <td>
                                    <span class="badge bg-info">
                                        {{ ucwords(str_replace('_', ' ', $pengajuan->request_status)) }}
                                    </span>
                                </td>
                            </tr>
                        </table>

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
                                    {{ $pickup->address ?? '-' }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="text-muted small mb-1">Detail Alamat Tambahan / Patokan</div>
                                <div class="fw-semibold">
                                    {{ $pickup->patokan ?? '-' }}
                                </div>
                            </div>

                            @if($pickup && $pickup->latitude && $pickup->longitude)
                                <div id="readonlyStatusMap" class="map-container"></div>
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

            {{-- FORM PERUBAHAN STATUS --}}
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <i class="bi bi-arrow-repeat"></i>
                        Form Perubahan Status
                    </div>
                    <div class="card-body">
                        <form id="formPerubahanStatus"
                              method="POST"
                              action="{{ route('pemeriksaan.simpanPerubahanStatus') }}">
                            @csrf
                            <input type="hidden" name="pengajuan_id" value="{{ old('pengajuan_id', $pengajuan->id) }}">

                            <div class="mb-3">
                                <label class="form-label">Status Saat Ini</label>
                                <input type="text"
                                       class="form-control"
                                       value="{{ ucwords(str_replace('_', ' ', $pengajuan->request_status)) }}"
                                       readonly>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Status Baru</label>
                                @php
                                    $daftarStatus = [
                                        'diterima' => 'Diterima',
                                        'ditolak' => 'Ditolak',
                                        'menunggu_penjemputan' => 'Menunggu Penjemputan',
                                        'menunggu_penerimaan' => 'Menunggu Penerimaan',
                                        'dalam_diagnosis' => 'Dalam Diagnosis',
                                        'menunggu_estimasi' => 'Menunggu Estimasi',
                                        'menunggu_persetujuan' => 'Menunggu Persetujuan',
                                        'menunggu_penugasan' => 'Menunggu Penugasan',
                                        'dalam_pengerjaan' => 'Dalam Pengerjaan',
                                        'menunggu_pembayaran' => 'Menunggu Pembayaran',
                                        'siap_diambil' => 'Siap Diambil',
                                        'selesai' => 'Selesai',
                                        'dibatalkan' => 'Dibatalkan',
                                    ];
                                @endphp

                                <select name="status_baru"
                                        class="form-select @error('status_baru') is-invalid @enderror"
                                        required>
                                    <option value="">-- Pilih Status Baru --</option>
                                    @foreach ($daftarStatus as $value => $label)
                                        <option value="{{ $value }}" @selected(old('status_baru') == $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('status_baru')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Catatan Perubahan (Opsional)</label>
                                <textarea name="catatan"
                                          class="form-control @error('catatan') is-invalid @enderror"
                                          rows="4"
                                          placeholder="Masukkan alasan atau keterangan perubahan status...">{{ old('catatan') }}</textarea>
                                @error('catatan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between gap-2">
                                <a href="{{ route('pemeriksaan.perubahanStatus') }}"
                                   class="btn btn-outline-secondary">
                                    <i class="bi bi-x-lg me-1"></i> Batal
                                </a>
                                <button type="submit" class="btn btn-success" id="btnSimpan">
                                    <i class="bi bi-save me-1"></i> Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>

    @else

        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-clipboard2-search text-secondary" style="font-size: 50px;"></i>
                <h5 class="fw-bold mt-3">Belum Ada Pengajuan Dipilih</h5>
                <p class="text-muted mb-0">
                    Silakan pilih nomor pengajuan terlebih dahulu untuk melihat detail
                    dan melakukan perubahan status.
                </p>
            </div>
        </div>

    @endif

</div>

{{-- KONFIRMASI SIMPAN --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('formPerubahanStatus');
    const btnSimpan = document.getElementById('btnSimpan');

    if (!form) return;

    form.addEventListener('submit', function (event) {
        event.preventDefault();

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Simpan Perubahan Status?',
                text: 'Pastikan status pengajuan yang dipilih sudah benar.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Simpan',
                cancelButtonText: 'Periksa Kembali',
                confirmButtonColor: '#198754',
                cancelButtonColor: '#6c757d',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    btnSimpan.disabled = true;
                    btnSimpan.innerHTML =
                        '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
                    HTMLFormElement.prototype.submit.call(form);
                }
            });
        } else {
            if (confirm('Apakah kamu yakin ingin menyimpan perubahan status?')) {
                btnSimpan.disabled = true;
                btnSimpan.innerHTML = 'Menyimpan...';
                HTMLFormElement.prototype.submit.call(form);
            }
        }
    });
});
</script>

{{-- PETA READ-ONLY --}}
@if($pengajuan && $pengajuan->request_method === 'jemput_perangkat' && $pickup && $pickup->latitude && $pickup->longitude)
<script>
window.__readonlyStatusCoords = {
    lat: {{ (float) $pickup->latitude }},
    lng: {{ (float) $pickup->longitude }}
};

window.initGoogleMapsReadonly = async function () {
    const mapDiv = document.getElementById('readonlyStatusMap');
    if (!mapDiv || typeof google === 'undefined' || !google.maps) return;

    try {
        const { Map } = await google.maps.importLibrary('maps');
        const { Marker } = await google.maps.importLibrary('marker');

        const map = new Map(mapDiv, {
            center: window.__readonlyStatusCoords,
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
            position: window.__readonlyStatusCoords,
            map: map,
            title: 'Lokasi Penjemputan Pelanggan'
        });
    } catch (err) {
        console.error('Readonly status map init error:', err);
    }
};
</script>
<script async defer
    src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.api_key') }}&libraries=maps,marker&loading=async&v=weekly&callback=initGoogleMapsReadonly">
</script>
@endif

@endsection