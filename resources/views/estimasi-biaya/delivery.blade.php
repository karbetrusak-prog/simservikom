
@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="estimate-icon"><i class="bi bi-send-fill"></i></div>
                <div>
                    <h4 class="fw-bold mb-1" style="color:#17315c;">Kirim Estimasi Biaya</h4>
                    <small class="text-muted">Sampaikan estimasi biaya kepada pelanggan.</small>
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

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead style="background:#edf2f7;">
                        <tr>
                            <th>No.</th>
                            <th>Nomor Servis</th>
                            <th>Nama Pelanggan</th>
                            <th>Total Biaya</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($estimasi as $i => $e)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $e->request_code }}</td>
                                <td>{{ $e->nama_pelanggan ?? '-' }}</td>
                                <td>Rp {{ number_format($e->total_cost, 0, ',', '.') }}</td>
                                <td><span class="badge bg-success">Disetujui</span></td>
                                <td>
                                    <a href="{{ route('estimasi-biaya.delivery.form', $e->id) }}"
                                       class="btn btn-sm text-white" style="background:#07834f;">
                                        <i class="bi bi-send"></i> Kirim
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Tidak ada estimasi yang menunggu penyampaian kepada pelanggan.
                                </td>
                            </tr>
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
@endsection
