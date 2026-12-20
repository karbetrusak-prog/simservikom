
@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <style>
        .return-header {
            background: linear-gradient(135deg, #05634d, #0b8f6b);
            color: white;
            border-radius: 16px;
            padding: 22px;
        }
        .return-card {
            border: 0;
            border-radius: 16px;
            box-shadow: 0 4px 18px rgba(0,0,0,.06);
            transition: .25s;
        }
        .return-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,.10);
        }
        .table-return thead {
            background: #e8f5ef;
            color: #05634d;
        }
        .table-return tbody tr {
            transition: .2s;
        }
        .table-return tbody tr:hover {
            background: #f0fdf7;
            transform: scale(1.002);
        }
        .btn-return {
            background: #07845e;
            color: white;
            border: none;
            border-radius: 8px;
        }
        .btn-return:hover {
            background: #05634d;
            color: white;
            transform: translateY(-2px);
        }
    </style>

    <div class="return-header mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-white text-success rounded-3 p-3">
                <i class="fas fa-box-open fa-2x"></i>
            </div>
            <div>
                <h3 class="fw-bold mb-1">Pengelolaan Pengembalian Perangkat</h3>
                <p class="mb-0">
                    Kelola metode, biaya pengiriman, persetujuan pelanggan, dan status pengembalian.
                </p>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card return-card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('pengembalian.admin.index') }}">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Cari Pengembalian</label>
                        <input type="text"
                               name="search"
                               class="form-control"
                               value="{{ request('search') }}"
                               placeholder="Nomor servis atau nama pelanggan">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Filter Status</label>
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            @foreach([
                                'menunggu',
                                'dikonfirmasi',
                                'dalam_proses',
                                'berhasil',
                                'gagal',
                                'dibatalkan'
                            ] as $status)
                                <option value="{{ $status }}"
                                    {{ request('status') === $status ? 'selected' : '' }}>
                                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button class="btn btn-return w-100 py-2">
                            <i class="fas fa-search me-1"></i> Cari
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card return-card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">
                    <i class="fas fa-list text-success me-2"></i>
                    Data Pengembalian
                </h5>
                <span class="badge bg-success">
                    {{ $pengembalian->total() }} Data
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle table-return">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>No. Pengembalian</th>
                            <th>No. Servis</th>
                            <th>Pelanggan</th>
                            <th>Perangkat</th>
                            <th>Metode</th>
                            <th>Biaya Kurir</th>
                            <th>Persetujuan</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pengembalian as $index => $item)
                            <tr>
                                <td class="text-center">
                                    {{ $pengembalian->firstItem() + $index }}
                                </td>

                                <td>
                                    <span class="fw-semibold">
                                        RB-{{ str_pad($item->id, 6, '0', STR_PAD_LEFT) }}
                                    </span>
                                </td>

                                <td>{{ $item->request_code }}</td>

                                <td>
                                    <div class="fw-semibold">{{ $item->customer_name }}</div>
                                    <small class="text-muted">{{ $item->customer_phone }}</small>
                                </td>

                                <td>
                                    {{ ucfirst(str_replace('_', ' ', $item->device_category)) }}
                                    {{ $item->device_brand }}
                                    {{ $item->device_model }}
                                </td>

                                <td>
                                    @if($item->method === 'kurir_eksternal')
                                        <span class="badge bg-info text-dark">
                                            <i class="fas fa-shipping-fast me-1"></i>
                                            Kurir Eksternal
                                        </span>
                                    @else
                                        <span class="badge bg-primary">
                                            <i class="fas fa-store me-1"></i>
                                            Diambil di Toko
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    Rp {{ number_format($item->courier_fee ?? 0, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if($item->customer_approved_fee === 1 || $item->customer_approved_fee === true)
                                        <span class="badge bg-success">Disetujui</span>
                                    @elseif($item->customer_approved_fee === 0 || $item->customer_approved_fee === false)
                                        <span class="badge bg-danger">Ditolak</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Belum</span>
                                    @endif
                                </td>

                                <td>
                                    @php
                                        $warnaStatus = [
                                            'menunggu' => 'warning',
                                            'dikonfirmasi' => 'info',
                                            'dalam_proses' => 'primary',
                                            'berhasil' => 'success',
                                            'gagal' => 'danger',
                                            'dibatalkan' => 'secondary',
                                        ];
                                    @endphp

                                    <span class="badge bg-{{ $warnaStatus[$item->schedule_status] ?? 'secondary' }}">
                                        {{ ucfirst(str_replace('_', ' ', $item->schedule_status)) }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('pengembalian.admin.detail', $item->id) }}"
                                       class="btn btn-sm btn-return">
                                        <i class="fas fa-eye me-1"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-5">
                                    <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                    <div class="fw-bold">Belum ada data pengembalian</div>
                                    <small class="text-muted">
                                        Data akan tampil setelah pelanggan memilih metode pengembalian.
                                    </small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $pengembalian->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
