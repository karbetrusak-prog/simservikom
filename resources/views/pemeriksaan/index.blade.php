@extends('layouts.app')

@section('content')

<style>
    .pemeriksaan-page {
        --hijau: #14804a;
        --hijau-hover: #0f6a3d;
        --tinta: #14241b;
        --abu: #66756c;
        --garis: #e2ebe5;
        --kertas: #f8fbf9;
        --mint-tipis: #f4faf6;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
        color: var(--tinta);
    }
    .pemeriksaan-header {
        padding: 24px 28px;
        border-radius: 18px;
        background: linear-gradient(125deg, #0b3d2c 0%, #0f5a3c 55%, #14804a 100%);
        color: #fff;
        margin-bottom: 22px;
    }
    .pemeriksaan-header h4 { font-size: 22px; font-weight: 800; margin-bottom: 6px; }
    .pemeriksaan-header small { color: rgba(255,255,255,.8); font-size: 13.5px; }
    .pemeriksaan-card {
        border: 1px solid var(--garis);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 4px 18px rgba(20,70,45,.05);
        overflow: hidden;
    }
    .pemeriksaan-card .card-header {
        background: var(--mint-tipis);
        border-bottom: 1px solid var(--garis);
        padding: 14px 20px;
        font-weight: 700;
        color: var(--tinta);
        font-size: 15px;
    }
    .pemeriksaan-card .card-body { padding: 20px; }
    .filter-label { font-size: 12.5px; font-weight: 700; color: var(--tinta); margin-bottom: 6px; }
    .filter-control {
        min-height: 44px;
        border: 1.5px solid var(--garis);
        border-radius: 10px;
        font-size: 13.5px;
        background: var(--kertas);
    }
    .btn-filter {
        min-height: 44px;
        background: var(--hijau);
        border: none;
        color: #fff;
        border-radius: 10px;
        font-weight: 700;
        font-size: 13.5px;
    }
    .table-pemeriksaan { margin-bottom: 0; border-color: var(--garis); font-size: 13.5px; }
    .table-pemeriksaan thead th {
        background: var(--mint-tipis);
        color: var(--abu);
        font-size: 12px;
        font-weight: 700;
        padding: 12px 14px;
        border-bottom: 1px solid var(--garis);
    }
    .table-pemeriksaan tbody td {
        padding: 12px 14px;
        vertical-align: middle;
        border-bottom: 1px solid var(--garis);
    }
    .badge-status {
        display: inline-block;
        padding: 5px 11px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
        background: #eceff1;
        color: #55636b;
    }
    .btn-aksi {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        border: 1.5px solid transparent;
    }
    .btn-aksi-detail { background: #e8f0fe; color: #1d4ed8; border-color: #c7d7f5; }
    .btn-aksi-periksa { background: #e3f6ea; color: #11703f; border-color: #b7e4c7; }
    .btn-aksi-status { background: #f3f4f6; color: #374151; border-color: #d1d5db; }
</style>

<div class="container-fluid py-4 pemeriksaan-page">

    <div class="pemeriksaan-header">
        <h4>Daftar Permintaan Servis</h4>
        <small>Daftar seluruh pengajuan servis pelanggan.</small>
    </div>

    <div class="pemeriksaan-card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('pemeriksaan.index') }}">
                <div class="row g-3">
                    <div class="col-md-5">
                        <label class="filter-label">Cari Pengajuan</label>
                        <input type="text" name="cari" class="form-control filter-control" value="{{ request('cari') }}" placeholder="Nomor servis, pelanggan, atau perangkat...">
                    </div>
                    <div class="col-md-3">
                        <label class="filter-label">Status</label>
                        <select name="status" class="form-select filter-control">
                            <option value="">Semua Status</option>
                            <option value="menunggu_pemeriksaan" @selected(request('status')=='menunggu_pemeriksaan')>Menunggu Pemeriksaan</option>
                            <option value="diterima" @selected(request('status')=='diterima')>Diterima</option>
                            <option value="ditolak" @selected(request('status')=='ditolak')>Ditolak</option>
                            <option value="menunggu_penjemputan" @selected(request('status')=='menunggu_penjemputan')>Menunggu Penjemputan</option>
                            <option value="menunggu_penerimaan" @selected(request('status')=='menunggu_penerimaan')>Menunggu Penerimaan</option>
                            <option value="dalam_diagnosis" @selected(request('status')=='dalam_diagnosis')>Dalam Diagnosis</option>
                            <option value="menunggu_estimasi" @selected(request('status')=='menunggu_estimasi')>Menunggu Estimasi</option>
                            <option value="menunggu_persetujuan" @selected(request('status')=='menunggu_persetujuan')>Menunggu Persetujuan</option>
                            <option value="menunggu_penugasan" @selected(request('status')=='menunggu_penugasan')>Menunggu Penugasan</option>
                            <option value="dalam_pengerjaan" @selected(request('status')=='dalam_pengerjaan')>Dalam Pengerjaan</option>
                            <option value="menunggu_pembayaran" @selected(request('status')=='menunggu_pembayaran')>Menunggu Pembayaran</option>
                            <option value="siap_diambil" @selected(request('status')=='siap_diambil')>Siap Diambil</option>
                            <option value="selesai" @selected(request('status')=='selesai')>Selesai</option>
                            <option value="dibatalkan" @selected(request('status')=='dibatalkan')>Dibatalkan</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="filter-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control filter-control" value="{{ request('tanggal') }}">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-filter w-100">Filter</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="pemeriksaan-card">
        <div class="card-header">Data Permintaan Servis</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-pemeriksaan align-middle">
                    <thead>
                        <tr>
                            <th class="text-center" width="55">No.</th>
                            <th>No. Pengajuan</th>
                            <th>Pelanggan</th>
                            <th>Perangkat</th>
                            <th class="text-center">Tanggal Pengajuan</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" width="220">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pengajuan as $i => $item)
                            <tr>
                                <td class="text-center">{{ $pengajuan->firstItem() + $i }}</td>
                                <td class="fw-bold">{{ $item->request_code }}</td>
                                <td>{{ $item->nama_pelanggan ?? '-' }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $item->device_category ?? '-')) }} {{ $item->device_brand ?? '' }} {{ $item->device_model ?? '' }}</td>
                                <td class="text-center">{{ $item->submitted_at ? \Carbon\Carbon::parse($item->submitted_at)->format('d/m/Y') : '-' }}</td>
                                <td class="text-center">
                                    <span class="badge-status">{{ ucwords(str_replace('_', ' ', $item->request_status)) }}</span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1 flex-wrap">
                                        <a href="{{ route('pemeriksaan.detail', $item->id) }}" class="btn-aksi btn-aksi-detail">Detail</a>
                                        <a href="{{ route('pemeriksaan.kelengkapan', ['pengajuan_id' => $item->id]) }}" class="btn-aksi btn-aksi-periksa">Periksa</a>
                                        <a href="{{ route('pemeriksaan.perubahanStatus', ['pengajuan_id' => $item->id]) }}" class="btn-aksi btn-aksi-status">Status</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">Belum ada pengajuan servis.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $pengajuan->links() }}</div>
        </div>
    </div>

</div>

@endsection