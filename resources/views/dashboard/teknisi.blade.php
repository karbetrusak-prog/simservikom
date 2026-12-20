@extends('layouts.app')

@section('content')

<style>
    :root {
        --teknisi-green: #075b2c;
        --teknisi-dark: #03451f;
        --teknisi-light: #eaf7ee;
        --teknisi-blue: #eaf3ff;
    }

    .dashboard-teknisi {
        padding: 24px;
        color: #263238;
    }

    .header-teknisi {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 22px;
    }

    .header-teknisi h3 {
        color: var(--teknisi-green);
        font-weight: 800;
        margin-bottom: 5px;
    }

    .header-teknisi p {
        color: #718096;
        margin: 0;
    }

    .teknisi-search {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .teknisi-search input {
        min-width: 260px;
        border: 1px solid #dce5df;
        border-radius: 12px;
        padding: 11px 15px;
        outline: none;
        transition: .3s;
    }

    .teknisi-search input:focus {
        border-color: var(--teknisi-green);
        box-shadow: 0 0 0 4px rgba(7, 91, 44, .10);
    }

    .btn-cari-teknisi {
        border: none;
        border-radius: 12px;
        padding: 10px 18px;
        background: var(--teknisi-green);
        color: white;
        transition: .3s;
    }

    .btn-cari-teknisi:hover {
        background: var(--teknisi-dark);
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(0, 80, 35, .2);
    }

    .statistik-teknisi {
        display: grid;
        grid-template-columns: repeat(5, minmax(150px, 1fr));
        gap: 14px;
        margin-bottom: 22px;
    }

    .stat-card {
        background: white;
        border: 1px solid #e5eee8;
        border-radius: 16px;
        padding: 18px;
        min-height: 115px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 4px 15px rgba(0, 0, 0, .035);
        transition: all .3s ease;
        cursor: pointer;
    }

    .stat-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, .10);
        border-color: #a7d7b6;
    }

    .stat-card h6 {
        font-size: 12px;
        color: #718096;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .stat-card h2 {
        font-size: 28px;
        font-weight: 800;
        margin: 0;
        color: #263238;
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        transition: .3s;
    }

    .stat-card:hover .stat-icon {
        transform: rotate(-10deg) scale(1.12);
    }

    .icon-orange {
        color: #e58b16;
        background: #fff4df;
    }

    .icon-blue {
        color: #2876ce;
        background: #eaf3ff;
    }

    .icon-green {
        color: #168348;
        background: #e6f7ec;
    }

    .icon-purple {
        color: #8056c7;
        background: #f1eaff;
    }

    .icon-gray {
        color: #536273;
        background: #edf1f5;
    }

    .panel-pekerjaan {
        background: white;
        border: 1px solid #e5eee8;
        border-radius: 17px;
        padding: 20px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, .04);
    }

    .panel-title {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 18px;
    }

    .panel-title h5 {
        color: var(--teknisi-green);
        font-weight: 800;
        margin: 0;
    }

    .filter-teknisi {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
        margin-bottom: 18px;
    }

    .filter-teknisi a {
        text-decoration: none;
        padding: 8px 15px;
        border: 1px solid #dce5df;
        border-radius: 10px;
        color: #52615a;
        font-size: 13px;
        font-weight: 600;
        transition: .25s;
    }

    .filter-teknisi a:hover,
    .filter-teknisi a.active {
        background: var(--teknisi-green);
        color: white;
        border-color: var(--teknisi-green);
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0, 80, 35, .15);
    }

    .table-teknisi {
        min-width: 850px;
        margin-bottom: 0;
    }

    .table-teknisi thead th {
        background: #edf5ef;
        color: #315b40;
        font-size: 12px;
        font-weight: 800;
        padding: 13px 10px;
        border-bottom: 1px solid #dce9df;
        white-space: nowrap;
    }

    .table-teknisi tbody td {
        padding: 13px 10px;
        font-size: 13px;
        vertical-align: middle;
    }

    .table-teknisi tbody tr {
        transition: all .25s ease;
    }

    .table-teknisi tbody tr:hover {
        background: #f0faf3;
        transform: scale(1.003);
        box-shadow: 0 3px 12px rgba(0, 80, 35, .06);
    }

    .badge-status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-ditugaskan {
        color: #805b00;
        background: #fff2c7;
    }

    .status-diterima {
        color: #1763a6;
        background: #e2f1ff;
    }

    .status-berjalan {
        color: #087443;
        background: #dcf8e8;
    }

    .status-selesai {
        color: #176b37;
        background: #d9f3df;
    }

    .status-dibatalkan {
        color: #a52b2b;
        background: #ffe5e5;
    }

    .btn-detail-teknisi {
        background: var(--teknisi-green);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 7px 12px;
        font-size: 12px;
        font-weight: 700;
        transition: .25s;
    }

    .btn-detail-teknisi:hover {
        background: var(--teknisi-dark);
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 5px 12px rgba(0, 80, 35, .2);
    }

    .detail-row {
        background: #f5faf6;
    }

    .detail-box {
        padding: 15px;
        border: 1px solid #dcece0;
        border-radius: 12px;
        background: white;
        margin: 5px 0;
    }

    .detail-box p {
        margin-bottom: 8px;
        font-size: 13px;
    }

    .detail-box strong {
        color: #315b40;
    }

    .pagination {
        margin-top: 20px;
    }

    @media (max-width: 1100px) {
        .statistik-teknisi {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 650px) {
        .dashboard-teknisi {
            padding: 14px;
        }

        .statistik-teknisi {
            grid-template-columns: repeat(2, 1fr);
        }

        .stat-card {
            padding: 13px;
        }

        .stat-card h2 {
            font-size: 23px;
        }

        .teknisi-search,
        .teknisi-search input {
            width: 100%;
        }
    }
</style>

<div class="dashboard-teknisi">

    {{-- HEADER --}}
    <div class="header-teknisi">
        <div>
            <h3><i class="bi bi-tools me-2"></i>Daftar Pekerjaan Teknisi</h3>
            <p>Kelola penjemputan, diagnosis, dan pengerjaan servis Anda.</p>
        </div>

        <form action="{{ route('dashboard.teknisi') }}" method="GET"
              class="teknisi-search">
            <input type="text"
                   name="cari"
                   value="{{ request('cari') }}"
                   placeholder="Cari nomor servis, pelanggan, atau perangkat...">

            <button type="submit" class="btn-cari-teknisi">
                <i class="bi bi-search me-1"></i> Cari
            </button>
        </form>
    </div>

    {{-- STATISTIK --}}
    <div class="statistik-teknisi">

        <div class="stat-card">
            <div>
                <h6>Menunggu Penjemputan</h6>
                <h2>{{ $menungguPenjemputan }}</h2>
            </div>
            <div class="stat-icon icon-orange">
                <i class="bi bi-truck"></i>
            </div>
        </div>

        <div class="stat-card">
            <div>
                <h6>Servis di Toko</h6>
                <h2>{{ $servisDiToko }}</h2>
            </div>
            <div class="stat-icon icon-blue">
                <i class="bi bi-house-door"></i>
            </div>
        </div>

        <div class="stat-card">
            <div>
                <h6>Sedang Dikerjakan</h6>
                <h2>{{ $sedangDikerjakan }}</h2>
            </div>
            <div class="stat-icon icon-green">
                <i class="bi bi-wrench-adjustable"></i>
            </div>
        </div>

        <div class="stat-card">
            <div>
                <h6>Menunggu Pengembalian</h6>
                <h2>{{ $menungguPengembalian }}</h2>
            </div>
            <div class="stat-icon icon-purple">
                <i class="bi bi-box-seam"></i>
            </div>
        </div>

        <div class="stat-card">
            <div>
                <h6>Pekerjaan Selesai</h6>
                <h2>{{ $pekerjaanSelesai }}</h2>
            </div>
            <div class="stat-icon icon-gray">
                <i class="bi bi-check-circle"></i>
            </div>
        </div>

    </div>

    {{-- DAFTAR PEKERJAAN --}}
    <div class="panel-pekerjaan">

        <div class="panel-title">
            <h5><i class="bi bi-clipboard-check me-2"></i>Daftar Tugas dan Jadwal Servis</h5>
            <span class="text-muted small">
                Total: {{ $pekerjaan->total() }} pekerjaan
            </span>
        </div>

        {{-- FILTER --}}
        <div class="filter-teknisi">
            <a href="{{ route('dashboard.teknisi') }}"
               class="{{ !request('status') ? 'active' : '' }}">
                Semua Pekerjaan
            </a>

            <a href="{{ route('dashboard.teknisi', ['status' => 'penjemputan']) }}"
               class="{{ request('status') == 'penjemputan' ? 'active' : '' }}">
                Penjemputan Servis
            </a>

            <a href="{{ route('dashboard.teknisi', ['status' => 'toko']) }}"
               class="{{ request('status') == 'toko' ? 'active' : '' }}">
                Servis di Toko
            </a>

            <a href="{{ route('dashboard.teknisi', ['status' => 'berjalan']) }}"
               class="{{ request('status') == 'berjalan' ? 'active' : '' }}">
                Sedang Dikerjakan
            </a>

            <a href="{{ route('dashboard.teknisi', ['status' => 'selesai']) }}"
               class="{{ request('status') == 'selesai' ? 'active' : '' }}">
                Selesai
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover table-teknisi">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>No. Servis</th>
                        <th>Pelanggan</th>
                        <th>Jenis Servis</th>
                        <th>Perangkat</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pekerjaan as $index => $item)

                        @php
                            $status = $item->assignment_status;

                            $statusLabel = [
                                'ditugaskan' => 'Ditugaskan',
                                'diterima' => 'Diterima',
                                'berjalan' => 'Sedang Dikerjakan',
                                'selesai' => 'Selesai',
                                'dibatalkan' => 'Dibatalkan',
                            ][$status] ?? ucfirst(str_replace('_', ' ', $status));

                            $statusClass = [
                                'ditugaskan' => 'status-ditugaskan',
                                'diterima' => 'status-diterima',
                                'berjalan' => 'status-berjalan',
                                'selesai' => 'status-selesai',
                                'dibatalkan' => 'status-dibatalkan',
                            ][$status] ?? 'status-ditugaskan';

                            $perangkat = trim(
                                ($item->device_brand ?? '') . ' ' .
                                ($item->device_model ?? '')
                            );

                            $jenisPerangkat = [
                                'komputer_desktop' => 'Komputer Desktop',
                                'laptop' => 'Laptop',
                                'printer' => 'Printer',
                            ][$item->device_category] ?? $item->device_category;

                            $lokasi = $item->request_method == 'jemput_perangkat'
                                ? ($item->address ?? 'Alamat pelanggan')
                                : 'Toko';
                        @endphp

                        <tr>
                            <td>{{ $pekerjaan->firstItem() + $index }}</td>

                            <td>
                                {{ $item->submitted_at
                                    ? \Carbon\Carbon::parse($item->submitted_at)->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td>
                                <strong>{{ $item->request_code }}</strong>
                            </td>

                            <td>{{ $item->nama_pelanggan ?? '-' }}</td>

                            <td>
                                {{ $item->request_method == 'jemput_perangkat'
                                    ? 'Servis (Penjemputan)'
                                    : 'Servis di Toko' }}
                            </td>

                            <td>
                                {{ $perangkat ?: $jenisPerangkat }}
                            </td>

                            <td>{{ $lokasi }}</td>

                            <td>
                                <span class="badge-status {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>

                            <td>
                                <button type="button"
                                        class="btn-detail-teknisi"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#detail{{ $item->assignment_id }}">
                                    <i class="bi bi-eye me-1"></i> Detail
                                </button>
                            </td>
                        </tr>

                        {{-- DETAIL PEKERJAAN --}}
                        <tr class="detail-row">
                            <td colspan="9" class="p-0 border-0">
                                <div class="collapse"
                                     id="detail{{ $item->assignment_id }}">
                                    <div class="detail-box m-3">

                                        <div class="row g-3">

                                            <div class="col-md-4">
                                                <h6 class="fw-bold text-success">
                                                    <i class="bi bi-person me-1"></i>
                                                    Informasi Pelanggan dan Perangkat
                                                </h6>

                                                <p>
                                                    <strong>Nama:</strong>
                                                    {{ $item->nama_pelanggan ?? '-' }}
                                                </p>

                                                <p>
                                                    <strong>WhatsApp:</strong>
                                                    {{ $item->whatsapp ?? '-' }}
                                                </p>

                                                <p>
                                                    <strong>Alamat:</strong>
                                                    {{ $item->address ?? '-' }}
                                                </p>

                                                <p>
                                                    <strong>Perangkat:</strong>
                                                    {{ $perangkat ?: $jenisPerangkat }}
                                                </p>
                                            </div>

                                            <div class="col-md-4">
                                                <h6 class="fw-bold text-success">
                                                    <i class="bi bi-clipboard-data me-1"></i>
                                                    Informasi Servis
                                                </h6>

                                                <p>
                                                    <strong>No. Servis:</strong>
                                                    {{ $item->request_code }}
                                                </p>

                                                <p>
                                                    <strong>Keluhan:</strong>
                                                    {{ $item->customer_complaint ?? '-' }}
                                                </p>

                                                <p>
                                                    <strong>Metode:</strong>
                                                    {{ $item->request_method == 'jemput_perangkat'
                                                        ? 'Penjemputan'
                                                        : 'Antar ke Toko' }}
                                                </p>

                                                <p>
                                                    <strong>Catatan Penugasan:</strong>
                                                    {{ $item->catatan_penugasan ?? '-' }}
                                                </p>
                                            </div>

                                            <div class="col-md-4">
                                                <h6 class="fw-bold text-success">
                                                    <i class="bi bi-calendar-event me-1"></i>
                                                    Jadwal Servis
                                                </h6>

                                                <p>
                                                    <strong>Mulai:</strong>
                                                    {{ $item->scheduled_start
                                                        ? \Carbon\Carbon::parse($item->scheduled_start)->format('d-m-Y H:i')
                                                        : 'Belum dijadwalkan' }}
                                                </p>

                                                <p>
                                                    <strong>Selesai:</strong>
                                                    {{ $item->scheduled_end
                                                        ? \Carbon\Carbon::parse($item->scheduled_end)->format('d-m-Y H:i')
                                                        : 'Belum dijadwalkan' }}
                                                </p>

                                                <p>
                                                    <strong>Status:</strong>
                                                    {{ $statusLabel }}
                                                </p>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-secondary"></i>
                                <h6 class="mt-3 fw-bold">Belum Ada Pekerjaan</h6>
                                <p class="text-muted small mb-0">
                                    Belum ada permintaan servis yang ditugaskan kepada Anda.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end">
            {{ $pekerjaan->links() }}
        </div>

    </div>
</div>

@endsection