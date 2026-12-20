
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
@endphp

<style>
    .laporan-page {
        color: #26352d;
        padding-bottom: 30px;
    }
    .laporan-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }
    .laporan-header h3 {
        color: #173c2a;
        font-size: 23px;
        font-weight: 750;
        margin: 0 0 6px;
    }
    .laporan-header p {
        color: #84918a;
        font-size: 13px;
        margin: 0;
    }
    .laporan-card {
        background: #fff;
        border: 1px solid #e8eee9;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 4px 16px rgba(20,60,40,.04);
        margin-bottom: 20px;
    }
    .laporan-card-title {
        color: #234331;
        font-size: 15px;
        font-weight: 750;
        margin-bottom: 5px;
    }
    .laporan-card-desc {
        color: #89958d;
        font-size: 12px;
        margin-bottom: 18px;
    }
    .laporan-page label {
        font-size: 12px;
        font-weight: 650;
        color: #63736a;
        margin-bottom: 6px;
    }
    .laporan-page .form-control,
    .laporan-page .form-select {
        min-height: 41px;
        border: 1px solid #e0e8e2;
        border-radius: 9px;
        font-size: 13px;
        color: #405247;
    }
    .btn-laporan {
        border: 0;
        background: #198754;
        color: white;
        border-radius: 9px;
        padding: 10px 16px;
        font-size: 13px;
        font-weight: 650;
        text-decoration: none;
        display: inline-block;
    }
    .btn-laporan:hover {
        background: #146c43;
        color: #fff;
    }
    .btn-laporan-outline {
        border: 1px solid #dce5df;
        background: #fff;
        color: #63736a;
        border-radius: 9px;
        padding: 9px 15px;
        font-size: 13px;
        text-decoration: none;
        display: inline-block;
    }
    .btn-laporan-outline:hover {
        background: #f4f8f5;
        color: #198754;
    }
    .laporan-stat {
        background: #fff;
        border: 1px solid #e8eee9;
        border-radius: 14px;
        padding: 18px;
        height: 100%;
        box-shadow: 0 4px 16px rgba(20,60,40,.035);
    }
    .laporan-stat small {
        color: #829087;
        font-size: 12px;
        font-weight: 600;
    }
    .laporan-stat h3 {
        font-size: 26px;
        color: #203c2d;
        font-weight: 750;
        margin: 8px 0 0;
    }
    .laporan-stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
    }
    .laporan-table-wrap {
        overflow-x: auto;
    }
    .laporan-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 900px;
    }
    .laporan-table thead th {
        padding: 13px 12px;
        background: #f7faf8;
        color: #75847a;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .35px;
        border-bottom: 1px solid #e8eee9;
        white-space: nowrap;
    }
    .laporan-table tbody td {
        padding: 14px 12px;
        border-bottom: 1px solid #eff3f0;
        font-size: 12px;
        color: #53645a;
        vertical-align: middle;
    }
    .laporan-table tbody tr:last-child td {
        border-bottom: 0;
    }
    .laporan-code {
        color: #198754;
        font-weight: 750;
    }
    .laporan-muted {
        font-size: 11px;
        color: #8a968e;
    }
    .laporan-badge {
        display: inline-block;
        border-radius: 30px;
        padding: 6px 10px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }
    .laporan-badge-success { background: #e5f6ec; color: #198754; }
    .laporan-badge-warning { background: #fff4dc; color: #a56b00; }
    .laporan-badge-danger { background: #fde8e8; color: #c03939; }
    .laporan-badge-info { background: #e5f2ff; color: #2874b8; }
    .laporan-badge-primary { background: #eeeaff; color: #6552b5; }
    .laporan-badge-secondary { background: #eef1ef; color: #68766d; }
    .laporan-rekap-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 12px 0;
        border-bottom: 1px solid #eff3f0;
        font-size: 12px;
        color: #596b60;
    }
    .laporan-rekap-item:last-child {
        border-bottom: 0;
    }
    .laporan-count {
        background: #e5f6ec;
        color: #198754;
        border-radius: 20px;
        padding: 5px 10px;
        font-weight: 750;
        font-size: 11px;
    }
    .laporan-empty {
        text-align: center;
        color: #94a198;
        padding: 35px 15px;
        font-size: 13px;
    }
    .laporan-empty i {
        display: block;
        font-size: 30px;
        margin-bottom: 10px;
        color: #b9c8bd;
    }
    @media(max-width:767px) {
        .laporan-header h3 { font-size: 20px; }
        .laporan-card { padding: 15px; }
    }
    @media print {
        body { background: #fff !important; }
        .laporan-filter, .no-print, nav, aside, header {
            display: none !important;
        }
        .laporan-page { padding: 0 !important; }
        .laporan-card, .laporan-stat {
            box-shadow: none !important;
            break-inside: avoid;
        }
        .laporan-table { min-width: 100%; }
        .laporan-table thead th,
        .laporan-table tbody td {
            font-size: 9px;
            padding: 7px 5px;
        }
    }
</style>

<div class="container-fluid laporan-page">

    {{-- HEADER --}}
    <div class="laporan-header">
        <div>
            <h3>Laporan Operasional Servis</h3>
            <p>Informasi dan rekapitulasi seluruh aktivitas operasional layanan servis.</p>
        </div>
        <div class="d-flex gap-2 no-print">
            <button type="button" onclick="window.print()" class="btn-laporan">
                <i class="fas fa-print me-1"></i> Cetak Laporan
            </button>
        </div>
    </div>

    {{-- FILTER LAPORAN --}}
    <div class="laporan-card laporan-filter">
        <div class="laporan-card-title">
            <i class="fas fa-filter me-2" style="color:#198754;"></i>
            Filter Laporan
        </div>
        <div class="laporan-card-desc">
            Tentukan periode dan kriteria untuk menampilkan laporan operasional.
        </div>

        <form action="{{ route('pemilik.laporan.operasional') }}" method="GET">
            <div class="row g-3">
                <div class="col-lg-3 col-md-6">
                    <label for="tanggal_awal">Tanggal Awal</label>
                    <input type="date" id="tanggal_awal" name="tanggal_awal"
                        class="form-control" value="{{ $tanggalAwal }}" required>
                </div>

                <div class="col-lg-3 col-md-6">
                    <label for="tanggal_akhir">Tanggal Akhir</label>
                    <input type="date" id="tanggal_akhir" name="tanggal_akhir"
                        class="form-control" value="{{ $tanggalAkhir }}" required>
                </div>

                <div class="col-lg-2 col-md-6">
                    <label for="status_servis">Status Servis</label>
                    <select name="status_servis" id="status_servis" class="form-select">
                        <option value="">Semua Status</option>
                        @foreach($daftarStatus as $kode => $nama)
                            <option value="{{ $kode }}" {{ $statusServis === $kode ? 'selected' : '' }}>
                                {{ $nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2 col-md-6">
                    <label for="jenis_perangkat">Jenis Perangkat</label>
                    <select name="jenis_perangkat" id="jenis_perangkat" class="form-select">
                        <option value="">Semua Perangkat</option>
                        @foreach($namaPerangkat as $kode => $nama)
                            <option value="{{ $kode }}" {{ $jenisPerangkat === $kode ? 'selected' : '' }}>
                                {{ $nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2 col-md-6">
                    <label for="teknisi">Teknisi</label>
                    <select name="teknisi" id="teknisi" class="form-select">
                        <option value="">Semua Teknisi</option>
                        @foreach($daftarTeknisi as $teknisi)
                            <option value="{{ $teknisi->id }}"
                                {{ (string) $teknisiId === (string) $teknisi->id ? 'selected' : '' }}>
                                {{ $teknisi->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 d-flex gap-2 flex-wrap">
                    <button type="submit" class="btn-laporan">
                        <i class="fas fa-search me-1"></i> Tampilkan Laporan
                    </button>
                    <a href="{{ route('pemilik.laporan.operasional') }}"
                        class="btn-laporan-outline">
                        <i class="fas fa-undo me-1"></i> Reset Filter
                    </a>
                </div>
            </div>
        </form>

        @if($errors->any())
            <div class="alert alert-danger mt-3 mb-0">
                {{ $errors->first() }}
            </div>
        @endif
    </div>

    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-4 col-md-6">
            <div class="laporan-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small>Total Data Servis</small>
                        <h3>{{ number_format($jumlahLaporan) }}</h3>
                    </div>
                    <div class="laporan-stat-icon" style="background:#e5f6ec;color:#198754;">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                </div>
                <div class="laporan-muted mt-2">Jumlah data berdasarkan filter aktif</div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="laporan-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small>Kategori Perangkat</small>
                        <h3>{{ $rekapPerangkat->count() }}</h3>
                    </div>
                    <div class="laporan-stat-icon" style="background:#e5f2ff;color:#2874b8;">
                        <i class="fas fa-laptop"></i>
                    </div>
                </div>
                <div class="laporan-muted mt-2">Jenis perangkat dalam hasil laporan</div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="laporan-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small>Kelompok Status</small>
                        <h3>{{ $rekapStatus->count() }}</h3>
                    </div>
                    <div class="laporan-stat-icon" style="background:#fff4dc;color:#a56b00;">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                </div>
                <div class="laporan-muted mt-2">Status servis yang ditemukan</div>
            </div>
        </div>
    </div>

    {{-- REKAPITULASI --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="laporan-card h-100 mb-0">
                <div class="laporan-card-title">Rekapitulasi Status Servis</div>
                <div class="laporan-card-desc">
                    Jumlah permintaan berdasarkan status servis.
                </div>

                @forelse($rekapStatus as $item)
                    <div class="laporan-rekap-item">
                        <span>{{ $item['status'] }}</span>
                        <span class="laporan-count">{{ $item['jumlah'] }} servis</span>
                    </div>
                @empty
                    <div class="laporan-empty">
                        <i class="fas fa-chart-pie"></i>
                        Belum ada data status untuk ditampilkan.
                    </div>
                @endforelse
            </div>
        </div>

        <div class="col-lg-6">
            <div class="laporan-card h-100 mb-0">
                <div class="laporan-card-title">Rekapitulasi Jenis Perangkat</div>
                <div class="laporan-card-desc">
                    Jumlah permintaan berdasarkan kategori perangkat.
                </div>

                @forelse($rekapPerangkat as $item)
                    <div class="laporan-rekap-item">
                        <span>{{ $item['perangkat'] }}</span>
                        <span class="laporan-count">{{ $item['jumlah'] }} perangkat</span>
                    </div>
                @empty
                    <div class="laporan-empty">
                        <i class="fas fa-laptop"></i>
                        Belum ada data perangkat untuk ditampilkan.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- TABEL LAPORAN --}}
    <div class="laporan-card">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <div class="laporan-card-title">Data Laporan Operasional</div>
                <div class="laporan-card-desc mb-0">
                    Periode {{ \Carbon\Carbon::parse($tanggalAwal)->format('d/m/Y') }}
                    sampai {{ \Carbon\Carbon::parse($tanggalAkhir)->format('d/m/Y') }}
                </div>
            </div>
            <span class="laporan-count">
                {{ number_format($jumlahLaporan) }} Data
            </span>
        </div>

        <div class="laporan-table-wrap">
            <table class="laporan-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Servis</th>
                        <th>Pelanggan</th>
                        <th>Perangkat</th>
                        <th>Jenis Layanan</th>
                        <th>Teknisi</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dataLaporan as $index => $laporan)
                        @php
                            $kelas = $warnaStatus[$laporan->request_status] ?? 'secondary';
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <span class="laporan-code">{{ $laporan->request_code }}</span>
                            </td>
                            <td>
                                {{ $laporan->nama_pelanggan ?? 'Pelanggan' }}
                            </td>
                            <td>
                                <strong style="color:#334b3b;">
                                    {{ $namaPerangkat[$laporan->device_category] ?? ucfirst(str_replace('_', ' ', $laporan->device_category)) }}
                                </strong>
                                <div class="laporan-muted">
                                    {{ trim(($laporan->device_brand ?? '') . ' ' . ($laporan->device_model ?? '')) ?: '-' }}
                                </div>
                            </td>
                            <td>{{ $laporan->service_name ?? '-' }}</td>
                            <td>{{ $laporan->nama_teknisi ?: 'Belum ditugaskan' }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($laporan->submitted_at)->format('d/m/Y H:i') }}
                            </td>
                            <td>
                                <span class="laporan-badge laporan-badge-{{ $kelas }}">
                                    {{ $daftarStatus[$laporan->request_status] ?? ucfirst(str_replace('_', ' ', $laporan->request_status)) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="laporan-empty">
                                    <i class="fas fa-folder-open"></i>
                                    Tidak ditemukan data servis berdasarkan filter yang dipilih.
                                    <div class="mt-1">Silakan ubah periode atau kriteria pencarian.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3 pt-3"
            style="border-top:1px solid #eff3f0;">
            <span class="laporan-muted">
                Menampilkan {{ $dataLaporan->count() }} data laporan.
            </span>
            <button type="button" onclick="window.print()" class="btn-laporan no-print">
                <i class="fas fa-print me-1"></i> Cetak Data
            </button>
        </div>
    </div>

</div>
@endsection
