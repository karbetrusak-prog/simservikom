
@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 halaman-diagnosis">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <a href="{{ route('diagnosis.index') }}"
                class="btn-kembali text-decoration-none">
                <i class="bi bi-arrow-left"></i> Kembali ke Diagnosis
            </a>

            <h3 class="fw-bold mt-3 mb-1 text-dark">
                Catat Hasil Diagnosis
            </h3>
            <p class="text-muted mb-0">
                Masukkan hasil pemeriksaan dan tentukan jenis kerusakan perangkat.
            </p>
        </div>

        <div class="ikon-header mt-3 mt-md-0">
            <i class="bi bi-clipboard2-pulse"></i>
        </div>
    </div>

    {{-- NOTIFIKASI SESUAI MODUL PRAKTEK 9 --}}
    @if(session('status'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    title: @json(session('status')['judul']),
                    text: @json(session('status')['pesan']),
                    icon: @json(session('status')['icon']),
                    confirmButtonColor: '#198754'
                });
            });
        </script>
    @endif

    {{-- NOTIFIKASI VALIDASI --}}
    @if($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    title: 'Periksa Kembali!',
                    text: @json($errors->first()),
                    icon: 'error',
                    confirmButtonColor: '#198754'
                });
            });
        </script>
    @endif

    {{-- FORM CARD --}}
    <div class="card border-0 shadow-sm form-diagnosis">
        <div class="card-header bg-white border-0 px-4 pt-4">
            <div class="d-flex align-items-center">
                <div class="ikon-form me-3">
                    <i class="bi bi-clipboard-check"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1">Form Hasil Diagnosis</h5>
                    <small class="text-muted">
                        Lengkapi seluruh informasi diagnosis perangkat.
                    </small>
                </div>
            </div>
        </div>

        <div class="card-body p-4">

            <form action="{{ route('diagnosis.hasil.simpan') }}"
                method="POST"
                id="formDiagnosis">

                @csrf

                {{-- NOMOR SERVIS --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-receipt text-success me-1"></i>
                        No. Permintaan Servis
                        <span class="text-danger">*</span>
                    </label>

                    <select name="service_request_id"
                        class="form-select input-diagnosis"
                        required>

                        <option value="">-- Pilih Nomor Servis --</option>

                        @foreach($permintaan as $item)
                            <option value="{{ $item->id }}"
                                {{ old('service_request_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->request_code }} -
                                {{ $item->device_brand }}
                                {{ $item->device_model }}
                            </option>
                        @endforeach

                    </select>

                    @error('service_request_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                    <small class="text-muted">
                        Pilih nomor permintaan servis yang akan didiagnosis.
                    </small>
                </div>

                {{-- HASIL DIAGNOSIS --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-journal-text text-success me-1"></i>
                        Hasil Diagnosis
                        <span class="text-danger">*</span>
                    </label>

                    <textarea name="diagnosis_result"
                        rows="5"
                        class="form-control input-diagnosis"
                        placeholder="Tuliskan hasil pemeriksaan lanjutan perangkat..."
                        required>{{ old('diagnosis_result') }}</textarea>

                    @error('diagnosis_result')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                    <small class="text-muted">
                        Jelaskan kondisi perangkat dan hasil pemeriksaan teknisi.
                    </small>
                </div>

                {{-- JENIS KERUSAKAN --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-tools text-success me-1"></i>
                        Jenis Kerusakan
                        <span class="text-danger">*</span>
                    </label>

                    <select name="damage_type"
                        class="form-select input-diagnosis"
                        required>

                        <option value="">-- Pilih Jenis Kerusakan --</option>

                        <option value="Kerusakan Hardware"
                            {{ old('damage_type') == 'Kerusakan Hardware' ? 'selected' : '' }}>
                            Kerusakan Hardware
                        </option>

                        <option value="Kerusakan Software"
                            {{ old('damage_type') == 'Kerusakan Software' ? 'selected' : '' }}>
                            Kerusakan Software
                        </option>

                        <option value="Kerusakan Sistem Operasi"
                            {{ old('damage_type') == 'Kerusakan Sistem Operasi' ? 'selected' : '' }}>
                            Kerusakan Sistem Operasi
                        </option>

                        <option value="Kerusakan Jaringan"
                            {{ old('damage_type') == 'Kerusakan Jaringan' ? 'selected' : '' }}>
                            Kerusakan Jaringan
                        </option>

                        <option value="Kerusakan Komponen Lain"
                            {{ old('damage_type') == 'Kerusakan Komponen Lain' ? 'selected' : '' }}>
                            Kerusakan Komponen Lain
                        </option>

                    </select>

                    @error('damage_type')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- TOMBOL --}}
                <div class="d-flex flex-wrap justify-content-end gap-2 pt-3 border-top">

                    <a href="{{ route('diagnosis.index') }}"
                        class="btn btn-secondary btn-aksi">
                        <i class="bi bi-x-circle me-1"></i>
                        Batal
                    </a>

                    <button type="submit"
                        class="btn btn-success btn-aksi"
                        id="btnSimpan">

                        <i class="bi bi-save me-1"></i>
                        Simpan Diagnosis
                    </button>

                </div>

            </form>
        </div>
    </div>

    <div class="info-diagnosis mt-4">
        <i class="bi bi-info-circle-fill me-2"></i>
        Pastikan hasil pemeriksaan dan jenis kerusakan sudah benar sebelum menyimpan diagnosis.
    </div>

</div>

{{-- CSS TAMPILAN DAN EFEK HOVER --}}
<style>
    .halaman-diagnosis {
        animation: munculHalaman .5s ease;
    }

    @keyframes munculHalaman {
        from {
            opacity: 0;
            transform: translateY(12px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .btn-kembali {
        color: #198754;
        font-weight: 600;
        transition: .3s;
    }

    .btn-kembali:hover {
        color: #0f5132;
        padding-left: 6px;
    }

    .ikon-header {
        width: 65px;
        height: 65px;
        border-radius: 18px;
        background: #e7f5ec;
        color: #198754;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        transition: .35s;
    }

    .ikon-header:hover {
        transform: rotate(-8deg) scale(1.1);
        background: #198754;
        color: white;
    }

    .form-diagnosis {
        border-radius: 16px;
        transition: .3s ease;
    }

    .form-diagnosis:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, .10) !important;
    }

    .ikon-form {
        width: 48px;
        height: 48px;
        border-radius: 13px;
        background: #e7f5ec;
        color: #198754;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 23px;
        transition: .3s;
    }

    .form-diagnosis:hover .ikon-form {
        transform: scale(1.08);
    }

    .input-diagnosis {
        border: 1px solid #dce5df;
        border-radius: 9px;
        padding: 11px 13px;
        transition: .3s ease;
    }

    .input-diagnosis:hover {
        border-color: #198754;
        box-shadow: 0 3px 10px rgba(25, 135, 84, .08);
    }

    .input-diagnosis:focus {
        border-color: #198754;
        box-shadow: 0 0 0 .2rem rgba(25, 135, 84, .15);
    }

    .btn-aksi {
        border-radius: 9px;
        padding: 10px 20px;
        font-weight: 600;
        transition: .3s ease;
    }

    .btn-aksi:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 12px rgba(0, 0, 0, .15);
    }

    .info-diagnosis {
        background: #eaf5ff;
        border: 1px solid #cfe5fa;
        color: #24618b;
        padding: 14px 18px;
        border-radius: 10px;
    }
</style>

{{-- KONFIRMASI SIMPAN SESUAI PRAKTEK 9 --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const form = document.getElementById('formDiagnosis');

        form.addEventListener('submit', function (event) {

            event.preventDefault();

            Swal.fire({
                title: 'Simpan Hasil Diagnosis?',
                text: 'Pastikan seluruh data diagnosis sudah benar.',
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

    });
</script>
@endsection
