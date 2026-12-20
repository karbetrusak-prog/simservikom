
@extends('layouts.app')

@section('content')
<style>
    .approval-page { padding: 20px 5px; }
    .approval-card {
        background: #fff;
        border: 1px solid #e5eee7;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,.045);
        overflow: hidden;
        transition: .3s ease;
    }
    .approval-card:hover {
        box-shadow: 0 10px 28px rgba(0,80,40,.09);
        transform: translateY(-3px);
    }
    .approval-heading {
        color: #075626;
        font-weight: 800;
    }
    .approval-icon {
        width: 43px; height: 43px;
        display: flex; align-items: center; justify-content: center;
        background: #e5f5ed; color: #087a42;
        border-radius: 11px; font-size: 21px;
    }
    .approval-table thead th {
        background: #edf2ef;
        color: #35483c;
        font-size: 12px;
        white-space: nowrap;
    }
    .approval-table tbody td { font-size: 12px; vertical-align: middle; }
    .btn-view {
        background: #07834f; color: white;
        border-radius: 7px; padding: 6px 13px;
        font-size: 12px; font-weight: 700;
        transition: .25s;
    }
    .btn-view:hover {
        background: #045b37; color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(7,131,79,.2);
    }
    .status-pill {
        display: inline-block; padding: 5px 11px;
        border-radius: 7px; font-size: 11px; font-weight: 700;
    }
    .status-menunggu { background:#fff0c2; color:#946000; }
    .status-disetujui { background:#d9f5df; color:#16743b; }
    .status-ditolak { background:#ffe0e0; color:#c02e2e; }
</style>

<div class="container-fluid approval-page">

    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="approval-icon"><i class="bi bi-clipboard-check"></i></div>
        <div>
            <h4 class="approval-heading mb-1">Estimasi Biaya Servis</h4>
            <p class="text-muted small mb-0">
                Berikut daftar estimasi biaya servis perangkat Anda.
            </p>
        </div>
    </div>

    @if(session('success'))
        @include('components.notifikasi')
    @endif

    @if(session('error'))
        @include('components.notifikasi')
    @endif

    <div class="approval-card">
        <div class="card-body p-4">

            <div class="alert mb-3" style="background:#e9f9df;color:#38652d;border:0;">
                <i class="bi bi-info-circle-fill me-2"></i>
                Periksa rincian estimasi biaya sebelum memberikan keputusan.
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover approval-table">
                    <thead>
                        <tr>
                            <th width="45">No.</th>
                            <th>No. Servis</th>
                            <th>Perangkat</th>
                            <th>Total Estimasi</th>
                            <th>Status Persetujuan</th>
                            <th width="90">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($estimasi as $i => $e)
                            @php
                                $status = $e->approval_status ?? 'menunggu';
                            @endphp
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td class="fw-semibold">{{ $e->request_code }}</td>
                                <td>
                                    {{ ucfirst(str_replace('_',' ',$e->device_category)) }}
                                </td>
                                <td class="fw-semibold">
                                    Rp {{ number_format($e->total_cost,0,',','.') }}
                                </td>
                                <td>
                                    <span class="status-pill status-{{ $status }}">
                                        {{ ucfirst($status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('persetujuan-estimasi.pelanggan.detail', $e->id) }}"
                                       class="btn btn-view">
                                        <i class="bi bi-eye-fill"></i> Lihat
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                    Belum ada estimasi biaya yang disampaikan kepada Anda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@endsection
