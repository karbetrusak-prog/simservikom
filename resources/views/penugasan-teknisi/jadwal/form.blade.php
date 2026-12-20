@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">

    <div class="mb-4">
        <a href="{{ route('penugasan-teknisi.jadwal') }}"
           class="text-success text-decoration-none">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Jadwal
        </a>

        <h3 class="fw-bold text-success mt-2">
            Atur Jadwal Servis
        </h3>
    </div>

    <div class="row g-4">

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-3">
                        Informasi Permintaan
                    </h5>

                    <p>
                        <strong>No. Servis:</strong>
                        {{ $assignment->request_code }}
                    </p>

                    <p>
                        <strong>Pelanggan:</strong>
                        {{ $assignment->nama_pelanggan }}
                    </p>

                    <p>
                        <strong>Perangkat:</strong>
                        {{ ucfirst(str_replace('_',' ',$assignment->device_category)) }}
                        - {{ $assignment->device_brand }}
                        {{ $assignment->device_model }}
                    </p>

                    <p>
                        <strong>Teknisi:</strong>
                        {{ $assignment->nama_teknisi }}
                    </p>

                    <p class="mb-0">
                        <strong>Keluhan:</strong>
                        <br>
                        {{ $assignment->customer_complaint }}
                    </p>

                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    <h5 class="fw-bold text-success mb-3">
                        Form Jadwal
                    </h5>

                    <form method="POST"
                          action="{{ route('penugasan-teknisi.jadwal.simpan', $assignment->id) }}"
                          id="formJadwal">

                        @csrf
                        @method('PUT')

                        @php
                            $awal = $assignment->scheduled_start
                                ? \Carbon\Carbon::parse($assignment->scheduled_start)
                                : null;

                            $akhir = $assignment->scheduled_end
                                ? \Carbon\Carbon::parse($assignment->scheduled_end)
                                : null;
                        @endphp

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Tanggal Pemeriksaan
                                </label>

                                <input type="date"
                                       name="tanggal_pemeriksaan"
                                       class="form-control rounded-3"
                                       value="{{ old('tanggal_pemeriksaan', $awal?->format('Y-m-d')) }}"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Jam Pemeriksaan
                                </label>

                                <input type="time"
                                       name="jam_pemeriksaan"
                                       class="form-control rounded-3"
                                       value="{{ old('jam_pemeriksaan', $awal?->format('H:i')) }}"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Tanggal Pengerjaan
                                </label>

                                <input type="date"
                                       name="tanggal_pengerjaan"
                                       class="form-control rounded-3"
                                       value="{{ old('tanggal_pengerjaan', $akhir?->format('Y-m-d')) }}"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Jam Pengerjaan / Selesai
                                </label>

                                <input type="time"
                                       name="jam_pengerjaan"
                                       class="form-control rounded-3"
                                       value="{{ old('jam_pengerjaan', $akhir?->format('H:i')) }}"
                                       required>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">
                                    Catatan Jadwal
                                </label>

                                <textarea name="notes"
                                          rows="3"
                                          class="form-control rounded-3"
                                          placeholder="Catatan tambahan untuk teknisi">{{ old('notes', $assignment->notes) }}</textarea>
                            </div>

                        </div>

                        <button type="submit"
                                class="btn btn-success rounded-3 mt-4 w-100 py-2">

                            <i class="bi bi-save me-1"></i>
                            Simpan Jadwal

                        </button>

                    </form>

                </div>
            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('formJadwal');

    form.addEventListener('submit', function (event) {

        event.preventDefault();

        Swal.fire({
            title: 'Simpan Jadwal?',
            text: 'Periksa kembali tanggal dan waktu pemeriksaan serta pengerjaan.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Simpan',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#08783e',
            cancelButtonColor: '#6c757d',
            borderRadius: '18px'

        }).then(result => {

            if (result.isConfirmed) {
                HTMLFormElement.prototype.submit.call(form);
            }

        });

    });

});
</script>

@include('penugasan-teknisi.notifikasi')
@endsection