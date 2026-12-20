@extends('layouts.app')

@section('content')

<style>
    .detail-header {
        background: linear-gradient(135deg, #056137, #07834f);
        color: white;
        padding: 25px;
        border-radius: 15px;
        margin-bottom: 20px;
    }

    .detail-header h4 {
        font-weight: 800;
        margin-bottom: 5px;
    }

    .detail-header p {
        font-size: 13px;
        margin-bottom: 0;
        opacity: .9;
    }

    .detail-card {
        background: white;
        border: 1px solid #e5eee7;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, .04);
        overflow: hidden;
        margin-bottom: 20px;
    }

    .detail-card-header {
        background: #edf5ef;
        color: #075626;
        padding: 15px 20px;
        font-weight: 800;
        border-bottom: 1px solid #e3ece5;
    }

    .detail-card-body {
        padding: 20px;
    }

    .detail-label {
        color: #6c757d;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .detail-value {
        color: #212529;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 18px;
        overflow-wrap: anywhere;
    }

    .badge-status {
        padding: 8px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        display: inline-block;
    }

    .status-menunggu {
        background: #fff3cd;
        color: #856404;
    }

    .status-diterima {
        background: #d1e7dd;
        color: #0f5132;
    }

    .status-ditolak {
        background: #f8d7da;
        color: #842029;
    }

    .status-selesai {
        background: #d1e7dd;
        color: #0f5132;
    }

    .status-proses {
        background: #cff4fc;
        color: #055160;
    }

    .status-default {
        background: #e2e3e5;
        color: #41464b;
    }

    .btn-kembali {
        background: #07834f;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 9px 16px;
        font-size: 13px;
        font-weight: 700;
    }

    .btn-kembali:hover {
        background: #056137;
        color: white;
    }

    .keluhan-box {
        background: #f8faf9;
        border: 1px solid #e3ece5;
        border-radius: 10px;
        padding: 15px;
        line-height: 1.7;
        font-size: 14px;
        overflow-wrap: anywhere;
    }
</style>

<div class="container-fluid py-3">

    {{-- HEADER --}}
    <div class="detail-header">
        <div class="d-flex align-items-center gap-3">

            <i class="bi bi-clipboard-check fs-1"></i>

            <div>
                <h4>Detail Status Permintaan Servis</h4>
                <p>
                    Informasi lengkap mengenai permintaan servis perangkat Anda.
                </p>
            </div>

        </div>
    </div>

    {{-- TOMBOL KEMBALI --}}
   <a href="{{ route('pemantauan.status') }}"
    class="btn btn-kembali">

        <i class="bi bi-arrow-left me-1"></i>
        Kembali ke Daftar Servis

    </a>

    {{-- INFORMASI SERVIS --}}
    <div class="detail-card">

        <div class="detail-card-header">
            <i class="bi bi-info-circle me-2"></i>
            Informasi Permintaan Servis
        </div>

        <div class="detail-card-body">

            <div class="row">

                {{-- NOMOR SERVIS --}}
                <div class="col-md-6">

                    <div class="detail-label">
                        Nomor Servis
                    </div>

                    <div class="detail-value text-success">
                        {{ $servis->request_code ?? '-' }}
                    </div>

                </div>

                {{-- STATUS --}}
                <div class="col-md-6">

                    <div class="detail-label">
                        Status Permintaan
                    </div>

                    @php
                        $status = $servis->request_status ?? '-';

                        $badgeClass = match($status) {
                            'menunggu_pemeriksaan' => 'status-menunggu',
                            'diterima' => 'status-diterima',
                            'ditolak' => 'status-ditolak',
                            'selesai' => 'status-selesai',
                            'diagnosis',
                            'dalam_pengerjaan' => 'status-proses',
                            default => 'status-default',
                        };
                    @endphp

                    <div class="detail-value">

                        <span class="badge-status {{ $badgeClass }}">
                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                        </span>

                    </div>

                </div>

                {{-- KATEGORI PERANGKAT --}}
                <div class="col-md-6">

                    <div class="detail-label">
                        Kategori Perangkat
                    </div>

                    <div class="detail-value">
                        {{ ucfirst(str_replace('_', ' ', $servis->device_category ?? '-')) }}
                    </div>

                </div>

                {{-- MEREK --}}
                <div class="col-md-6">

                    <div class="detail-label">
                        Merek Perangkat
                    </div>

                    <div class="detail-value">
                        {{ $servis->device_brand ?? '-' }}
                    </div>

                </div>

                {{-- MODEL --}}
                <div class="col-md-6">

                    <div class="detail-label">
                        Model Perangkat
                    </div>

                    <div class="detail-value">
                        {{ $servis->device_model ?? '-' }}
                    </div>

                </div>

                {{-- TANGGAL PENGAJUAN --}}
                <div class="col-md-6">

                    <div class="detail-label">
                        Tanggal Pengajuan
                    </div>

                    <div class="detail-value">

                        @if(!empty($servis->submitted_at))
                            {{ \Carbon\Carbon::parse($servis->submitted_at)->format('d-m-Y H:i') }}
                        @else
                            -
                        @endif

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- INFORMASI KELUHAN --}}
    <div class="detail-card">

        <div class="detail-card-header">
            <i class="bi bi-chat-left-text me-2"></i>
            Keluhan Pelanggan
        </div>

        <div class="detail-card-body">

            <div class="keluhan-box">
                {{ $servis->customer_complaint ?? 'Tidak ada keluhan yang dicatat.' }}
            </div>

        </div>

    </div>

    {{-- INFORMASI TAMBAHAN --}}
    <div class="detail-card">

        <div class="detail-card-header">
            <i class="bi bi-clock-history me-2"></i>
            Informasi Status
        </div>

        <div class="detail-card-body">

            <div class="row">

                <div class="col-md-12">

                    <div class="detail-label">
                        Status Saat Ini
                    </div>

                    <div class="detail-value">

                        @switch($status)

                            @case('menunggu_pemeriksaan')
                                Permintaan servis Anda sedang menunggu pemeriksaan oleh petugas.
                                @break

                            @case('diterima')
                                Permintaan servis Anda telah diterima.
                                @break

                            @case('ditolak')
                                Permintaan servis Anda ditolak.
                                @break

                            @case('diagnosis')
                                Perangkat Anda sedang dalam tahap diagnosis oleh teknisi.
                                @break

                            @case('dalam_pengerjaan')
                                Perangkat Anda sedang dalam proses pengerjaan servis.
                                @break

                            @case('selesai')
                                Proses servis perangkat Anda telah selesai.
                                @break

                            @default
                                Status permintaan servis belum tersedia.

                        @endswitch

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection