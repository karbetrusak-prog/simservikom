@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <style>
        .return-header {
            background: linear-gradient(135deg, #05634d, #0b8f6b);
            color: white;
            border-radius: 16px;
            padding: 22px;
        }
        .return-card {
            border: 0;
            border-radius: 16px;
            box-shadow: 0 4px 18px rgba(0,0,0,.06);
            transition: .25s;
        }
        .return-card:hover {
            box-shadow: 0 8px 25px rgba(0,0,0,.10);
        }
        .info-box {
            background: #f8fafc;
            border-radius: 12px;
            padding: 12px 14px;
            height: 100%;
        }
        .info-label {
            color: #64748b;
            font-size: 12px;
            margin-bottom: 2px;
        }
        .info-value {
            font-weight: 600;
            color: #1e293b;
            overflow-wrap: anywhere;
        }
        .status-badge {
            font-size: 12px;
            padding: 6px 12px;
            border-radius: 999px;
            font-weight: 700;
        }
        .status-menunggu { background: #fef3c7; color: #92400e; }
        .status-dikonfirmasi { background: #dbeafe; color: #1e40af; }
        .status-dalam_proses { background: #e0e7ff; color: #3730a3; }
        .status-berhasil { background: #d1fae5; color: #065f46; }
        .status-gagal { background: #fee2e2; color: #991b1b; }
        .status-dibatalkan { background: #f3f4f6; color: #374151; }
        .btn-detail {
            background: #07845e;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
        }
        .btn-detail:hover {
            background: #05634d;
            color: white;
        }
    </style>

    <div class="return-header mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-white text-success rounded-3 p-3">
                <i class="fas fa-box-open fa-2x"></i>
            </div>
            <div>
                <h3 class="fw-bold mb-1">Pengembalian Perangkat</h3>
                <p class="mb-0">Pilih pesanan untuk melihat detail dan menentukan metode pengembalian.</p>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-3">
        @forelse($servis as $item)
            @php
                $scheduleId = $item->schedule_id ?? null;
                $status = $item->schedule_status ?? 'menunggu';
                $isKurir = ($item->method ?? '') === 'kurir_eksternal';
                $approved = $item->customer_approved_fee;
                $fee = (int) ($item->courier_fee ?? 0);

                $statusLabel = [
                    'menunggu' => 'Menunggu',
                    'dikonfirmasi' => 'Dikonfirmasi Admin',
                    'dalam_proses' => 'Sedang Dikirim',
                    'berhasil' => 'Selesai',
                    'gagal' => 'Gagal',
                    'dibatalkan' => 'Dibatalkan',
                ][$status] ?? ucfirst($status);

                $statusClass = [
                    'menunggu' => 'status-menunggu',
                    'dikonfirmasi' => 'status-dikonfirmasi',
                    'dalam_proses' => 'status-dalam_proses',
                    'berhasil' => 'status-berhasil',
                    'gagal' => 'status-gagal',
                    'dibatalkan' => 'status-dibatalkan',
                ][$status] ?? 'status-menunggu';
            @endphp

            <div class="col-lg-6">
                <div class="card return-card h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                            <div>
                                <h5 class="fw-bold mb-1">{{ $item->request_code }}</h5>
                                <p class="text-muted mb-0 small">
                                    {{ ucfirst(str_replace('_',' ', $item->device_category ?? '-')) }} &middot;
                                    {{ $item->device_brand ?? '-' }} {{ $item->device_model ?? '' }}
                                </p>
                            </div>
                            <span class="status-badge {{ $statusClass }}">{{ $statusLabel }}</span>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <div class="info-box">
                                    <div class="info-label">Metode</div>
                                    <div class="info-value">
                                        @if($isKurir)
                                            Kurir Eksternal
                                        @elseif($item->method === 'di_toko')
                                            Ambil di Toko
                                        @else
                                            Belum dipilih
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="info-box">
                                    <div class="info-label">Biaya Kurir</div>
                                    <div class="info-value">
                                        Rp {{ number_format($fee, 0, ',', '.') }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="info-box">
                                    <div class="info-label">Persetujuan</div>
                                    <div class="info-value">
                                        @if($approved === null)
                                            Belum diputuskan
                                        @elseif((int)$approved === 1)
                                            Disetujui
                                        @else
                                            Ditolak
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="info-box">
                                    <div class="info-label">Pembayaran</div>
                                    <div class="info-value">
                                        @if(!empty($item->bukti_pembayaran_kurir))
                                            {{ (int)($item->admin_verified_kurir ?? 0) === 1 ? 'Terverifikasi' : 'Menunggu verifikasi' }}
                                        @else
                                            Belum bayar
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('pengembalian.pelanggan.detail', $item->service_request_id) }}"
                           class="btn btn-detail w-100">
                            <i class="fas fa-info-circle me-1"></i>
                            Detail & Atur Pengembalian
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle me-2"></i>Belum ada perangkat yang siap dikembalikan.
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection