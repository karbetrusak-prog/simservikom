@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Rekapitulasi Pekerjaan Teknisi</h3>
            <p class="text-muted mb-0">Ringkasan pekerjaan dan penyelesaian servis oleh teknisi.</p>
        </div>
        <button type="button" onclick="window.print()" class="btn btn-success">
            <i class="fas fa-print me-1"></i> Cetak Rekap
        </button>
    </div>

    <form method="GET" action="{{ route('pemilik.rekap.teknisi') }}" class="card border-0 shadow-sm mb-4">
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
                    <button class="btn btn-success" type="submit"><i class="fas fa-filter me-1"></i> Terapkan</button>
                    <a href="{{ route('pemilik.rekap.teknisi') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </div>
        </div>
    </form>

    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Jumlah Teknisi</div>
            <h3 class="fw-bold mb-0">{{ $jumlahTeknisi ?? (isset($rekapTeknisi) ? $rekapTeknisi->count() : 0) }}</h3>
        </div></div></div>
        <div class="col-md-4"><div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Total Pekerjaan</div>
            <h3 class="fw-bold mb-0">{{ $totalPekerjaan ?? 0 }}</h3>
        </div></div></div>
        <div class="col-md-4"><div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Pekerjaan Selesai</div>
            <h3 class="fw-bold text-success mb-0">{{ $pekerjaanSelesai ?? 0 }}</h3>
        </div></div></div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-bold">Rincian Pekerjaan per Teknisi</div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light"><tr>
                    <th>No.</th><th>Nama Teknisi</th><th>Total Pekerjaan</th><th>Selesai</th><th>Dalam Pengerjaan</th><th>Keterangan</th>
                </tr></thead>
                <tbody>
                @forelse(($rekapTeknisi ?? collect()) as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nama_teknisi ?? '-' }}</td>
                        <td>{{ $item->total_pekerjaan ?? 0 }}</td>
                        <td>{{ $item->pekerjaan_selesai ?? 0 }}</td>
                        <td>{{ $item->pekerjaan_berjalan ?? 0 }}</td>
                        <td>{{ $item->keterangan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Rekap pekerjaan teknisi belum tersedia.</td></tr>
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
}
</style>
@endsection
