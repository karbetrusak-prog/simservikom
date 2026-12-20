
@extends('layouts.app')

@section('content')

@if(session('status'))
<script>
Swal.fire({
    title: @json(session('status')['judul']),
    text: @json(session('status')['pesan']),
    icon: @json(session('status')['icon']),
    confirmButtonText: 'Oke, Mengerti',
    confirmButtonColor: '#198754',
    borderRadius: '20px',
    backdrop: 'rgba(15, 23, 42, 0.35)'
});
</script>
@endif

<style>
/* =========================================
   HALAMAN PEMERIKSAAN PERANGKAT
========================================= */

.periksa-page {
    background: #f5f9f6;
    min-height: 100vh;
    padding: 25px 18px;
    animation: pageFade .5s ease;
}

@keyframes pageFade {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* JUDUL */

.page-back {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    color: #087a42;
    text-decoration: none;
    font-size: 14px;
    font-weight: 650;
    transition: .3s;
}

.page-back:hover {
    color: #034c29;
    transform: translateX(-4px);
}

.page-title {
    color: #075b32;
    font-size: 25px;
    font-weight: 800;
    margin-top: 12px;
    margin-bottom: 7px;
}

.page-description {
    color: #6b786f;
    font-size: 15px;
}

/* NOTIFIKASI */

.periksa-page .alert {
    border: none;
    border-radius: 10px;
    padding: 15px 18px;
    font-size: 14px;
    box-shadow: 0 4px 12px rgba(0,0,0,.04);
    animation: pageFade .4s ease;
}

.periksa-page .alert ul {
    padding-left: 22px;
}

/* CARD FORM */

.periksa-card {
    border: 1px solid #e0ebe3;
    border-radius: 16px;
    background: #ffffff;
    overflow: hidden;
    transition: all .35s ease;
}

.periksa-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 28px rgba(0,75,35,.10) !important;
}

.periksa-card .card-header {
    background: linear-gradient(135deg, #e7f7ec, #d6f0df);
    border-bottom: 1px solid #d8eadd;
    padding: 18px 24px;
    color: #075b32;
    font-size: 17px;
    font-weight: 750;
}

.periksa-card .card-body {
    padding: 28px;
}

/* IKON HEADER */

.form-icon {
    width: 45px;
    height: 45px;
    border-radius: 11px;
    background: #c6ecd2;
    color: #087a42;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 23px;
    margin-right: 12px;
    transition: .3s;
}

.periksa-card:hover .form-icon {
    transform: rotate(-8deg) scale(1.08);
}

/* LABEL */

.periksa-page .form-label {
    color: #34463b;
    font-size: 15px;
    font-weight: 700;
    margin-bottom: 8px;
}

.required-mark {
    color: #dc3545;
}

/* INPUT DAN SELECT */

.periksa-page .form-control,
.periksa-page .form-select {
    min-height: 47px;
    padding: 11px 14px;
    border: 1px solid #dce7df;
    border-radius: 9px;
    background: #ffffff;
    color: #34443a;
    font-size: 15px;
    transition: all .25s ease;
}

.periksa-page textarea.form-control {
    min-height: 145px;
    resize: vertical;
    line-height: 1.7;
}

.periksa-page .form-control::placeholder {
    color: #a3afa7;
}

.periksa-page .form-control:hover,
.periksa-page .form-select:hover {
    border-color: #91c6a2;
}

.periksa-page .form-control:focus,
.periksa-page .form-select:focus {
    border-color: #087a42;
    box-shadow: 0 0 0 4px rgba(8,122,66,.10);
    outline: none;
}

.periksa-page .form-control[readonly] {
    background: #f2f7f3;
    color: #607166;
}

/* INFORMASI PERANGKAT */

.device-information {
    background: #f2faf4;
    border: 1px solid #dceee1;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 23px;
    transition: .3s;
}

.device-information:hover {
    border-color: #a4d3b1;
    box-shadow: 0 5px 15px rgba(8,122,66,.06);
}

.device-information-title {
    color: #087a42;
    font-size: 16px;
    font-weight: 750;
    margin-bottom: 17px;
}

/* PEMBATAS */

.form-divider {
    border: 0;
    border-top: 1px solid #e7eee9;
    margin: 24px 0;
}

/* TOMBOL BATAL */

.btn-cancel {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 11px 21px;
    border: 1px solid #aab7ae;
    border-radius: 9px;
    background: #f4f6f5;
    color: #526158;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    transition: .3s;
}

.btn-cancel:hover {
    background: #e2e8e4;
    color: #34463b;
    border-color: #87998d;
    transform: translateY(-3px);
    box-shadow: 0 5px 12px rgba(0,0,0,.08);
}

/* TOMBOL SIMPAN */

.btn-save {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 23px;
    border: none;
    border-radius: 9px;
    background: linear-gradient(135deg, #0a9250, #056331);
    color: #ffffff;
    font-size: 14px;
    font-weight: 750;
    box-shadow: 0 4px 12px rgba(8,122,46,.17);
    transition: .3s;
}

.btn-save:hover {
    background: linear-gradient(135deg, #087a42, #034c29);
    color: #ffffff;
    transform: translateY(-3px);
    box-shadow: 0 8px 18px rgba(8,122,46,.24);
}

.btn-save:active {
    transform: scale(.97);
}

/* =========================================
   POPUP KONFIRMASI TENGAH LAYAR
========================================= */

.konfirmasi-overlay {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 999999;
    width: 100%;
    height: 100%;
    padding: 15px;
    background: rgba(0, 0, 0, .45);
    align-items: center;
    justify-content: center;
}

.konfirmasi-overlay.show {
    display: flex;
}

.konfirmasi-content {
    width: 100%;
    max-width: 450px;
    background: #ffffff;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 15px 45px rgba(0, 0, 0, .20);
    animation: popupMasuk .3s ease;
}

@keyframes popupMasuk {
    from {
        opacity: 0;
        transform: translateY(20px) scale(.95);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* HEADER POPUP */

.konfirmasi-header {
    background: linear-gradient(135deg, #e7f7ec, #d6f0df);
    padding: 17px 22px;
    color: #075b32;
    font-size: 17px;
    font-weight: 750;
    border-bottom: 1px solid #d8eadd;
}

/* BODY POPUP */

.konfirmasi-body {
    padding: 28px 25px;
    text-align: center;
}

.konfirmasi-icon {
    font-size: 55px;
    color: #087a42;
}

.konfirmasi-body h6 {
    font-size: 18px;
    font-weight: 750;
    margin-top: 15px;
    color: #263b2e;
}

.konfirmasi-body p {
    font-size: 14px;
    color: #6b786f;
    line-height: 1.7;
}

/* FOOTER POPUP */

.konfirmasi-footer {
    padding: 15px 20px;
    border-top: 1px solid #edf0ed;
    display: flex;
    justify-content: center;
    gap: 10px;
}

/* TOMBOL POPUP */

.btn-konfirmasi-batal,
.btn-konfirmasi-ya {
    border-radius: 8px;
    padding: 10px 18px;
    font-size: 14px;
    font-weight: 700;
    transition: .3s;
}

.btn-konfirmasi-batal {
    border: 1px solid #aab7ae;
    background: #ffffff;
    color: #526158;
}

.btn-konfirmasi-batal:hover {
    background: #edf2ee;
    transform: translateY(-2px);
}

.btn-konfirmasi-ya {
    border: none;
    background: linear-gradient(135deg, #0a9250, #056331);
    color: #ffffff;
}

.btn-konfirmasi-ya:hover {
    background: linear-gradient(135deg, #087a42, #034c29);
    transform: translateY(-2px);
}

.btn-konfirmasi-ya:disabled {
    opacity: .7;
    cursor: not-allowed;
}

/* RESPONSIVE */

@media (max-width: 768px) {
    .periksa-page {
        padding: 18px 12px;
    }

    .periksa-card .card-body {
        padding: 20px;
    }

    .periksa-card .card-header {
        padding: 15px 18px;
    }

    .form-actions {
        flex-direction: column-reverse;
    }

    .form-actions a,
    .form-actions button {
        width: 100%;
    }

    .page-title {
        font-size: 21px;
    }
}

@media (max-width: 480px) {
    .konfirmasi-content {
        max-width: 100%;
    }

    .konfirmasi-body {
        padding: 23px 18px;
    }

    .konfirmasi-footer {
        flex-direction: column;
    }

    .konfirmasi-footer button {
        width: 100%;
    }
}
</style>


<div class="container-fluid periksa-page">

    {{-- JUDUL HALAMAN --}}
    <div class="mb-4">

        <a href="{{ route('diagnosis.index') }}" class="page-back">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Diagnosis
        </a>

        <h4 class="page-title">
            <i class="bi bi-clipboard-check me-2"></i>
            Periksa Kondisi Perangkat
        </h4>

        <p class="page-description mb-0">
            Lakukan pemeriksaan awal pada perangkat yang diterima.
        </p>

    </div>


    {{-- NOTIFIKASI BERHASIL --}}
    @include('components.notifikasi')

    {{-- NOTIFIKASI VALIDASI --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">

            <strong>
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                Periksa kembali data Anda!
            </strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close">
            </button>

        </div>
    @endif


    {{-- CARD FORM --}}
    <div class="card periksa-card shadow-sm">

        <div class="card-header d-flex align-items-center">

            <div class="form-icon">
                <i class="bi bi-laptop"></i>
            </div>

            <div>
                <div class="fw-bold">
                    Form Pemeriksaan Perangkat
                </div>

                <small class="text-muted">
                    S4-3-a · Pemeriksaan kondisi awal
                </small>
            </div>

        </div>


        <div class="card-body">

            <form id="formPemeriksaan"
                  action="{{ route('diagnosis.periksa.simpan') }}"
                  method="POST">

                @csrf

                {{-- PILIH NOMOR SERVIS --}}
                <div class="mb-4">

                    <label class="form-label">
                        No. Permintaan Servis
                        <span class="required-mark">*</span>
                    </label>

                    <select name="service_request_id"
                            id="service_request_id"
                            class="form-select"
                            required>

                        <option value="">
                            -- Pilih Nomor Servis --
                        </option>

                        @foreach($permintaan as $item)
                            <option
                                value="{{ $item->id }}"
                                data-brand="{{ $item->device_brand }}"
                                data-model="{{ $item->device_model }}"
                                {{ old('service_request_id') == $item->id ? 'selected' : '' }}>

                                {{ $item->request_code }}

                            </option>
                        @endforeach

                    </select>

                    @error('service_request_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                </div>


                {{-- INFORMASI PERANGKAT --}}
                <div class="device-information">

                    <div class="device-information-title">
                        <i class="bi bi-info-circle me-2"></i>
                        Informasi Perangkat
                    </div>

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label">
                                <i class="bi bi-tag me-1"></i>
                                Merek Perangkat
                            </label>

                            <input type="text"
                                   id="device_brand"
                                   class="form-control"
                                   placeholder="Merek perangkat"
                                   readonly>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                <i class="bi bi-laptop me-1"></i>
                                Model Perangkat
                            </label>

                            <input type="text"
                                   id="device_model"
                                   class="form-control"
                                   placeholder="Model perangkat"
                                   readonly>

                        </div>

                    </div>

                </div>


                <hr class="form-divider">


                {{-- KONDISI PERANGKAT --}}
                <div class="mb-4">

                    <label class="form-label">
                        <i class="bi bi-clipboard2-pulse me-1"></i>
                        Kondisi Perangkat Saat Diterima
                        <span class="required-mark">*</span>
                    </label>

                    <textarea name="condition_description"
                              rows="5"
                              class="form-control"
                              placeholder="Tuliskan kondisi fisik, kelengkapan, fungsi perangkat, dan gejala kerusakan..."
                              required>{{ old('condition_description') }}</textarea>

                    @error('condition_description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                    <small class="text-muted d-block mt-2">
                        <i class="bi bi-info-circle me-1"></i>
                        Jelaskan kondisi perangkat secara lengkap agar proses diagnosis berikutnya lebih mudah.
                    </small>

                </div>


                {{-- TOMBOL FORM --}}
                <div class="d-flex justify-content-end gap-2 form-actions">

                    <a href="{{ route('diagnosis.index') }}"
                       class="btn-cancel">

                        <i class="bi bi-x-circle"></i>
                        Batal

                    </a>

                    <button type="button"
                            id="btnSimpanPemeriksaan"
                            class="btn-save">

                        <i class="bi bi-save"></i>
                        Simpan Pemeriksaan

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


{{-- POPUP KONFIRMASI --}}
<div id="konfirmasiSimpan" class="konfirmasi-overlay">

    <div class="konfirmasi-content">

        {{-- HEADER POPUP --}}
        <div class="konfirmasi-header">

            <i class="bi bi-question-circle me-2"></i>
            Konfirmasi Simpan Pemeriksaan

        </div>

        {{-- BODY POPUP --}}
        <div class="konfirmasi-body">

            <i class="bi bi-clipboard-check konfirmasi-icon"></i>

            <h6>Simpan Hasil Pemeriksaan?</h6>

            <p class="mb-0">
                Apakah Anda yakin ingin menyimpan hasil pemeriksaan
                perangkat ini? Pastikan nomor servis dan kondisi
                perangkat sudah benar.
            </p>

        </div>

        {{-- FOOTER POPUP --}}
        <div class="konfirmasi-footer">

            <button type="button"
                    id="btnBatalSimpan"
                    class="btn-konfirmasi-batal">

                <i class="bi bi-arrow-left me-1"></i>
                Periksa Kembali

            </button>

            <button type="button"
                    id="btnYaSimpan"
                    class="btn-konfirmasi-ya">

                <i class="bi bi-check-circle me-1"></i>
                Ya, Simpan

            </button>

        </div>

    </div>

</div>


{{-- JAVASCRIPT --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // 1. INFORMASI PERANGKAT OTOMATIS
    // =====================================

    const select = document.getElementById('service_request_id');
    const brand = document.getElementById('device_brand');
    const model = document.getElementById('device_model');

    function tampilkanPerangkat() {

        if (!select || !brand || !model) return;

        const option = select.options[select.selectedIndex];

        brand.value = option.dataset.brand || '';
        model.value = option.dataset.model || '';
    }

    if (select) {
        select.addEventListener('change', tampilkanPerangkat);
        tampilkanPerangkat();
    }


    // =====================================
    // 2. KONFIRMASI SIMPAN
    // =====================================

    const form = document.getElementById('formPemeriksaan');

    const tombolSimpan = document.getElementById('btnSimpanPemeriksaan');
    const tombolYa = document.getElementById('btnYaSimpan');
    const tombolBatal = document.getElementById('btnBatalSimpan');

    const popup = document.getElementById('konfirmasiSimpan');

    if (!form || !tombolSimpan || !tombolYa ||
        !tombolBatal || !popup) {
        return;
    }


    // TAMPILKAN POPUP
    tombolSimpan.addEventListener('click', function () {

        // Validasi input terlebih dahulu
        if (!form.reportValidity()) {
            return;
        }

        popup.classList.add('show');

        document.body.style.overflow = 'hidden';

    });


    // TUTUP POPUP
    function tutupPopup() {

        popup.classList.remove('show');

        document.body.style.overflow = '';

    }


    // Tombol periksa kembali
    tombolBatal.addEventListener('click', function () {

        tutupPopup();

    });


    // Klik area luar popup untuk menutup
    popup.addEventListener('click', function (event) {

        if (event.target === popup) {
            tutupPopup();
        }

    });


    // Tombol ESC untuk menutup popup
    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape' && popup.classList.contains('show')) {
            tutupPopup();
        }

    });


    // =====================================
    // 3. KIRIM FORM SETELAH KONFIRMASI
    // =====================================

    tombolYa.addEventListener('click', function () {

        // Validasi sekali lagi
        if (!form.reportValidity()) {
            return;
        }

        // Cegah klik berulang
        tombolYa.disabled = true;

        tombolYa.innerHTML =
            '<span class="spinner-border spinner-border-sm me-2"></span> Menyimpan...';

        // Tutup popup
        tutupPopup();

        // Kirim form ke controller Laravel
        HTMLFormElement.prototype.submit.call(form);

    });

});
</script>
@endpush

@endsection
