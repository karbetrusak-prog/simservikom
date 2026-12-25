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
        }
        .btn-verify-sm {
            background: #1d4ed8;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 12px;
            padding: 5px 8px;
            white-space: nowrap;
        }
        .btn-verify-sm:hover {
            background: #1e40af;
            color: #fff;
        }
        .btn-tolak-sm {
            background: #dc2626;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 12px;
            padding: 5px 8px;
            white-space: nowrap;
        }
        .btn-tolak-sm:hover {
            background: #b91c1c;
            color: #fff;
        }
        .btn-kirim-sm {
            background: #07845e;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 12px;
            padding: 5px 8px;
            white-space: nowrap;
        }
        .btn-kirim-sm:hover {
            background: #05634d;
            color: #fff;
        }
        .table-return th,
        .table-return td {
            vertical-align: middle;
        }
        .table-return td.wrap {
            white-space: normal;
            min-width: 150px;
        }
        .aksi-col {
            min-width: 140px;
        }
        .aksi-col .btn {
            width: 100%;
        }
        @media (max-width: 768px) {
            .return-header { padding: 16px; }
            .table-return { font-size: 12px; }
            .aksi-col { min-width: 120px; }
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
                            <th>Pembayaran</th>
                            <th>Status</th>
                            <th class="text-center aksi-col">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pengembalian as $index => $item)
                            @php
                                $approval = $item->customer_approved_fee;
                                $fee = (int) ($item->courier_fee ?? 0);
                                $isKurir = $item->method === 'kurir_eksternal';
                                $hasBukti = !empty($item->bukti_pembayaran_kurir);
                                $verified = (int) ($item->admin_verified_kurir ?? 0) === 1;

                                if ($isKurir) {
                                    if ((int)$approval === 0) {
                                        $statusLabel = 'Biaya Kurir Ditolak';
                                        $warnaStatus = 'danger';
                                    } elseif ((int)$approval === 1) {
                                        if ($item->schedule_status === 'dalam_proses') {
                                            $statusLabel = 'Dalam Pengiriman';
                                            $warnaStatus = 'primary';
                                        } elseif ($item->schedule_status === 'berhasil') {
                                            $statusLabel = 'Terkirim / Selesai';
                                            $warnaStatus = 'success';
                                        } else {
                                            $statusLabel = 'Siap Dikirim';
                                            $warnaStatus = 'info';
                                        }
                                    } else {
                                        if ($fee > 0) {
                                            $statusLabel = 'Menunggu Persetujuan Biaya';
                                            $warnaStatus = 'warning';
                                        } else {
                                            $statusLabel = 'Menunggu Biaya Kurir';
                                            $warnaStatus = 'secondary';
                                        }
                                    }
                                } else {
                                    $statusLabel = 'Siap Diambil di Toko';
                                    $warnaStatus = 'primary';
                                }
                            @endphp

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

                                <td class="wrap">
                                    <div class="fw-semibold">{{ $item->customer_name }}</div>
                                    <small class="text-muted">{{ $item->customer_phone }}</small>
                                </td>

                                <td class="wrap">
                                    {{ ucfirst(str_replace('_', ' ', $item->device_category)) }}<br>
                                    <small>{{ $item->device_brand }} {{ $item->device_model }}</small>
                                </td>

                                <td>
                                    @if($isKurir)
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

                                <td>Rp {{ number_format($fee, 0, ',', '.') }}</td>

                                <td>
                                    @if((int)$approval === 1)
                                        <span class="badge bg-success">Disetujui</span>
                                    @elseif((int)$approval === 0)
                                        <span class="badge bg-danger">Ditolak</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Belum</span>
                                    @endif
                                </td>

                                <td>
                                    @if($isKurir)
                                        @if($hasBukti)
                                            <span class="badge bg-success">Bukti Diunggah</span><br>
                                            @if($verified)
                                                <span class="badge bg-success mt-1">Terverifikasi</span>
                                            @else
                                                <span class="badge bg-secondary mt-1">Belum Diverifikasi</span>
                                            @endif
                                        @else
                                            <span class="badge bg-light text-dark border">Belum Bayar</span>
                                        @endif
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <td>
                                    <span class="badge bg-{{ $warnaStatus }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>

                                <td class="text-center aksi-col">
                                    <div class="d-flex flex-column gap-1">
                                        <a href="{{ route('pengembalian.admin.detail', $item->id) }}"
                                           class="btn btn-sm btn-return">
                                            <i class="fas fa-eye me-1"></i> Detail
                                        </a>

                                        {{-- Verifikasi langsung --}}
                                        @if($isKurir && (int)$approval === 1 && $hasBukti && !$verified)
                                            <form action="{{ route('pengembalian.admin.verifikasi-kurir', $item->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-verify-sm w-100">
                                                    <i class="fas fa-check-double me-1"></i> Verifikasi
                                                </button>
                                            </form>
                                        @endif

                                        {{-- Tolak pembayaran --}}
                                        @if($isKurir && (int)$approval === 1 && $hasBukti && !$verified)
                                            <button type="button"
                                                    class="btn btn-tolak-sm w-100"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalTolak{{ $item->id }}">
                                                <i class="fas fa-times-circle me-1"></i> Tolak
                                            </button>

                                            <div class="modal fade" id="modalTolak{{ $item->id }}" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <form action="{{ route('pengembalian.admin.tolak-pembayaran', $item->id) }}" method="POST">
                                                            @csrf
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Tolak Pembayaran Kurir</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body text-start">
                                                                <label class="form-label fw-semibold">Alasan Penolakan <span class="text-danger">*</span></label>
                                                                <textarea name="alasan_penolakan"
                                                                          class="form-control"
                                                                          rows="3"
                                                                          required
                                                                          placeholder="Contoh: Bukti transfer tidak jelas atau jumlah tidak sesuai"></textarea>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                                <button type="submit" class="btn btn-danger">Tolak Pembayaran</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        {{-- Tombol Kirim (cadangan jika sudah terverifikasi tapi masih dikonfirmasi) --}}
                                        @if($isKurir && (int)$approval === 1 && $hasBukti && $verified && $item->schedule_status === 'dikonfirmasi')
                                            <form action="{{ route('pengembalian.admin.update', $item->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="courier_name" value="{{ $item->courier_name }}">
                                                <input type="hidden" name="courier_service" value="{{ $item->courier_service }}">
                                                <input type="hidden" name="courier_fee" value="{{ $fee }}">
                                                <input type="hidden" name="schedule_status" value="dalam_proses">
                                                <input type="hidden" name="catatan_admin" value="{{ $item->notes }}">
                                                <button type="submit" class="btn btn-kirim-sm w-100">
                                                    <i class="fas fa-truck me-1"></i> Kirim
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center py-5">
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