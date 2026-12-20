
@extends('layouts.app')

@section('content')
<style>
    .tech-detail-card {
        background:#fff;border:1px solid #e5eee7;
        border-radius:15px;padding:24px;
        box-shadow:0 5px 20px rgba(0,0,0,.045);
        transition:.3s;
    }
    .tech-detail-card:hover {
        box-shadow:0 10px 28px rgba(0,80,40,.08);
    }
    .tech-detail-title {color:#075626;font-weight:800;}
    .tech-section {
        background:#e6f7d9;color:#285a24;
        padding:10px 13px;border-radius:8px;
        font-size:13px;font-weight:800;margin-bottom:12px;
    }
    .tech-info {
        display:flex;justify-content:space-between;
        gap:15px;padding:7px 0;
        border-bottom:1px dashed #e5ece7;font-size:12px;
    }
    .tech-info:last-child {border-bottom:0;}
    .tech-table thead th {background:#edf2ef;font-size:12px;}
    .tech-table td {font-size:12px;vertical-align:middle;}
    .tech-total {
        background:#dff5d5;color:#245b29;
        border-radius:9px;padding:14px;
        font-weight:800;
    }
    .status-box {
        border:1px solid #dcebe0;
        border-radius:11px;padding:17px;
        background:#f8fcf9;
    }
    .status-pill {
        display:inline-block;padding:6px 13px;
        border-radius:7px;font-size:12px;font-weight:800;
    }
    .status-menunggu {background:#fff0c2;color:#946000;}
    .status-disetujui {background:#d9f5df;color:#16743b;}
    .status-ditolak {background:#ffe0e0;color:#c02e2e;}
</style>

<div class="container-fluid py-3">
    <div class="tech-detail-card">

        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="tech-icon"
                 style="width:46px;height:46px;border-radius:11px;background:#e5f5ed;color:#087a42;display:flex;align-items:center;justify-content:center;font-size:22px;">
                <i class="bi bi-clipboard-check"></i>
            </div>
            <div>
                <h4 class="tech-detail-title mb-1">Rincian Persetujuan Estimasi</h4>
                <small class="text-muted">Informasi estimasi dan status keputusan pelanggan.</small>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-lg-5">
                <div class="tech-section">
                    <i class="bi bi-info-circle-fill me-2"></i>Informasi Servis
                </div>

                <div class="tech-info">
                    <strong>No. Servis</strong>
                    <span>{{ $estimasi->request_code }}</span>
                </div>
                <div class="tech-info">
                    <strong>Pelanggan</strong>
                    <span>{{ $estimasi->nama_pelanggan }}</span>
                </div>
                <div class="tech-info">
                    <strong>Perangkat</strong>
                    <span>{{ ucfirst(str_replace('_',' ',$estimasi->device_category)) }}</span>
                </div>
                <div class="tech-info">
                    <strong>Merek/Model</strong>
                    <span>{{ $estimasi->device_brand }} {{ $estimasi->device_model }}</span>
                </div>
                <div class="tech-info">
                    <strong>Kerusakan</strong>
                    <span>{{ $estimasi->customer_complaint }}</span>
                </div>
                <div class="tech-info">
                    <strong>Estimasi Waktu</strong>
                    <span>{{ $estimasi->estimated_duration }}</span>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="tech-section">
                    <i class="bi bi-list-check me-2"></i>Rincian Estimasi Biaya
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered tech-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Uraian</th>
                                <th>Jumlah</th>
                                <th>Biaya</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($detail as $i => $d)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ $d->item_name }}</td>
                                    <td>{{ $d->quantity }}</td>
                                    <td>Rp {{ number_format($d->subtotal,0,',','.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">Tidak ada rincian.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="tech-info">
                    <strong>Biaya Jasa</strong>
                    <span>Rp {{ number_format($estimasi->labor_cost,0,',','.') }}</span>
                </div>
                <div class="tech-info">
                    <strong>Biaya Lainnya</strong>
                    <span>Rp {{ number_format($estimasi->other_cost,0,',','.') }}</span>
                </div>

                <div class="tech-total d-flex justify-content-between mt-3">
                    <span>Total Estimasi</span>
                    <span>Rp {{ number_format($estimasi->total_cost,0,',','.') }}</span>
                </div>
            </div>
        </div>

        <div class="tech-section">
            <i class="bi bi-check-circle-fill me-2"></i>Status Persetujuan
        </div>

        @php
            $status = $approval->approval_status ?? 'menunggu';
        @endphp

        <div class="status-box">
            <div class="tech-info">
                <strong>Status</strong>
                <span>
                    <span class="status-pill status-{{ $status }}">
                        {{ ucfirst($status) }}
                    </span>
                </span>
            </div>

            <div class="tech-info">
                <strong>Tanggal Keputusan</strong>
                <span>
                    {{ $approval && $approval->responded_at
                        ? \Carbon\Carbon::parse($approval->responded_at)->format('d/m/Y H:i')
                        : '-' }}
                </span>
            </div>

            <div class="tech-info">
                <strong>Keterangan</strong>
                <span>{{ $approval->response_notes ?? 'Belum ada keputusan dari pelanggan.' }}</span>
            </div>

            <div class="mt-3 small">
                @if($status === 'menunggu')
                    <div class="alert alert-warning mb-0">
                        <i class="bi bi-clock-history me-2"></i>
                        Estimasi masih menunggu persetujuan pelanggan.
                    </div>
                @elseif($status === 'disetujui')
                    <div class="alert alert-success mb-0">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        Estimasi biaya telah disetujui pelanggan.
                    </div>
                @else
                    <div class="alert alert-danger mb-0">
                        <i class="bi bi-x-circle-fill me-2"></i>
                        Estimasi biaya ditolak pelanggan.
                    </div>
                @endif
            </div>
        </div>

        <div class="d-flex justify-content-between mt-4">
            <a href="{{ route('persetujuan-estimasi.teknisi.index') }}"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

    </div>
</div>
@endsection
