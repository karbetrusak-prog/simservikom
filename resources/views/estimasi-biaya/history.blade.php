
@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <div class="card border-0 shadow-sm mx-auto" style="max-width:1050px;">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="estimate-icon"><i class="bi bi-arrow-repeat"></i></div>
                    <div>
                        <h4 class="fw-bold mb-1" style="color:#17315c;">Riwayat Estimasi Biaya Servis</h4>
                        <small class="text-muted">Lihat riwayat revisi estimasi biaya servis.</small>
                    </div>
                </div>

                <a href="{{ route('estimasi-biaya.create', ['service_request_id' => $permintaan->id]) }}"
                   class="btn text-white" style="background:#07834f;">
                    <i class="bi bi-plus-lg"></i> Buat Estimasi
                </a>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nomor Servis</label>
                    <input type="text" class="form-control"
                           value="{{ $permintaan->request_code }}" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Status Permintaan Servis</label>
                    <input type="text" class="form-control"
                           value="{{ str_replace('_', ' ', ucfirst($permintaan->request_status)) }}" readonly>
                </div>
            </div>

            <label class="fw-semibold mb-2">Riwayat Estimasi</label>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead style="background:#edf2f7;">
                        <tr>
                            <th>No.</th>
                            <th>Tanggal Revisi</th>
                            <th>Revisi</th>
                            <th>Total Biaya</th>
                            <th>Estimasi Waktu</th>
                            <th>Oleh</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($estimasi as $i => $e)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ \Carbon\Carbon::parse($e->created_at)->format('d M Y H:i') }}</td>
                                <td>{{ $e->revision_no }}</td>
                                <td>Rp {{ number_format($e->total_cost, 0, ',', '.') }}</td>
                                <td>{{ $e->estimated_duration }}</td>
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
                                    <a href="{{ route('estimasi-biaya.review.detail', $e->id) }}"
                                       class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i> Lihat
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Belum ada riwayat estimasi untuk nomor servis ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="alert alert-info mt-3">
                <i class="bi bi-info-circle-fill"></i>
                Revisi terbaru akan menjadi estimasi yang digunakan selanjutnya. Riwayat revisi sebelumnya tetap tersimpan.
            </div>

            <div class="text-end">
                <a href="{{ route('estimasi-biaya.kelola') }}" class="btn btn-light border">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>

        </div>
    </div>
</div>

<style>
.estimate-icon {width:52px;height:52px;border-radius:10px;display:flex;align-items:center;justify-content:center;background:#e5f5ed;color:#07834f;font-size:27px;}
</style>
@endsection
