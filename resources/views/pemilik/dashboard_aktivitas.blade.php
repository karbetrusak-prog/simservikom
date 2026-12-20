
@extends('layouts.app')

@section('content')
@php
    $namaPerangkat = [
        'komputer_desktop' => 'Komputer Desktop',
        'laptop' => 'Laptop',
        'printer' => 'Printer',
    ];

    $warnaStatus = [
        'menunggu_pemeriksaan' => 'warning',
        'diterima' => 'info',
        'ditolak' => 'danger',
        'menunggu_penjemputan' => 'warning',
        'menunggu_penerimaan' => 'warning',
        'dalam_diagnosis' => 'primary',
        'menunggu_estimasi' => 'info',
        'menunggu_persetujuan' => 'warning',
        'menunggu_penugasan' => 'info',
        'dalam_pengerjaan' => 'primary',
        'menunggu_pembayaran' => 'warning',
        'siap_diambil' => 'success',
        'selesai' => 'success',
        'dibatalkan' => 'danger',
    ];

    $maksGrafik = max(1, (int) $grafikServis->max('total'));
    $totalGrafik = max(1, $grafikServis->sum('total'));
@endphp

<style>
    .sim-page {
        color: #26352d;
        padding-bottom: 30px;
    }
    .sim-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .sim-heading h3 {
        font-size: 23px;
        font-weight: 750;
        margin: 0 0 6px;
        color: #173c2a;
    }
    .sim-heading p {
        margin: 0;
        color: #84918a;
        font-size: 13px;
    }
    .sim-date {
        background: #fff;
        border: 1px solid #e5ebe7;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 22px;
        box-shadow: 0 3px 12px rgba(20, 60, 40, .035);
    }
    .sim-date label {
        font-size: 12px;
        font-weight: 650;
        color: #63736a;
        margin-bottom: 6px;
    }
    .sim-date .form-control {
        border-radius: 9px;
        border-color: #e0e8e2;
        min-height: 40px;
        font-size: 13px;
    }
    .btn-sim {
        background: #198754;
        color: #fff;
        border: 0;
        border-radius: 9px;
        padding: 10px 17px;
        font-size: 13px;
        font-weight: 650;
    }
    .btn-sim:hover {
        background: #146c43;
        color: #fff;
    }
    .sim-reset {
        color: #65756b;
        border: 1px solid #dce5df;
        border-radius: 9px;
        padding: 9px 15px;
        font-size: 13px;
        text-decoration: none;
        display: inline-block;
    }
    .sim-reset:hover {
        background: #f4f8f5;
        color: #198754;
    }
    .sim-kpi {
        background: #fff;
        border: 1px solid #e8eee9;
        border-radius: 15px;
        padding: 19px;
        height: 100%;
        box-shadow: 0 4px 16px rgba(20, 60, 40, .04);
        transition: .2s;
    }
    .sim-kpi:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 22px rgba(20, 60, 40, .08);
    }
    .sim-kpi-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 17px;
    }
    .sim-kpi-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 18px;
    }
    .sim-kpi small {
        color: #829087;
        font-size: 12px;
        font-weight: 600;
    }
    .sim-kpi h3 {
        font-size: 27px;
        font-weight: 750;
        color: #203c2d;
        margin: 5px 0 0;
    }
    .sim-section {
        background: #fff;
        border: 1px solid #e8eee9;
        border-radius: 15px;
        padding: 20px;
        height: 100%;
        box-shadow: 0 4px 16px rgba(20, 60, 40, .035);
    }
    .sim-section-title {
        font-size: 15px;
        font-weight: 750;
        color: #234331;
        margin-bottom: 4px;
    }
    .sim-section-subtitle {
        color: #89958d;
        font-size: 12px;
        margin-bottom: 20px;
    }
    .sim-chart {
        display: flex;
        align-items: end;
        gap: 10px;
        height: 190px;
        padding: 10px 3px 0;
        overflow-x: auto;
    }
    .sim-chart-item {
        min-width: 32px;
        flex: 1;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: end;
        align-items: center;
        gap: 7px;
    }
    .sim-chart-value {
        font-size: 10px;
        color: #68796e;
        font-weight: 650;
    }
    .sim-chart-bar {
        width: 100%;
        max-width: 35px;
        min-height: 3px;
        border-radius: 7px 7px 2px 2px;
        background: linear-gradient(180deg, #39b879, #198754);
    }
    .sim-chart-label {
        font-size: 10px;
        color: #8a968e;
        white-space: nowrap;
    }
    .sim-progress-row {
        margin-bottom: 17px;
    }
    .sim-progress-info {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 7px;
        font-size: 12px;
    }
    .sim-progress-info span:first-child {
        color: #596b60;
    }
    .sim-progress-info strong {
        color: #294936;
    }
    .sim-progress {
        height: 7px;
        background: #edf2ee;
        border-radius: 20px;
        overflow: hidden;
    }
    .sim-progress-bar {
        height: 100%;
        background: #239b62;
        border-radius: 20px;
    }
    .sim-table-wrap {
        overflow-x: auto;
    }
    .sim-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 720px;
    }
    .sim-table thead th {
        background: #f7faf8;
        color: #75847a;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 13px 12px;
        border-bottom: 1px solid #e8eee9;
        white-space: nowrap;
    }
    .sim-table tbody td {
        padding: 14px 12px;
        border-bottom: 1px solid #eff3f0;
        font-size: 12px;
        color: #53645a;
        vertical-align: middle;
    }
    .sim-table tbody tr:last-child td {
        border-bottom: 0;
    }
    .sim-code {
        color: #198754;
        font-weight: 750;
    }
    .sim-device {
        font-weight: 650;
        color: #334b3b;
    }
    .sim-muted {
        color: #8a968e;
        font-size: 11px;
    }
    .sim-badge {
        display: inline-block;
        border-radius: 30px;
        padding: 6px 10px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }
    .sim-badge-success { background: #e5f6ec; color: #198754; }
    .sim-badge-warning { background: #fff4dc; color: #a56b00; }
    .sim-badge-danger { background: #fde8e8; color: #c03939; }
    .sim-badge-info { background: #e5f2ff; color: #2874b8; }
    .sim-badge-primary { background: #eeeaff; color: #6552b5; }
    .sim-badge-secondary { background: #eef1ef; color: #68766d; }
    .sim-empty {
        text-align: center;
        padding: 35px 15px;
        color: #94a198;
        font-size: 13px;
    }
    .sim-empty i {
        display: block;
        font-size: 30px;
        margin-bottom: 10px;
        color: #b9c8bd;
    }
    @media(max-width:767px) {
        .sim-heading h3 { font-size: 20px; }
        .sim-section { padding: 15px; }
        .sim-kpi { padding: 15px; }
        .sim-kpi h3 { font-size: 23px; }
    }
</style>

<div class="container-fluid sim-page">

    {{-- HEADER --}}
    <div class="sim-heading">
        <div>
            <h3>Dashboard Aktivitas Servis</h3>
            <p>Pantau aktivitas dan perkembangan layanan servis SIMSERVIKOM.</p>
        </div>
        <div class="text-muted" style="font-size:12px;">
            <i class="far fa-calendar-alt me-1"></i>
            {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
        </div>
    </div>

    {{-- FILTER TANGGAL --}}
    <form action="{{ route('pemilik.dashboard.aktivitas') }}" method="GET" class="sim-date">
        <div class="row align-items-end g-3">
            <div class="col-md-4 col-sm-6">
                <label for="tanggal_awal">Tanggal Awal</label>
                <input type="date" name="tanggal_awal" id="tanggal_awal"
                    class="form-control" value="{{ $tanggalAwal }}">
            </div>
            <div class="col-md-4 col-sm-6">
                <label for="tanggal_akhir">Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir" id="tanggal_akhir"
                    class="form-control" value="{{ $tanggalAkhir }}">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn-sim">
                    <i class="fas fa-filter me-1"></i> Terapkan
                </button>
                <a href="{{ route('pemilik.dashboard.aktivitas') }}" class="sim-reset">
                    Reset
                </a>
            </div>
        </div>
        @if($errors->any())
            <div class="alert alert-danger mt-3 mb-0 py-2">
                {{ $errors->first() }}
            </div>
        @endif
    </form>

    {{-- KARTU STATISTIK --}}
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="sim-kpi">
                <div class="sim-kpi-top">
                    <small>Total Permintaan Servis</small>
                    <div class="sim-kpi-icon" style="background:#e5f6ec;color:#198754;">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                </div>
                <h3>{{ number_format($totalServis) }}</h3>
                <small>Seluruh permintaan pada periode ini</small>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="sim-kpi">
                <div class="sim-kpi-top">
                    <small>Servis Dalam Proses</small>
                    <div class="sim-kpi-icon" style="background:#e5f2ff;color:#2874b8;">
                        <i class="fas fa-tools"></i>
                    </div>
                </div>
                <h3>{{ number_format($servisProses) }}</h3>
                <small>Servis yang masih ditangani</small>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="sim-kpi">
                <div class="sim-kpi-top">
                    <small>Servis Selesai</small>
                    <div class="sim-kpi-icon" style="background:#e5f6ec;color:#198754;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                <h3>{{ number_format($servisSelesai) }}</h3>
                <small>Permintaan yang telah diselesaikan</small>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="sim-kpi">
                <div class="sim-kpi-top">
                    <small>Tidak Dilanjutkan</small>
                    <div class="sim-kpi-icon" style="background:#fde8e8;color:#c03939;">
                        <i class="fas fa-times-circle"></i>
                    </div>
                </div>
                <h3>{{ number_format($servisTidakDilanjutkan) }}</h3>
                <small>Servis ditolak atau dibatalkan</small>
            </div>
        </div>
    </div>

    {{-- GRAFIK DAN REKAP --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="sim-section">
                <div class="sim-section-title">Grafik Permintaan Servis</div>
                <div class="sim-section-subtitle">
                    Jumlah permintaan servis berdasarkan tanggal pengajuan.
                </div>

                @if($grafikServis->count() > 0)
                    <div class="sim-chart">
                        @foreach($grafikServis as $grafik)
                            @php
                                $tinggi = max(3, ($grafik->total / $maksGrafik) * 145);
                            @endphp
                            <div class="sim-chart-item">
                                <span class="sim-chart-value">{{ $grafik->total }}</span>
                                <div class="sim-chart-bar"
                                    style="height: {{ $tinggi }}px;"
                                    title="{{ $grafik->total }} permintaan">
                                </div>
                                <span class="sim-chart-label">
                                    {{ \Carbon\Carbon::parse($grafik->tanggal)->format('d/m') }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="sim-empty">
                        <i class="fas fa-chart-bar"></i>
                        Belum ada data permintaan servis pada periode ini.
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sim-section">
                <div class="sim-section-title">Kategori Perangkat</div>
                <div class="sim-section-subtitle">
                    Distribusi permintaan berdasarkan perangkat.
                </div>

                @forelse($statistikPerangkat as $perangkat)
                    @php
                        $jumlah = (int) $perangkat->total;
                        $persen = $totalServis > 0 ? ($jumlah / $totalServis) * 100 : 0;
                    @endphp
                    <div class="sim-progress-row">
                        <div class="sim-progress-info">
                            <span>{{ $namaPerangkat[$perangkat->device_category] ?? ucfirst(str_replace('_', ' ', $perangkat->device_category)) }}</span>
                            <strong>{{ $jumlah }} ({{ number_format($persen, 1) }}%)</strong>
                        </div>
                        <div class="sim-progress">
                            <div class="sim-progress-bar" style="width:{{ $persen }}%;"></div>
                        </div>
                    </div>
                @empty
                    <div class="sim-empty">
                        Belum ada data kategori perangkat.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- REKAP STATUS --}}
    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="sim-section">
                <div class="sim-section-title">Rekapitulasi Status Servis</div>
                <div class="sim-section-subtitle">
                    Ringkasan jumlah permintaan berdasarkan status terakhir.
                </div>

                <div class="row g-3">
                    @forelse($statistikStatus as $status)
                        @php
                            $jumlah = (int) $status->total;
                            $persen = $totalServis > 0 ? ($jumlah / $totalServis) * 100 : 0;
                            $kelas = $warnaStatus[$status->request_status] ?? 'secondary';
                        @endphp
                        <div class="col-xl-3 col-md-4 col-sm-6">
                            <div class="p-3 rounded-3" style="background:#f8faf8;border:1px solid #edf1ed;">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="sim-muted">
                                        {{ $daftarStatus[$status->request_status] ?? ucfirst(str_replace('_', ' ', $status->request_status)) }}
                                    </span>
                                    <span class="sim-badge sim-badge-{{ $kelas }}">
                                        {{ $jumlah }}
                                    </span>
                                </div>
                                <div class="sim-progress">
                                    <div class="sim-progress-bar" style="width:{{ $persen }}%;"></div>
                                </div>
                                <div class="sim-muted mt-2">{{ number_format($persen, 1) }}% dari total servis</div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 sim-empty">
                            Belum ada data status servis.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- SERVIS TERBARU --}}
    <div class="sim-section">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <div class="sim-section-title">Permintaan Servis Terbaru</div>
                <div class="sim-section-subtitle mb-0">
                    Maksimal 10 permintaan servis terbaru pada periode yang dipilih.
                </div>
            </div>
            <a href="{{ route('pemilik.laporan.operasional') }}"
                class="btn-sim text-decoration-none">
                <i class="fas fa-file-alt me-1"></i> Lihat Laporan
            </a>
        </div>

        <div class="sim-table-wrap">
            <table class="sim-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Servis</th>
                        <th>Pelanggan</th>
                        <th>Perangkat</th>
                        <th>Jenis Layanan</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($servisTerbaru as $index => $servis)
                        @php
                            $kelas = $warnaStatus[$servis->request_status] ?? 'secondary';
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><span class="sim-code">{{ $servis->request_code }}</span></td>
                            <td>{{ $servis->nama_pelanggan ?? 'Pelanggan' }}</td>
                            <td>
                                <div class="sim-device">
                                    {{ $namaPerangkat[$servis->device_category] ?? ucfirst(str_replace('_', ' ', $servis->device_category)) }}
                                </div>
                                <div class="sim-muted">
                                    {{ trim(($servis->device_brand ?? '') . ' ' . ($servis->device_model ?? '')) ?: '-' }}
                                </div>
                            </td>
                            <td>{{ $servis->service_name ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($servis->submitted_at)->format('d/m/Y H:i') }}</td>
                            <td>
                                <span class="sim-badge sim-badge-{{ $kelas }}">
                                    {{ $daftarStatus[$servis->request_status] ?? ucfirst(str_replace('_', ' ', $servis->request_status)) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="sim-empty">
                                    <i class="fas fa-inbox"></i>
                                    Belum ada permintaan servis pada periode ini.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
