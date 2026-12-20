@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Pemantauan Penugasan Teknisi dan Pengembalian</h3>
        <p class="text-muted mb-0">Pantau penugasan teknisi serta proses pengembalian perangkat pelanggan.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Total Penugasan</div>
            <h3 class="fw-bold mb-0">{{ $totalPenugasan ?? (isset($dataPenugasan) ? $dataPenugasan->count() : 0) }}</h3>
        </div></div></div>
        <div class="col-md-4"><div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Penugasan Berjalan</div>
            <h3 class="fw-bold mb-0">{{ $penugasanBerjalan ?? 0 }}</h3>
        </div></div></div>
        <div class="col-md-4"><div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Pengembalian Belum Selesai</div>
            <h3 class="fw-bold mb-0">{{ $pengembalianBelumSelesai ?? 0 }}</h3>
        </div></div></div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white fw-bold">Penugasan Teknisi</div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light"><tr>
                    <th>No.</th><th>Kode Servis</th><th>Pelanggan</th><th>Teknisi</th><th>Jadwal</th><th>Status</th>
                </tr></thead>
                <tbody>
                @forelse(($dataPenugasan ?? collect()) as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->request_code ?? '-' }}</td>
                        <td>{{ $item->nama_pelanggan ?? '-' }}</td>
                        <td>{{ $item->nama_teknisi ?? '-' }}</td>
                        <td>{{ !empty($item->scheduled_start) ? \Carbon\Carbon::parse($item->scheduled_start)->format('d-m-Y H:i') : '-' }}</td>
                        <td><span class="badge bg-info text-dark">{{ $item->assignment_status ?? '-' }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Data penugasan belum tersedia.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-bold">Pengembalian Perangkat</div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light"><tr>
                    <th>No.</th><th>Kode Servis</th><th>Penerima</th><th>Metode</th><th>Tanggal Kembali</th><th>Status</th>
                </tr></thead>
                <tbody>
                @forelse(($dataPengembalian ?? collect()) as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->request_code ?? '-' }}</td>
                        <td>{{ $item->recipient_name ?? '-' }}</td>
                        <td>{{ $item->return_method ?? '-' }}</td>
                        <td>{{ !empty($item->returned_at) ? \Carbon\Carbon::parse($item->returned_at)->format('d-m-Y H:i') : '-' }}</td>
                        <td><span class="badge bg-secondary">{{ $item->return_status ?? '-' }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Data pengembalian belum tersedia.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
