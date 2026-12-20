
@extends('layouts.app')

@section('content')
<style>
    .tech-card {
        background:#fff; border:1px solid #e5eee7;
        border-radius:15px; padding:23px;
        box-shadow:0 5px 20px rgba(0,0,0,.045);
        transition:.3s;
    }
    .tech-card:hover {
        box-shadow:0 10px 28px rgba(0,80,40,.09);
        transform:translateY(-3px);
    }
    .tech-icon {
        width:46px;height:46px;border-radius:11px;
        background:#e5f5ed;color:#087a42;
        display:flex;align-items:center;justify-content:center;
        font-size:22px;
    }
    .tech-title {color:#075626;font-weight:800;}
    .tech-table thead th {
        background:#edf2ef;font-size:12px;white-space:nowrap;
    }
    .tech-table tbody td {font-size:12px;vertical-align:middle;}
    .btn-detail {
        background:#07834f;color:#fff;border-radius:7px;
        padding:6px 12px;font-size:12px;font-weight:700;
        transition:.25s;
    }
    .btn-detail:hover {
        color:white;background:#045b37;
        transform:translateY(-2px);
        box-shadow:0 4px 10px rgba(7,131,79,.2);
    }
    .status-pill {
        display:inline-block;padding:5px 11px;
        border-radius:7px;font-size:11px;font-weight:700;
    }
    .status-menunggu {background:#fff0c2;color:#946000;}
    .status-disetujui {background:#d9f5df;color:#16743b;}
    .status-ditolak {background:#ffe0e0;color:#c02e2e;}
</style>

<div class="container-fluid py-3">
    <div class="tech-card">

        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="tech-icon"><i class="bi bi-clipboard-check"></i></div>
            <div>
                <h4 class="tech-title mb-1">Status Persetujuan Estimasi</h4>
                <small class="text-muted">Pantau keputusan estimasi biaya dari pelanggan.</small>
            </div>
        </div>

        <form method="GET" action="{{ route('persetujuan-estimasi.teknisi.index') }}"
              class="row g-2 mb-3">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="cari" class="form-control"
                           value="{{ request('cari') }}"
                           placeholder="Cari No. Servis / Pelanggan...">
                </div>
            </div>

            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="menunggu" @selected(request('status') == 'menunggu')>Menunggu</option>
                    <option value="disetujui" @selected(request('status') == 'disetujui')>Disetujui</option>
                    <option value="ditolak" @selected(request('status') == 'ditolak')>Ditolak</option>
                </select>
            </div>

            <div class="col-md-2">
                <button class="btn w-100 text-white" style="background:#07834f;">
                    <i class="bi bi-search"></i> Cari
                </button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover tech-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>No. Servis</th>
                        <th>Pelanggan</th>
                        <th>Perangkat</th>
                        <th>Total Estimasi</th>
                        <th>Status Persetujuan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($estimasi as $i => $e)
                        @php
                            $status = $e->approval_status ?? 'menunggu';
                        @endphp

                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td class="fw-semibold">{{ $e->request_code }}</td>
                            <td>{{ $e->nama_pelanggan }}</td>
                            <td>
                                {{ ucfirst(str_replace('_',' ',$e->device_category)) }}
                            </td>
                            <td class="fw-semibold">
                                Rp {{ number_format($e->total_cost,0,',','.') }}
                            </td>
                            <td>
                                <span class="status-pill status-{{ $status }}">
                                    {{ ucfirst($status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('persetujuan-estimasi.teknisi.detail', $e->id) }}"
                                   class="btn btn-detail">
                                    <i class="bi bi-eye-fill"></i> Lihat
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Belum ada data estimasi yang disampaikan kepada pelanggan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
