@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">

    <div class="mb-4">
        <a href="{{ route('penugasan-teknisi.tugas.index') }}"
           class="text-success text-decoration-none">

            <i class="bi bi-arrow-left"></i>
            Kembali ke Daftar Tugas

        </a>

        <h3 class="fw-bold text-success mt-2">
            Detail Tugas Servis
        </h3>
    </div>

    <div class="row g-4">

        {{-- INFORMASI PERMINTAAN --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-3">
                        Informasi Permintaan Servis
                    </h5>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <small class="text-muted">Nomor Servis</small>
                            <div class="fw-semibold">
                                {{ $tugas->request_code }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Status Penugasan</small>
                            <div>
                                <span class="badge text-bg-success">
                                    {{ ucfirst($tugas->assignment_status) }}
                                </span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Jenis Perangkat</small>
                            <div class="fw-semibold">
                                {{ ucfirst(str_replace('_',' ',$tugas->device_category)) }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Merek / Model</small>
                            <div class="fw-semibold">
                                {{ $tugas->device_brand }}
                                {{ $tugas->device_model }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Nomor Seri</small>
                            <div>
                                {{ $tugas->serial_number ?: '-' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Metode Permintaan</small>
                            <div>
                                {{ ucfirst(str_replace('_',' ',$tugas->request_method)) }}
                            </div>
                        </div>

                        <div class="col-12">
                            <small class="text-muted">Keluhan Pelanggan</small>

                            <div class="border rounded-3 p-3 mt-1">
                                {{ $tugas->customer_complaint }}
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>

        {{-- INFORMASI PELANGGAN DAN JADWAL --}}
        <div class="col-lg-5">

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-3">
                        Informasi Pelanggan
                    </h5>

                    <div class="fw-semibold">
                        {{ $tugas->nama_pelanggan }}
                    </div>

                    <div class="text-muted">
                        {{ $tugas->whatsapp_pelanggan ?: 'Nomor WhatsApp belum tersedia' }}
                    </div>

                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-3">
                        Jadwal Servis
                    </h5>

                    <p class="mb-2">
                        <small class="text-muted">
                            Pemeriksaan dimulai
                        </small>
                        <br>

                        <strong>
                            {{ $tugas->scheduled_start
                                ? \Carbon\Carbon::parse($tugas->scheduled_start)->format('d F Y, H:i')
                                : 'Belum dijadwalkan' }}
                        </strong>
                    </p>

                    <p class="mb-0">
                        <small class="text-muted">
                            Pengerjaan / selesai
                        </small>
                        <br>

                        <strong>
                            {{ $tugas->scheduled_end
                                ? \Carbon\Carbon::parse($tugas->scheduled_end)->format('d F Y, H:i')
                                : 'Belum dijadwalkan' }}
                        </strong>
                    </p>

                </div>
            </div>

        </div>
    </div>
</div>

@include('penugasan-teknisi.notifikasi')
@endsection