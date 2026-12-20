
@extends('layouts.app')

@section('content')

<style>
    /* =====================================
       DASHBOARD ADMIN
    ===================================== */

    .admin-dashboard {
        padding: 18px 8px 30px;
    }

    .dashboard-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 22px;
    }

    .dashboard-heading h4 {
        color: #075b32;
        font-size: 24px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .dashboard-heading p {
        color: #7b8790;
        font-size: 13px;
        margin: 0;
    }

    .dashboard-date {
        background: #e9f6ee;
        color: #087443;
        padding: 9px 14px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
    }

    /* =====================================
       KARTU STATISTIK
    ===================================== */

    .admin-stat-card {
        background: #fff;
        border: 1px solid #e9eeeb;
        border-radius: 13px;
        padding: 17px 15px;
        height: 100%;
        display: flex;
        align-items: center;
        gap: 13px;
        box-shadow: 0 3px 12px rgba(0,0,0,.035);
        transition: .3s ease;
        position: relative;
        overflow: hidden;
    }

    .admin-stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 23px rgba(0,0,0,.09);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        min-width: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }

    .stat-info small {
        display: block;
        color: #7c8790;
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .stat-info h3 {
        color: #24352c;
        font-size: 25px;
        font-weight: 800;
        margin: 0;
    }

    .stat-green .stat-icon {
        background: #e5f5eb;
        color: #07834f;
    }

    .stat-blue .stat-icon {
        background: #e8f2fd;
        color: #2878c7;
    }

    .stat-orange .stat-icon {
        background: #fff2e3;
        color: #e58a27;
    }

    .stat-purple .stat-icon {
        background: #f1ebfc;
        color: #8055c9;
    }

    .stat-teal .stat-icon {
        background: #e3f6f5;
        color: #149b94;
    }

    /* =====================================
       PANEL TABEL
    ===================================== */

    .dashboard-panel {
        background: #fff;
        border: 1px solid #e8eeea;
        border-radius: 13px;
        padding: 16px;
        height: 100%;
        box-shadow: 0 3px 12px rgba(0,0,0,.035);
        transition: .3s ease;
    }

    .dashboard-panel:hover {
        box-shadow: 0 8px 22px rgba(0,0,0,.07);
    }

    .panel-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 14px;
    }

    .panel-title {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #173b2c;
        font-size: 14px;
        font-weight: 800;
        margin: 0;
    }

    .panel-title i {
        color: #07834f;
        font-size: 18px;
    }

    .panel-link {
        color: #07834f;
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .panel-link:hover {
        color: #045b37;
        text-decoration: underline;
    }

    /* =====================================
       TABEL
    ===================================== */

    .admin-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 11px;
        white-space: nowrap;
    }

    .admin-table thead th {
        background: #edf4f0;
        color: #344b3d;
        padding: 11px 9px;
        font-weight: 800;
        border: 1px solid #e0e9e3;
    }

    .admin-table tbody td {
        color: #536159;
        padding: 10px 9px;
        border: 1px solid #edf0ee;
        vertical-align: middle;
    }

    .admin-table tbody tr {
        transition: .2s ease;
    }

    .admin-table tbody tr:hover {
        background: #f4faf6;
    }

    .table-responsive {
        border-radius: 8px;
    }

    /* =====================================
       BADGE STATUS
    ===================================== */

    .status-badge {
        display: inline-block;
        padding: 5px 8px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .status-menunggu {
        background: #fff3cd;
        color: #946c00;
    }

    .status-proses {
        background: #dceeff;
        color: #1764a0;
    }

    .status-selesai {
        background: #dff5e7;
        color: #087443;
    }

    .status-ditolak {
        background: #fde5e5;
        color: #c0392b;
    }

    .status-default {
        background: #edf0ee;
        color: #59645d;
    }

    .btn-detail-admin {
        background: #e6f4eb;
        border: 1px solid #cce8d7;
        color: #087443;
        border-radius: 6px;
        padding: 5px 9px;
        font-size: 10px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s;
    }

    .btn-detail-admin:hover {
        background: #07834f;
        border-color: #07834f;
        color: #fff;
    }

    /* =====================================
       KONDISI KOSONG
    ===================================== */

    .empty-table {
        text-align: center;
        padding: 28px 10px !important;
        color: #89948d !important;
    }

    .empty-table i {
        display: block;
        font-size: 28px;
        margin-bottom: 8px;
        color: #aab5ae;
    }

    .empty-table span {
        font-size: 11px;
    }

    /* =====================================
       RESPONSIVE
    ===================================== */

    @media (max-width: 768px) {
        .admin-dashboard {
            padding: 12px 2px;
        }

        .dashboard-heading h4 {
            font-size: 21px;
        }

        .admin-stat-card {
            padding: 13px 11px;
        }

        .stat-info h3 {
            font-size: 21px;
        }

        .dashboard-panel {
            padding: 12px;
        }
    }
</style>


<div class="container-fluid admin-dashboard">

    {{-- =====================================
         JUDUL DASHBOARD
    ====================================== --}}

    <div class="dashboard-heading">

        <div>
            <h4>Dashboard Admin</h4>

            <p>
                Selamat datang,
                <strong>{{ Auth::user()->name ?? 'Admin' }}</strong>!
                Berikut ringkasan aktivitas servis SIMSERVIKOM.
            </p>
        </div>

        <div class="dashboard-date">
            <i class="bi bi-calendar3 me-1"></i>
            {{ now()->translatedFormat('d F Y') }}
        </div>

    </div>


    {{-- =====================================
         KARTU STATISTIK
    ====================================== --}}

    <div class="row g-3 mb-4">

        <div class="col-6 col-xl">
            <div class="admin-stat-card stat-green">

                <div class="stat-icon">
                    <i class="bi bi-tools"></i>
                </div>

                <div class="stat-info">
                    <small>Permintaan Servis</small>
                    <h3>{{ number_format($totalPermintaan) }}</h3>
                </div>

            </div>
        </div>


        <div class="col-6 col-xl">
            <div class="admin-stat-card stat-blue">

                <div class="stat-icon">
                    <i class="bi bi-stack"></i>
                </div>

                <div class="stat-info">
                    <small>Dalam Pengerjaan</small>
                    <h3>{{ number_format($dalamPengerjaan) }}</h3>
                </div>

            </div>
        </div>


        <div class="col-6 col-xl">
            <div class="admin-stat-card stat-orange">

                <div class="stat-icon">
                    <i class="bi bi-clock-history"></i>
                </div>

                <div class="stat-info">
                    <small>Menunggu Persetujuan</small>
                    <h3>{{ number_format($menungguPersetujuan) }}</h3>
                </div>

            </div>
        </div>


        <div class="col-6 col-xl">
            <div class="admin-stat-card stat-purple">

                <div class="stat-icon">
                    <i class="bi bi-clipboard-check"></i>
                </div>

                <div class="stat-info">
                    <small>Servis Selesai</small>
                    <h3>{{ number_format($servisSelesai) }}</h3>
                </div>

            </div>
        </div>


        <div class="col-6 col-xl">
            <div class="admin-stat-card stat-teal">

                <div class="stat-icon">
                    <i class="bi bi-truck"></i>
                </div>

                <div class="stat-info">
                    <small>Penjemputan Hari Ini</small>
                    <h3>{{ number_format($penjemputanHariIni) }}</h3>
                </div>

            </div>
        </div>

    </div>


    {{-- =====================================
         BARIS PERTAMA TABEL
    ====================================== --}}

    <div class="row g-3 mb-3">

        {{-- PERMINTAAN SERVIS TERBARU --}}

        <div class="col-12 col-xl-6">

            <div class="dashboard-panel">

                <div class="panel-heading">

                    <h6 class="panel-title">
                        <i class="bi bi-clipboard-data"></i>
                        Permintaan Servis Terbaru
                    </h6>

                    <a href="{{ route('pemeriksaan.index') }}"
                       class="panel-link">
                        Lihat Semua
                    </a>

                </div>


                <div class="table-responsive">

                    <table class="admin-table">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Perangkat</th>
                                <th>Keluhan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($permintaanTerbaru as $i => $item)

                                @php
                                    $status = $item->request_status;

                                    $statusClass = match($status) {
                                        'selesai' => 'status-selesai',
                                        'dalam_pengerjaan',
                                        'menunggu_penugasan',
                                        'menunggu_pembayaran' => 'status-proses',
                                        'ditolak',
                                        'dibatalkan' => 'status-ditolak',
                                        'menunggu_persetujuan',
                                        'menunggu_pemeriksaan',
                                        'menunggu_penjemputan' => 'status-menunggu',
                                        default => 'status-default',
                                    };

                                    $statusLabel = ucwords(str_replace('_', ' ', $status));
                                @endphp

                                <tr>
                                    <td>{{ $i + 1 }}</td>

                                    <td>
                                        {{ $item->created_at
                                            ? \Carbon\Carbon::parse($item->created_at)->format('d-m-Y')
                                            : '-' }}
                                    </td>

                                    <td>{{ $item->nama_pelanggan ?? '-' }}</td>

                                    <td>
                                        {{ ucfirst(str_replace('_', ' ', $item->device_category)) }}
                                    </td>

                                    <td>
                                        {{ \Illuminate\Support\Str::limit($item->customer_complaint ?? '-', 20) }}
                                    </td>

                                    <td>
                                        <span class="status-badge {{ $statusClass }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>

                                    <td>
                                        <a href="{{ route('pemeriksaan.index') }}"
                                           class="btn-detail-admin">
                                            Detail
                                        </a>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="empty-table">
                                        <i class="bi bi-inbox"></i>
                                        <span>Belum ada permintaan servis.</span>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>


        {{-- PENGERJAAN SERVIS TERBARU --}}

        <div class="col-12 col-xl-6">

            <div class="dashboard-panel">

                <div class="panel-heading">

                    <h6 class="panel-title">
                        <i class="bi bi-wrench-adjustable"></i>
                        Pengerjaan Servis Terbaru
                    </h6>

                    <a href="{{ url('/penugasan-teknisi') }}"
                       class="panel-link">
                        Lihat Semua
                    </a>

                </div>


                <div class="table-responsive">

                    <table class="admin-table">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No. Servis</th>
                                <th>Pelanggan</th>
                                <th>Perangkat</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($pengerjaanTerbaru as $i => $item)

                                <tr>
                                    <td>{{ $i + 1 }}</td>

                                    <td>{{ $item->request_code }}</td>

                                    <td>{{ $item->nama_pelanggan ?? '-' }}</td>

                                    <td>
                                        {{ ucfirst(str_replace('_', ' ', $item->device_category)) }}
                                    </td>

                                    <td>
                                        <span class="status-badge status-proses">
                                            {{ ucwords(str_replace('_', ' ', $item->request_status)) }}
                                        </span>
                                    </td>

                                    <td>
                                        <a href="{{ url('/penugasan-teknisi') }}"
                                           class="btn-detail-admin">
                                            Detail
                                        </a>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="empty-table">
                                        <i class="bi bi-inbox"></i>
                                        <span>Belum ada pengerjaan servis.</span>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>


    {{-- =====================================
         BARIS KEDUA TABEL
    ====================================== --}}

    <div class="row g-3">

        {{-- PENJEMPUTAN SERVIS HARI INI --}}

        <div class="col-12 col-xl-6">

            <div class="dashboard-panel">

                <div class="panel-heading">

                    <h6 class="panel-title">
                        <i class="bi bi-truck"></i>
                        Penjemputan Servis Hari Ini
                    </h6>

                    <a href="{{ route('penerimaan-perangkat.index') }}"
                       class="panel-link">
                        Lihat Semua
                    </a>

                </div>


                <div class="table-responsive">

                    <table class="admin-table">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Perangkat</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($penjemputanTerbaru as $i => $item)

                                <tr>
                                    <td>{{ $i + 1 }}</td>

                                    <td>
                                        {{ $item->created_at
                                            ? \Carbon\Carbon::parse($item->created_at)->format('d-m-Y')
                                            : '-' }}
                                    </td>

                                    <td>{{ $item->nama_pelanggan ?? '-' }}</td>

                                    <td>
                                        {{ ucfirst(str_replace('_', ' ', $item->device_category)) }}
                                    </td>

                                    <td>
                                        <span class="status-badge status-menunggu">
                                            {{ ucwords(str_replace('_', ' ', $item->request_status)) }}
                                        </span>
                                    </td>

                                    <td>
                                        <a href="{{ route('penerimaan-perangkat.index') }}"
                                           class="btn-detail-admin">
                                            Detail
                                        </a>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="empty-table">
                                        <i class="bi bi-inbox"></i>
                                        <span>Tidak ada penjemputan hari ini.</span>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>


        {{-- PEMBAYARAN TERBARU --}}

        <div class="col-12 col-xl-6">

            <div class="dashboard-panel">

                <div class="panel-heading">

                    <h6 class="panel-title">
                        <i class="bi bi-credit-card"></i>
                        Pembayaran Terbaru
                    </h6>

                    <a href="{{ url('/pembayaran-servis') }}"
                       class="panel-link">
                        Lihat Semua
                    </a>

                </div>


                <div class="table-responsive">

                    <table class="admin-table">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No. Pembayaran</th>
                                <th>Pelanggan</th>
                                <th>Total</th>
                                <th>Metode</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($pembayaranTerbaru as $i => $item)

                                @php
                                    $nomor = data_get($item, 'payment_code')
                                        ?? data_get($item, 'invoice_number')
                                        ?? data_get($item, 'id')
                                        ?? '-';

                                    $total = data_get($item, 'amount')
                                        ?? data_get($item, 'total_amount')
                                        ?? data_get($item, 'total')
                                        ?? 0;

                                    $metode = data_get($item, 'payment_method')
                                        ?? data_get($item, 'method')
                                        ?? '-';

                                    $statusBayar = data_get($item, 'payment_status')
                                        ?? data_get($item, 'status')
                                        ?? '-';
                                @endphp

                                <tr>
                                    <td>{{ $i + 1 }}</td>

                                    <td>{{ $nomor }}</td>

                                    <td>
                                        {{ data_get($item, 'nama_pelanggan', '-') }}
                                    </td>

                                    <td>
                                        Rp {{ number_format((float) $total, 0, ',', '.') }}
                                    </td>

                                    <td>{{ ucfirst(str_replace('_', ' ', $metode)) }}</td>

                                    <td>
                                        <span class="status-badge status-selesai">
                                            {{ ucfirst(str_replace('_', ' ', $statusBayar)) }}
                                        </span>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="empty-table">
                                        <i class="bi bi-inbox"></i>
                                        <span>Belum ada data pembayaran.</span>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
