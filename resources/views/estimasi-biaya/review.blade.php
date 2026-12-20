
@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="estimate-icon"><i class="bi bi-search"></i></div>
                <div>
                    <h4 class="fw-bold mb-1" style="color:#17315c;">Rincian Estimasi Biaya Servis</h4>
                    <small class="text-muted">Periksa rincian estimasi biaya servis.</small>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="row g-2 mb-3">
                <div class="col-md-4">
                    <input type="text" id="cariNomor" class="form-control"
                           placeholder="Cari nomor servis...">
                </div>
                <div class="col-md-3">
                    <input type="date" id="cariTanggal" class="form-control">
                </div>
                <div class="col-md-3">
                    <select id="cariStatus" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="menunggu_persetujuan">Menunggu Persetujuan</option>
                        <option value="disetujui">Disetujui</option>
                        <option value="ditolak">Ditolak</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn text-white w-100" style="background:#07834f;" onclick="filterTabel()">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" id="tabelReview">
                    <thead style="background:#edf2f7;">
                        <tr>
                            <th>No.</th>
                            <th>Nomor Servis</th>
                            <th>Tanggal Servis</th>
                            <th>Pelanggan</th>
                            <th>Total Biaya</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($estimasi as $i => $e)
                            <tr data-nomor="{{ strtolower($e->request_code) }}"
                                data-tanggal="{{ \Carbon\Carbon::parse($e->created_at)->format('Y-m-d') }}"
                                data-status="{{ $e->estimate_status }}">
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $e->request_code }}</td>
                                <td>{{ \Carbon\Carbon::parse($e->created_at)->format('d M Y') }}</td>
                                <td>{{ $e->nama_pelanggan ?? '-' }}</td>
                                <td>Rp {{ number_format($e->total_cost, 0, ',', '.') }}</td>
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
                                    <a href="{{ route('estimasi-biaya.review.detail', $e->id) }}"
                                       class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i> Periksa
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted">Belum ada estimasi biaya.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="text-end">
                <a href="{{ route('estimasi-biaya.index') }}" class="btn btn-light border">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.estimate-icon {width:52px;height:52px;border-radius:10px;display:flex;align-items:center;justify-content:center;background:#e5f5ed;color:#07834f;font-size:27px;}
</style>

<script>
function filterTabel() {
    const nomor = document.getElementById('cariNomor').value.toLowerCase();
    const tanggal = document.getElementById('cariTanggal').value;
    const status = document.getElementById('cariStatus').value;

    document.querySelectorAll('#tabelReview tbody tr[data-nomor]').forEach(row => {
        const cocokNomor = row.dataset.nomor.includes(nomor);
        const cocokTanggal = !tanggal || row.dataset.tanggal === tanggal;
        const cocokStatus = !status || row.dataset.status === status;

        row.style.display = cocokNomor && cocokTanggal && cocokStatus ? '' : 'none';
    });
}
</script>
@endsection
