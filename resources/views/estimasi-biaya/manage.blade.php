
@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="estimate-icon"><i class="bi bi-arrow-repeat"></i></div>
                    <div>
                        <h4 class="fw-bold mb-1" style="color:#17315c;">Kelola Estimasi Biaya Servis</h4>
                        <small class="text-muted">Ubah atau perbarui estimasi biaya servis jika diperlukan.</small>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="row g-2 mb-3">
                <div class="col-md-5">
                    <input type="text" id="cariServis" class="form-control"
                           placeholder="Masukkan nomor servis...">
                </div>
                <div class="col-md-2">
                    <button type="button" onclick="cariEstimasi()"
                            class="btn text-white w-100" style="background:#07834f;">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </div>
                <div class="col-md-5 text-md-end">
                    <a href="{{ route('estimasi-biaya.create') }}"
                       class="btn text-white" style="background:#07834f;">
                        <i class="bi bi-plus-lg"></i> Buat Estimasi
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" id="tabelKelola">
                    <thead style="background:#edf2f7;">
                        <tr>
                            <th>No.</th>
                            <th>Nomor Servis</th>
                            <th>Tanggal Revisi</th>
                            <th>Revisi</th>
                            <th>Total Biaya</th>
                            <th>Oleh</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($estimasi as $i => $e)
                            <tr data-nomor="{{ strtolower($e->request_code) }}">
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $e->request_code }}</td>
                                <td>{{ \Carbon\Carbon::parse($e->created_at)->format('d M Y H:i') }}</td>
                                <td>{{ $e->revision_no }}</td>
                                <td>Rp {{ number_format($e->total_cost, 0, ',', '.') }}</td>
                                <td>{{ $e->nama_pembuat ?? '-' }}</td>
                                <td>
                                    @if($e->estimate_status == 'menunggu_persetujuan')
                                        <span class="badge bg-warning text-dark">Menunggu Persetujuan</span>
                                    @elseif($e->estimate_status == 'disetujui')
                                        <span class="badge bg-success">Disetujui</span>
                                    @elseif($e->estimate_status == 'ditolak')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($e->estimate_status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('estimasi-biaya.history', $e->service_request_id) }}"
                                       class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i> Lihat
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Belum ada data estimasi biaya.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="alert alert-info mb-0">
                <i class="bi bi-info-circle-fill"></i>
                Revisi terbaru akan menjadi estimasi yang digunakan selanjutnya.
            </div>

        </div>
    </div>
</div>

<style>
.estimate-icon {width:52px;height:52px;border-radius:10px;display:flex;align-items:center;justify-content:center;background:#e5f5ed;color:#07834f;font-size:27px;}
</style>

<script>
function cariEstimasi() {
    const keyword = document.getElementById('cariServis').value.toLowerCase();

    document.querySelectorAll('#tabelKelola tbody tr[data-nomor]').forEach(row => {
        row.style.display = row.dataset.nomor.includes(keyword) ? '' : 'none';
    });
}
</script>
@endsection
