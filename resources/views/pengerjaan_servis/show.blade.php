
@extends('layouts.app')

@section('content')

<style>
    .work-detail-wrapper {
        max-width: 1200px;
        margin: auto;
        padding: 20px;
    }

    .work-hero {
        background: linear-gradient(110deg, #064e3b, #198754);
        color: white;
        padding: 28px;
        border-radius: 17px;
        margin-bottom: 22px;
        box-shadow: 0 8px 25px rgba(0,0,0,.08);
    }

    .work-hero h3 {
        font-weight: 800;
    }

    .info-card,
    .form-work-card {
        border: 1px solid #e5eee8;
        border-radius: 15px;
        background: white;
        box-shadow: 0 5px 20px rgba(0,0,0,.045);
        overflow: hidden;
        margin-bottom: 22px;
        transition: .25s;
    }

    .info-card:hover,
    .form-work-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 28px rgba(25,135,84,.09);
    }

    .card-work-header {
        background: #198754;
        color: white;
        padding: 17px 22px;
        font-weight: 700;
    }

    .card-work-body {
        padding: 24px;
    }

    .service-info {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
    }

    .info-item {
        padding: 15px;
        background: #f7fcf8;
        border: 1px solid #e5eee8;
        border-radius: 11px;
        transition: .2s;
    }

    .info-item:hover {
        transform: translateY(-2px);
        border-color: #9ac9ad;
    }

    .info-label {
        font-size: 11px;
        text-transform: uppercase;
        color: #758078;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .info-value {
        font-size: 14px;
        font-weight: 600;
        color: #26352c;
        overflow-wrap: anywhere;
    }

    .form-label {
        font-size: 13px;
        font-weight: 700;
        color: #26352c;
    }

    .form-control,
    .form-select {
        min-height: 45px;
        border-radius: 10px;
        border: 1px solid #dce6df;
        transition: .2s;
    }

    textarea.form-control {
        min-height: 110px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #198754;
        box-shadow: 0 0 0 4px rgba(25,135,84,.10);
        transform: translateY(-1px);
    }

    .btn {
        border-radius: 9px;
        font-weight: 700;
        transition: .2s;
    }

    .btn:hover {
        transform: translateY(-2px);
    }

    .btn-success {
        background: #198754;
        border-color: #198754;
    }

    .btn-success:hover {
        background: #146c43;
        border-color: #146c43;
    }

    .history-row {
        background: #f8fcf9;
        border: 1px solid #e5eee8;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 12px;
    }

    @media(max-width:768px) {
        .work-detail-wrapper {
            padding: 10px;
        }

        .work-hero {
            padding: 20px;
        }

        .card-work-body {
            padding: 16px;
        }

        .service-info {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="work-detail-wrapper">

    <div class="work-hero">
        <h3>
            <i class="fas fa-tools me-2"></i>
            Pengerjaan Servis Perangkat
        </h3>

        <p class="mb-0">
            Catat tindakan perbaikan, komponen pengganti,
            kendala, hasil akhir, dan status pengerjaan servis.
        </p>
    </div>

    {{-- INFORMASI SERVIS --}}

    <div class="info-card">

        <div class="card-work-header">
            <i class="fas fa-laptop me-2"></i>
            Informasi Servis
        </div>

        <div class="card-work-body">

            <div class="service-info">

                <div class="info-item">
                    <div class="info-label">Nomor Servis</div>
                    <div class="info-value text-success">
                        {{ $servis->request_code }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Jenis Perangkat</div>
                    <div class="info-value">
                        {{ ucfirst(str_replace('_', ' ', $servis->device_category)) }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Merek Perangkat</div>
                    <div class="info-value">
                        {{ $servis->device_brand ?: '-' }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Model Perangkat</div>
                    <div class="info-value">
                        {{ $servis->device_model ?: '-' }}
                    </div>
                </div>

                <div class="info-item" style="grid-column:1/-1">
                    <div class="info-label">Keluhan Pelanggan</div>
                    <div class="info-value">
                        {{ $servis->customer_complaint }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Status Servis</div>
                    <div class="info-value">
                        {{ ucfirst(str_replace('_', ' ', $servis->request_status)) }}
                    </div>
                </div>

            </div>

        </div>
    </div>

    {{-- S4-6-a TINDAKAN PERBAIKAN --}}

    <div class="form-work-card">

        <div class="card-work-header">
            <i class="fas fa-wrench me-2"></i>
            S4-6-a — Mencatat Tindakan Perbaikan dan Komponen Pengganti
        </div>

        <div class="card-work-body">

            <form action="{{ route('pengerjaan-servis.tindakan', $servis->assignment_id) }}"
                  method="POST"
                  class="form-confirm">
                @csrf

                <input type="hidden" name="jenis_form"
                       value="tindakan">

                <div class="mb-3">
                    <label class="form-label">
                        Tindakan Perbaikan <span class="text-danger">*</span>
                    </label>

                    <textarea name="work_description"
                              class="form-control"
                              required
                              placeholder="Contoh: Mengganti LCD dan memasang ulang konektor.">{{ old('work_description') }}</textarea>
                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Nama Komponen Pengganti
                        </label>

                        <input type="text"
                               name="component_used"
                               class="form-control"
                               maxlength="180"
                               placeholder="Contoh: LCD Laptop 14"
                               value="{{ old('component_used') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Jumlah Komponen
                        </label>

                        <input type="number"
                               name="quantity"
                               class="form-control"
                               min="0"
                               value="{{ old('quantity', 0) }}">
                    </div>

                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Catatan
                    </label>

                    <textarea name="notes"
                              class="form-control"
                              placeholder="Catatan tambahan jika ada">{{ old('notes') }}</textarea>
                </div>

                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save me-1"></i>
                    Simpan Tindakan Perbaikan
                </button>

            </form>

        </div>
    </div>

    {{-- S4-6-b KENDALA DAN HASIL AKHIR --}}

    <div class="form-work-card">

        <div class="card-work-header">
            <i class="fas fa-clipboard-check me-2"></i>
            S4-6-b — Mencatat Kendala dan Hasil Akhir Servis
        </div>

        <div class="card-work-body">

            <form action="{{ route('pengerjaan-servis.hasil', $servis->assignment_id) }}"
                  method="POST"
                  class="form-confirm">
                @csrf

                <div class="mb-3">
                    <label class="form-label">
                        Kendala dan Hasil Akhir Servis
                        <span class="text-danger">*</span>
                    </label>

                    <textarea name="work_result"
                              class="form-control"
                              required
                              placeholder="Contoh: LCD mengalami kerusakan dan telah diganti.">{{ old('work_result') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Catatan Hasil
                    </label>

                    <textarea name="notes"
                              class="form-control"
                              placeholder="Catatan hasil pengerjaan">{{ old('notes') }}</textarea>
                </div>

                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save me-1"></i>
                    Simpan Kendala dan Hasil
                </button>

            </form>

        </div>
    </div>

    {{-- S4-7-a STATUS PENGERJAAN --}}

    <div class="form-work-card">

        <div class="card-work-header">
            <i class="fas fa-sync-alt me-2"></i>
            S4-7-a — Memperbarui Status Pengerjaan Servis
        </div>

        <div class="card-work-body">

            <form action="{{ route('pengerjaan-servis.status', $servis->assignment_id) }}"
                  method="POST"
                  class="form-confirm">
                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Status Pengerjaan
                            <span class="text-danger">*</span>
                        </label>

                        <select name="work_status"
                                class="form-select"
                                required>
                            <option value="">-- Pilih Status --</option>

                            <option value="menunggu">
                                Menunggu
                            </option>

                            <option value="dalam_pengerjaan">
                                Dalam Pengerjaan
                            </option>

                            <option value="tertunda">
                                Tertunda
                            </option>

                            <option value="selesai">
                                Selesai Diperbaiki
                            </option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Tanggal Pembaruan
                            <span class="text-danger">*</span>
                        </label>

                        <input type="datetime-local"
                               name="work_date"
                               class="form-control"
                               value="{{ now()->format('Y-m-d\TH:i') }}"
                               required>
                    </div>

                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Keterangan
                    </label>

                    <textarea name="notes"
                              class="form-control"
                              placeholder="Keterangan status pengerjaan">{{ old('notes') }}</textarea>
                </div>

                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save me-1"></i>
                    Perbarui Status
                </button>

            </form>

        </div>
    </div>

    {{-- S4-7-b ALASAN TIDAK DAPAT DIPERBAIKI --}}

    <div class="form-work-card">

        <div class="card-work-header">
            <i class="fas fa-exclamation-triangle me-2"></i>
            S4-7-b — Mencatat Alasan Perangkat Tidak Dapat Diperbaiki
        </div>

        <div class="card-work-body">

            <form action="{{ route('pengerjaan-servis.alasan', $servis->assignment_id) }}"
                  method="POST"
                  class="form-confirm">
                @csrf

                <div class="mb-3">
                    <label class="form-label">
                        Alasan Tidak Dapat Diperbaiki
                        <span class="text-danger">*</span>
                    </label>

                    <textarea name="alasan_tidak_diperbaiki"
                              class="form-control"
                              required
                              placeholder="Contoh: Kerusakan komponen utama dan biaya perbaikan tidak ekonomis.">{{ old('alasan_tidak_diperbaiki') }}</textarea>
                </div>

                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-save me-1"></i>
                    Simpan Alasan
                </button>

            </form>

        </div>
    </div>

    {{-- RIWAYAT PENGERJAAN --}}

    <div class="info-card">

        <div class="card-work-header">
            <i class="fas fa-history me-2"></i>
            Riwayat Pengerjaan Servis
        </div>

        <div class="card-work-body">

            @forelse($riwayat as $item)

                <div class="history-row">

                    <div class="d-flex justify-content-between flex-wrap gap-2">

                        <strong class="text-success">
                            {{ $item->work_date }}
                        </strong>

                        <span class="badge bg-success">
                            {{ ucfirst(str_replace('_', ' ', $item->work_status)) }}
                        </span>

                    </div>

                    <hr>

                    <div>
                        <strong>Tindakan Perbaikan:</strong>
                        <p>{{ $item->work_description }}</p>
                    </div>

                    <div>
                        <strong>Komponen:</strong>
                        {{ $item->component_used ?: '-' }}
                    </div>

                    <div>
                        <strong>Jumlah:</strong>
                        {{ $item->quantity }}
                    </div>

                    <div class="mt-2">
                        <strong>Hasil:</strong>
                        <p>{{ $item->work_result ?: '-' }}</p>
                    </div>

                    <div>
                        <strong>Catatan:</strong>
                        <p>{{ $item->notes ?: '-' }}</p>
                    </div>

                </div>

            @empty

                <div class="text-center text-muted py-4">
                    <i class="fas fa-inbox fa-2x mb-2"></i>

                    <p class="mb-0">
                        Belum ada riwayat pengerjaan servis.
                    </p>
                </div>

            @endforelse

        </div>
    </div>

    <a href="{{ route('pengerjaan-servis.index') }}"
       class="btn btn-outline-secondary mb-4">
        <i class="fas fa-arrow-left me-1"></i>
        Kembali ke Daftar Servis
    </a>

</div>

{{-- NOTIFIKASI DAN KONFIRMASI --}}

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        // NOTIFIKASI BERHASIL
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: @json(session('success')),
                confirmButtonColor: '#198754'
            });
        @endif

        // NOTIFIKASI GAGAL
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: @json(session('error')),
                confirmButtonColor: '#198754'
            });
        @endif

        // KONFIRMASI SEBELUM SIMPAN
        document.querySelectorAll('.form-confirm').forEach(function(form) {

            form.addEventListener('submit', function(event) {

                event.preventDefault();

                if (!form.checkValidity()) {
                    form.reportValidity();
                    return;
                }

                Swal.fire({
                    title: 'Konfirmasi Penyimpanan',
                    text: 'Data akan disimpan. Apakah Anda yakin?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Simpan',
                    cancelButtonText: 'Tidak, Kembali',
                    confirmButtonColor: '#198754',
                    cancelButtonColor: '#6c757d'
                }).then((result) => {

                    if (result.isConfirmed) {
                        form.submit();
                    }

                });

            });

        });

    });
</script>

@endsection
