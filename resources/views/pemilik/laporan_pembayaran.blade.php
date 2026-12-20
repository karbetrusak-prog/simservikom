@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Laporan Pembayaran dan Pendapatan</h3>
            <p class="text-muted mb-0">Ringkasan transaksi pembayaran layanan servis.</p>
        </div>
        <button type="button" onclick="window.print()" class="btn btn-success">
            <i class="fas fa-print me-1"></i> Cetak
        </button>
    </div>

    <form method="GET" action="{{ route('pemilik.laporan.pembayaran') }}" class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Tanggal Awal</label>
                    <input type="date" name="tanggal_awal" class="form-control"
                           value="{{ request('tanggal_awal') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal Akhir</label>
                    <input type="date" name="tanggal_akhir" class="form-control"
                           value="{{ request('tanggal_akhir') }}">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button class="btn btn-success" type="submit"><i class="fas fa-filter me-1"></i> Terapkan</button>
                    <a href="{{ route('pemilik.laporan.pembayaran') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </div>
        </div>
    </form>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <div class="text-muted small">Jumlah Transaksi</div>
                <h3 class="fw-bold mb-0">{{ $jumlahTransaksi ?? (isset($dataPembayaran) ? $dataPembayaran->count() : 0) }}</h3>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <div class="text-muted small">Total Pendapatan</div>
                <h3 class="fw-bold text-success mb-0">Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}</h3>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <div class="text-muted small">Pembayaran Menunggu Verifikasi</div>
                <h3 class="fw-bold mb-0">{{ $pembayaranMenunggu ?? 0 }}</h3>
            </div></div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-bold">Rincian Pembayaran</div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No.</th><th>Kode Servis</th><th>Pelanggan</th><th>Tanggal</th>
                        <th>Nominal</th><th>Status</th>
                    </tr>
                </thead>
                <tbody>
                @forelse(($dataPembayaran ?? collect()) as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->request_code ?? '-' }}</td>
                        <td>{{ $item->nama_pelanggan ?? '-' }}</td>
                        <td>{{ !empty($item->tanggal_pembayaran) ? \Carbon\Carbon::parse($item->tanggal_pembayaran)->format('d-m-Y') : '-' }}</td>
                        <td>Rp {{ number_format($item->nominal ?? 0, 0, ',', '.') }}</td>
                        <td><span class="badge bg-secondary">{{ $item->status_pembayaran ?? '-' }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Data pembayaran belum tersedia.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<style>
@media print {
    .sidebar, .main-sidebar, .navbar, .no-print, button, form { display:none !important; }
    .container-fluid { width:100% !important; }
    body { background:#fff !important; }
}
</style>
@endsection
