@extends('layouts.app')

@section('content')

<style>
    .penerimaan-index {
        padding: 24px;
        color: #1f2937;
    }

    .penerimaan-index h4 {
        font-weight: 800;
        color: #14532d;
    }

    .penerimaan-index .card-step {
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        padding: 22px;
        height: 100%;
        display: flex;
        align-items: center;
        gap: 18px;
        transition: .25s;
        text-decoration: none;
        color: inherit;
    }

    .penerimaan-index .card-step:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(0,0,0,.08);
    }

    .penerimaan-index .card-step.step-a {
        background: #eafaf0;
    }
    .penerimaan-index .card-step.step-b {
        background: #eaf4ff;
    }
    .penerimaan-index .card-step.step-c {
        background: #f3edff;
    }

    .penerimaan-index .step-icon {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        flex-shrink: 0;
    }

    .penerimaan-index .step-a .step-icon {
        background: #d1fae5;
        color: #047857;
    }
    .penerimaan-index .step-b .step-icon {
        background: #dbeafe;
        color: #1d4ed8;
    }
    .penerimaan-index .step-c .step-icon {
        background: #e9d5ff;
        color: #7e22ce;
    }

    .penerimaan-index .step-code {
        font-size: 13px;
        font-weight: 700;
        color: #374151;
    }

    .penerimaan-index .step-title {
        font-size: 17px;
        font-weight: 800;
        color: #111827;
        margin: 4px 0;
        line-height: 1.35;
    }

    .penerimaan-index .step-desc {
        font-size: 12.5px;
        color: #6b7280;
    }

    .penerimaan-index .btn-masuk {
        margin-left: auto;
        padding: 9px 18px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 13px;
        color: #fff;
        text-decoration: none;
        flex-shrink: 0;
    }

    .step-a .btn-masuk { background: #047857; }
    .step-b .btn-masuk { background: #1d4ed8; }
    .step-c .btn-masuk { background: #7e22ce; }

    .penerimaan-index .btn-masuk:hover {
        filter: brightness(.92);
        color: #fff;
    }

    .btn-masuk-disabled {
        opacity: .5;
        pointer-events: none;
    }

    .table-penerimaan th {
        background: #e6f7ef;
        font-size: 12.5px;
        color: #14532d;
        white-space: nowrap;
    }
    .table-penerimaan td {
        font-size: 13.5px;
        vertical-align: middle;
    }

    .badge-status {
        display: inline-block;
        padding: 5px 11px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
        background: #def4fa;
        color: #0a6a80;
    }
</style>

<div class="container-fluid penerimaan-index">

    <div class="d-flex align-items-center gap-3 mb-2">
        <i class="bi bi-box-seam fs-3 text-success"></i>
        <h4 class="mb-0">B.4 Penerimaan Perangkat Servis</h4>
    </div>
    <p class="text-muted mb-4">
        Kelola proses penerimaan perangkat servis, meliputi pencatatan identitas, kelengkapan, dan status penerimaan perangkat.
    </p>

    {{-- 3 KARTU MENU --}}
    @php
        $idPertama = isset($daftarPengajuan) && $daftarPengajuan->isNotEmpty()
            ? $daftarPengajuan->first()->id
            : null;
    @endphp

    <div class="row g-3 mb-4">
        <div class="col-lg-4">
            @if($idPertama)
                <a href="{{ route('penerimaan-perangkat.identitas', $idPertama) }}" class="card-step step-a">
            @else
                <div class="card-step step-a">
            @endif
                <div class="step-icon"><i class="bi bi-laptop"></i></div>
                <div>
                    <div class="step-code">S2-2-a</div>
                    <div class="step-title">Mencatat Identitas dan Kondisi Awal Perangkat</div>
                    <div class="step-desc">Catat identitas dan kondisi fisik perangkat.</div>
                </div>
                <span class="btn-masuk {{ $idPertama ? '' : 'btn-masuk-disabled' }}">Masuk</span>
            @if($idPertama)
                </a>
            @else
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            @if($idPertama)
                <a href="{{ route('penerimaan-perangkat.kelengkapan', $idPertama) }}" class="card-step step-b">
            @else
                <div class="card-step step-b">
            @endif
                <div class="step-icon"><i class="bi bi-gear"></i></div>
                <div>
                    <div class="step-code">S2-2-b</div>
                    <div class="step-title">Mencatat Kelengkapan dan Aksesori Perangkat</div>
                    <div class="step-desc">Periksa aksesori yang dibawa pelanggan.</div>
                </div>
                <span class="btn-masuk {{ $idPertama ? '' : 'btn-masuk-disabled' }}">Masuk</span>
            @if($idPertama)
                </a>
            @else
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            @if($idPertama)
                <a href="{{ route('penerimaan-perangkat.status', $idPertama) }}" class="card-step step-c">
            @else
                <div class="card-step step-c">
            @endif
                <div class="step-icon"><i class="bi bi-layers"></i></div>
                <div>
                    <div class="step-code">S2-2-c</div>
                    <div class="step-title">Memperbarui Status Penerimaan Perangkat</div>
                    <div class="step-desc">Perbarui status penerimaan perangkat.</div>
                </div>
                <span class="btn-masuk {{ $idPertama ? '' : 'btn-masuk-disabled' }}">Masuk</span>
            @if($idPertama)
                </a>
            @else
                </div>
            @endif
        </div>
    </div>

    {{-- DAFTAR PERANGKAT MENUNGGU PENERIMAAN --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-bold text-success py-3">
            <i class="bi bi-list-task me-1"></i>
            Daftar Perangkat Menunggu Penerimaan
        </div>
        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if(empty($daftarPengajuan) || $daftarPengajuan->isEmpty())
                <div class="alert alert-info mb-0">
                    Tidak ada perangkat dengan status <strong>Menunggu Penerimaan</strong> saat ini.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-penerimaan align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="text-center" width="55">No</th>
                                <th>No. Pengajuan</th>
                                <th>Pelanggan</th>
                                <th>Perangkat</th>
                                <th class="text-center">Status</th>
                                <th class="text-center" width="130">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($daftarPengajuan as $i => $item)
                                <tr>
                                    <td class="text-center">{{ $i + 1 }}</td>
                                    <td class="fw-bold">{{ $item->request_code }}</td>
                                    <td>{{ $item->nama_pelanggan ?? '-' }}</td>
                                    <td>
                                        {{ ucfirst(str_replace('_', ' ', $item->device_category ?? '-')) }}
                                        <br>
                                        <small class="text-muted">
                                            {{ $item->device_brand ?? '-' }} {{ $item->device_model ?? '' }}
                                        </small>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge-status">
                                            {{ ucwords(str_replace('_', ' ', $item->request_status)) }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('penerimaan-perangkat.identitas', $item->id) }}"
                                           class="btn btn-sm btn-success">
                                            <i class="bi bi-pencil-square me-1"></i> Proses
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

        </div>
    </div>

</div>

@endsection