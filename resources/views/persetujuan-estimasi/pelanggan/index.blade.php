
@extends('layouts.app')

@section('content')

<style>
    .estimasi-card {
        background: #fff;
        border: 1px solid #e5eee7;
        border-radius: 14px;
        padding: 22px;
        box-shadow: 0 4px 15px rgba(0,0,0,.04);
    }

    .estimasi-header {
        background: linear-gradient(135deg, #075626, #07834f);
        color: white;
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 22px;
    }

    .estimasi-title {
        font-weight: 800;
        margin-bottom: 5px;
    }

    .filter-box {
        background: #f8faf9;
        border: 1px solid #e5eee7;
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .estimasi-table thead th {
        background: #edf2ef;
        color: #075626;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        padding: 13px;
    }

    .estimasi-table tbody td {
        font-size: 12px;
        vertical-align: middle;
        padding: 13px;
    }

    .estimasi-table tbody tr:hover {
        background: #f4fbf6;
    }

    .badge-status {
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .status-menunggu {
        background: #fff3cd;
        color: #856404;
    }

    .status-disetujui {
        background: #d1fae5;
        color: #065f46;
    }

    .status-ditolak {
        background: #fee2e2;
        color: #991b1b;
    }

    .btn-detail {
        background: #07834f;
        color: white;
        border: none;
        padding: 7px 13px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        display: inline-block;
    }

    .btn-detail:hover {
        background: #045b37;
        color: white;
    }

    .empty-data {
        padding: 45px 20px;
        text-align: center;
        color: #6b7280;
    }

    .empty-data i {
        font-size: 45px;
        color: #07834f;
        margin-bottom: 12px;
    }
</style>

<div class="container-fluid py-3">

    {{-- HEADER --}}
    <div class="estimasi-header">
        <div class="d-flex align-items-center gap-3">
            <div style="font-size:35px;">
                <i class="bi bi-receipt-cutoff"></i>
            </div>

            <div>
                <h4 class="estimasi-title">
                    Persetujuan Estimasi Biaya
                </h4>

                <small>
                    Lihat rincian biaya servis dan berikan keputusan
                    persetujuan terhadap estimasi biaya perangkat Anda.
                </small>
            </div>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    {{-- DATA ESTIMASI --}}
    <div class="estimasi-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

            <div>
                <h5 class="fw-bold mb-1" style="color:#075626;">
                    <i class="bi bi-list-ul me-2"></i>
                    Daftar Estimasi Servis
                </h5>

                <small class="text-muted">
                    Estimasi biaya yang telah dikirim oleh teknisi.
                </small>
            </div>

            <span class="badge bg-success">
                {{ $estimasi->count() }} Estimasi
            </span>

        </div>

        {{-- FILTER --}}
        <div class="filter-box">

            <form method="GET"
                  action="{{ route('persetujuan-estimasi.pelanggan.index') }}">

                <div class="row g-2">

                    <div class="col-md-5">
                        <input type="text"
                               name="cari"
                               class="form-control form-control-sm"
                               placeholder="Cari nomor servis..."
                               value="{{ request('cari') }}">
                    </div>

                    <div class="col-md-4">
                        <select name="status"
                                class="form-select form-select-sm">

                            <option value="">
                                Semua Status Persetujuan
                            </option>

                            <option value="menunggu"
                                {{ request('status') == 'menunggu' ? 'selected' : '' }}>
                                Menunggu Persetujuan
                            </option>

                            <option value="disetujui"
                                {{ request('status') == 'disetujui' ? 'selected' : '' }}>
                                Disetujui
                            </option>

                            <option value="ditolak"
                                {{ request('status') == 'ditolak' ? 'selected' : '' }}>
                                Ditolak
                            </option>

                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">

                        <button type="submit"
                                class="btn btn-success btn-sm flex-fill">
                            <i class="bi bi-search me-1"></i>
                            Cari
                        </button>

                        <a href="{{ route('persetujuan-estimasi.pelanggan.index') }}"
                           class="btn btn-outline-secondary btn-sm">
                            Reset
                        </a>

                    </div>

                </div>

            </form>

        </div>

        {{-- TABEL --}}
        <div class="table-responsive">

            <table class="table table-bordered table-hover estimasi-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Servis</th>
                        <th>Perangkat</th>
                        <th>Merek / Model</th>
                        <th>Tanggal Estimasi</th>
                        <th>Total Estimasi</th>
                        <th>Status Persetujuan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($estimasi as $i => $e)

                        @php
                            $status = $e->approval_status ?? 'menunggu';

                            $statusClass = match($status) {
                                'disetujui' => 'status-disetujui',
                                'ditolak' => 'status-ditolak',
                                default => 'status-menunggu'
                            };

                            $statusLabel = match($status) {
                                'disetujui' => 'Disetujui',
                                'ditolak' => 'Ditolak',
                                default => 'Menunggu'
                            };
                        @endphp

                        <tr>

                            <td>
                                {{ $i + 1 }}
                            </td>

                            <td>
                                <strong style="color:#075626;">
                                    {{ $e->request_code }}
                                </strong>
                            </td>

                            <td>
                                {{ ucfirst(str_replace('_', ' ', $e->device_category ?? '-')) }}
                            </td>

                            <td>
                                {{ $e->device_brand ?? '-' }}
                                {{ $e->device_model ?? '' }}
                            </td>

                            <td>
                                {{ $e->sent_at
                                    ? \Carbon\Carbon::parse($e->sent_at)->format('d/m/Y')
                                    : '-' }}
                            </td>

                            <td>
                                <strong>
                                    Rp {{ number_format($e->total_cost ?? 0, 0, ',', '.') }}
                                </strong>
                            </td>

                            <td>
                                <span class="badge-status {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('persetujuan-estimasi.pelanggan.detail', $e->id) }}"
                                   class="btn-detail">

                                    <i class="bi bi-eye me-1"></i>
                                    Detail

                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8">

                                <div class="empty-data">

                                    <i class="bi bi-receipt"></i>

                                    <h6 class="fw-bold">
                                        Belum Ada Estimasi Biaya
                                    </h6>

                                    <p class="small mb-0">
                                        Estimasi biaya servis belum dikirim
                                        oleh teknisi atau belum tersedia.
                                    </p>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
