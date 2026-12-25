@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Tagihan Servis</h4>
            <small class="text-muted">Melihat rincian tagihan servis pelanggan.</small>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- FILTER --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('pembayaran-servis.index') }}">
                <div class="row g-3">
                    <div class="col-md-6">
                        <input type="text"
                               name="cari"
                               class="form-control"
                               value="{{ request('cari') }}"
                               placeholder="Cari nomor tagihan, servis, pelanggan...">
                    </div>
                    <div class="col-md-4">
                        <select name="status" class="form-select">
                            <option value="">Semua Status Tagihan</option>
                            <option value="belum_dibayar" {{ request('status')=='belum_dibayar' ? 'selected' : '' }}>Belum Dibayar</option>
                            <option value="sebagian" {{ request('status')=='sebagian' ? 'selected' : '' }}>Dibayar Sebagian</option>
                            <option value="lunas" {{ request('status')=='lunas' ? 'selected' : '' }}>Lunas</option>
                            <option value="dibatalkan" {{ request('status')=='dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-search me-1"></i> Cari
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ===================== BAGIAN 1: SERVIS SELESAI BELUM DITAGIH ===================== --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 fw-bold">
            <i class="bi bi-exclamation-circle text-warning me-1"></i>
            Servis Selesai — Belum Ditagihkan
            <span class="badge bg-warning text-dark ms-1">{{ $servisBelumDitagih->count() ?? 0 }}</span>
        </div>
        <div class="card-body">
            @if(empty($servisBelumDitagih) || $servisBelumDitagih->isEmpty())
                <div class="text-muted">Tidak ada servis selesai yang belum ditagihkan.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" width="55">No</th>
                                <th>No. Servis</th>
                                <th>Pelanggan</th>
                                <th>Perangkat</th>
                                <th class="text-center">Status Servis</th>
                                <th class="text-center" width="180">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($servisBelumDitagih as $i => $s)
                                <tr>
                                    <td class="text-center">{{ $i + 1 }}</td>
                                    <td class="fw-bold">{{ $s->request_code }}</td>
                                    <td>{{ $s->customer->name ?? '-' }}</td>
                                    <td>
                                        {{ ucfirst(str_replace('_', ' ', $s->device_category ?? '-')) }}
                                        {{ $s->device_brand ?? '' }} {{ $s->device_model ?? '' }}
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success">
                                            {{ ucwords(str_replace('_', ' ', $s->request_status)) }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('pembayaran-servis.buat-tagihan', $s->id) }}"
                                           class="btn btn-sm btn-success">
                                            <i class="bi bi-receipt me-1"></i> Buat Tagihan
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

    {{-- ===================== BAGIAN 2: DAFTAR TAGIHAN (INVOICE) ===================== --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 fw-bold">
            <i class="bi bi-receipt text-success me-1"></i>
            Daftar Tagihan
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" width="55">No.</th>
                            <th>No. Tagihan</th>
                            <th>No. Servis</th>
                            <th>Pelanggan</th>
                            <th class="text-end">Total Tagihan</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" width="260">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tagihan as $i => $inv)
                            @php
                                $warna = [
                                    'belum_dibayar' => 'danger',
                                    'sebagian'      => 'warning text-dark',
                                    'lunas'         => 'success',
                                    'dibatalkan'    => 'secondary',
                                    'draft'         => 'secondary',
                                ][$inv->invoice_status] ?? 'secondary';
                            @endphp
                            <tr>
                                <td class="text-center">{{ $tagihan->firstItem() + $i }}</td>
                                <td class="fw-bold">{{ $inv->invoice_code }}</td>
                                <td>{{ $inv->serviceRequest->request_code ?? '-' }}</td>
                                <td>{{ $inv->serviceRequest->customer->name ?? '-' }}</td>
                                <td class="text-end">
                                    Rp {{ number_format($inv->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-{{ $warna }}">
                                        {{ ucwords(str_replace('_', ' ', $inv->invoice_status)) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1 flex-wrap">
                                        <a href="{{ route('pembayaran-servis.show', $inv->id) }}"
                                           class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-eye me-1"></i> Detail
                                        </a>

                                        @if(!in_array($inv->invoice_status, ['lunas','dibatalkan']))
                                            <a href="{{ route('pembayaran-servis.create', $inv->id) }}"
                                               class="btn btn-sm btn-success">
                                                <i class="bi bi-cash-coin me-1"></i> Catat Pembayaran
                                            </a>
                                        @endif

                                        <a href="{{ route('pembayaran-servis.verifikasi') }}"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-shield-check me-1"></i> Verifikasi
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Data tagihan tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $tagihan->links() }}
            </div>
        </div>
    </div>

</div>

@endsection