@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Cetak dan Unduh Laporan Operasional</h3>
            <p class="text-muted mb-0">Pilih periode laporan operasional servis yang ingin dicetak atau disimpan.</p>
        </div>
        <button type="button" onclick="window.print()" class="btn btn-success">
            <i class="fas fa-print me-1"></i> Cetak / Simpan PDF
        </button>
    </div>

    <form method="GET" action="{{ route('pemilik.laporan.cetak') }}" class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Tanggal Awal</label>
                    <input type="date" name="tanggal_awal" class="form-control" value="{{ request('tanggal_awal') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal Akhir</label>
                    <input type="date" name="tanggal_akhir" class="form-control" value="{{ request('tanggal_akhir') }}">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-success"><i class="fas fa-filter me-1"></i> Tampilkan</button>
                    <a href="{{ route('pemilik.laporan.cetak') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </div>
        </div>
    </form>

    <div class="card border-0 shadow-sm" id="area-laporan">
        <div class="card-header bg-white">
            <h5 class="fw-bold mb-1">Laporan Operasional Servis</h5>
            <div class="text-muted small">
                Periode: {{ request('tanggal_awal', '-') }} sampai {{ request('tanggal_akhir', '-') }}
            </div>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light"><tr>
                    <th>No.</th><th>Kode Servis</th><th>Pelanggan</th><th>Perangkat</th><th>Layanan</th><th>Teknisi</th><th>Tanggal Pengajuan</th><th>Status</th>
                </tr></thead>
                <tbody>
                @forelse(($dataLaporan ?? collect()) as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->request_code ?? '-' }}</td>
                        <td>{{ $item->nama_pelanggan ?? '-' }}</td>
                        <td>{{ trim(($item->device_brand ?? '') . ' ' . ($item->device_model ?? '')) ?: ($item->device_category ?? '-') }}</td>
                        <td>{{ $item->service_name ?? '-' }}</td>
                        <td>{{ $item->nama_teknisi ?? '-' }}</td>
                        <td>{{ !empty($item->submitted_at) ? \Carbon\Carbon::parse($item->submitted_at)->format('d-m-Y') : '-' }}</td>
                        <td>{{ $item->request_status ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Data laporan belum tersedia untuk periode ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<style>
@media print {
    .sidebar, .main-sidebar, .navbar, button, form { display:none !important; }
    body { background:#fff !important; }
    #area-laporan { border:0 !important; box-shadow:none !important; }
}
</style>
@endsection
