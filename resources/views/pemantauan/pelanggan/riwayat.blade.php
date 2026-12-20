
@extends('layouts.app')

@section('content')

<div class="container py-4">

    <div class="card shadow-sm border-0">

        <div class="card-header bg-success text-white">
            <h4 class="mb-0">
                @if($servis instanceof \Illuminate\Contracts\Pagination\Paginator)
                    Riwayat Servis
                @else
                    Detail Riwayat Servis
                @endif
            </h4>
        </div>

        <div class="card-body">

            {{-- ===================================================== --}}
            {{-- TAMPILAN DAFTAR RIWAYAT --}}
            {{-- ===================================================== --}}

            @if($servis instanceof \Illuminate\Contracts\Pagination\Paginator)

                {{-- FILTER --}}
                <form method="GET"
                      action="{{ route('pemantauan.riwayat') }}"
                      class="row g-2 mb-4">

                    <div class="col-md-4">
                        <input
                            type="text"
                            name="keyword"
                            class="form-control"
                            placeholder="Cari nomor servis/perangkat"
                            value="{{ request('keyword') }}">
                    </div>

                    <div class="col-md-2">
                        <select name="status" class="form-select">

                            <option value="">Semua Status</option>

                            <option value="selesai"
                                @selected(request('status') == 'selesai')>
                                Selesai
                            </option>

                            <option value="ditolak"
                                @selected(request('status') == 'ditolak')>
                                Ditolak
                            </option>

                            <option value="diterima"
                                @selected(request('status') == 'diterima')>
                                Diterima
                            </option>

                        </select>
                    </div>

                    <div class="col-md-2">
                        <input
                            type="date"
                            name="tanggal_awal"
                            class="form-control"
                            value="{{ request('tanggal_awal') }}">
                    </div>

                    <div class="col-md-2">
                        <input
                            type="date"
                            name="tanggal_akhir"
                            class="form-control"
                            value="{{ request('tanggal_akhir') }}">
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-success w-100">
                            Filter
                        </button>
                    </div>

                </form>

                {{-- TABEL RIWAYAT --}}
                <div class="table-responsive">

                    <table class="table table-hover table-bordered align-middle">

                        <thead class="table-success">
                            <tr>
                                <th width="50">No</th>
                                <th>No. Servis</th>
                                <th>Perangkat</th>
                                <th>Keluhan</th>
                                <th>Tanggal Pengajuan</th>
                                <th>Status</th>
                                <th width="100">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($servis as $item)

                                <tr>

                                    <td class="text-center">
                                        {{ $servis->firstItem() + $loop->index }}
                                    </td>

                                    <td>
                                        <strong class="text-success">
                                            {{ $item->request_code ?? '-' }}
                                        </strong>
                                    </td>

                                    <td>
                                        {{ ucfirst(str_replace('_', ' ', $item->device_category ?? '-')) }}

                                        <small class="d-block text-muted">
                                            {{ $item->device_brand ?? '-' }}
                                            {{ $item->device_model ?? '' }}
                                        </small>
                                    </td>

                                    <td>
                                        {{ $item->customer_complaint ?? '-' }}
                                    </td>

                                    <td class="text-center">
                                        @if(!empty($item->submitted_at))
                                            {{ \Carbon\Carbon::parse($item->submitted_at)->format('d-m-Y') }}
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td class="text-center">

                                        @php
                                            $status = $item->request_status ?? '-';

                                            $badgeClass = match($status) {
                                                'selesai' => 'bg-success',
                                                'ditolak' => 'bg-danger',
                                                'diterima' => 'bg-primary',
                                                'diagnosis' => 'bg-info text-dark',
                                                'dalam_pengerjaan' => 'bg-warning text-dark',
                                                'menunggu_pemeriksaan' => 'bg-secondary',
                                                default => 'bg-secondary',
                                            };
                                        @endphp

                                        <span class="badge {{ $badgeClass }}">
                                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                                        </span>

                                    </td>

                                    <td class="text-center">

                                        <a
                                            href="{{ route('pemantauan.riwayat.detail', ['id' => $item->id]) }}"
                                            class="btn btn-sm btn-success">

                                            <i class="bi bi-eye me-1"></i>
                                            Detail

                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="text-center py-4">

                                        <i class="bi bi-clipboard-x fs-2 text-muted"></i>

                                        <p class="mb-0 mt-2">
                                            Riwayat servis belum tersedia.
                                        </p>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                {{-- PAGINATION --}}
                <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">

                    <small class="text-muted">

                        @if($servis->total() > 0)

                            Menampilkan {{ $servis->firstItem() }}
                            sampai {{ $servis->lastItem() }}
                            dari {{ $servis->total() }} data

                        @else

                            Tidak ada data

                        @endif

                    </small>

                    {{ $servis->links() }}

                </div>

            {{-- ===================================================== --}}
            {{-- TAMPILAN DETAIL RIWAYAT --}}
            {{-- ===================================================== --}}

            @else

                {{-- INFORMASI SERVIS --}}
                <div class="card border-success mb-4">

                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Informasi Servis</h5>
                    </div>

                    <div class="card-body">

                        <div class="row mb-3">

                            <div class="col-md-6">
                                <strong>Nomor Servis</strong>
                                <p class="text-success fw-bold">
                                    {{ $servis->request_code ?? '-' }}
                                </p>
                            </div>

                            <div class="col-md-6">
                                <strong>Status Servis</strong>
                                <p>
                                    <span class="badge bg-success">
                                        {{ ucfirst(str_replace('_', ' ', $servis->request_status ?? '-')) }}
                                    </span>
                                </p>
                            </div>

                        </div>

                        <div class="row mb-3">

                            <div class="col-md-6">
                                <strong>Kategori Perangkat</strong>
                                <p>
                                    {{ ucfirst(str_replace('_', ' ', $servis->device_category ?? '-')) }}
                                </p>
                            </div>

                            <div class="col-md-6">
                                <strong>Merek Perangkat</strong>
                                <p>{{ $servis->device_brand ?? '-' }}</p>
                            </div>

                        </div>

                        <div class="row mb-3">

                            <div class="col-md-6">
                                <strong>Model Perangkat</strong>
                                <p>{{ $servis->device_model ?? '-' }}</p>
                            </div>

                            <div class="col-md-6">
                                <strong>Tanggal Pengajuan</strong>
                                <p>
                                    @if(!empty($servis->submitted_at))
                                        {{ \Carbon\Carbon::parse($servis->submitted_at)->format('d-m-Y H:i') }}
                                    @else
                                        -
                                    @endif
                                </p>
                            </div>

                        </div>

                        <div class="mb-3">
                            <strong>Keluhan Pelanggan</strong>
                            <p>{{ $servis->customer_complaint ?? '-' }}</p>
                        </div>

                    </div>

                </div>

                {{-- DIAGNOSIS --}}
                <div class="card mb-4">

                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Diagnosis Servis</h5>
                    </div>

                    <div class="card-body">

                        @forelse($diagnosis ?? [] as $item)

                            <div class="border rounded p-3 mb-3">

                                <p>
                                    <strong>Tanggal Diagnosis:</strong>

                                    @if(!empty($item->diagnostic_date))
                                        {{ \Carbon\Carbon::parse($item->diagnostic_date)->format('d-m-Y H:i') }}
                                    @else
                                        -
                                    @endif
                                </p>

                                <p>
                                    <strong>Hasil Diagnosis:</strong>
                                    {{ $item->diagnosis_result ?? $item->description ?? '-' }}
                                </p>

                                <p class="mb-0">
                                    <strong>Tindakan:</strong>
                                    {{ $item->recommended_action ?? $item->action_taken ?? '-' }}
                                </p>

                            </div>

                        @empty

                            <p class="text-muted mb-0">
                                Belum ada data diagnosis.
                            </p>

                        @endforelse

                    </div>

                </div>

                {{-- PENUGASAN TEKNISI --}}
                <div class="card mb-4">

                    <div class="card-header bg-info text-dark">
                        <h5 class="mb-0">Penugasan Teknisi</h5>
                    </div>

                    <div class="card-body">

                        @if($assignment)

                            <p>
                                <strong>Status Penugasan:</strong>
                                {{ ucfirst(str_replace('_', ' ', $assignment->assignment_status ?? '-')) }}
                            </p>

                            <p class="mb-0">
                                <strong>Tanggal Penugasan:</strong>

                                @if(!empty($assignment->assigned_at))
                                    {{ \Carbon\Carbon::parse($assignment->assigned_at)->format('d-m-Y H:i') }}
                                @else
                                    -
                                @endif
                            </p>

                        @else

                            <p class="text-muted mb-0">
                                Belum ada penugasan teknisi.
                            </p>

                        @endif

                    </div>

                </div>

                {{-- CATATAN PEKERJAAN --}}
                <div class="card mb-4">

                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">Catatan Pekerjaan</h5>
                    </div>

                    <div class="card-body">

                        @forelse($workLogs ?? [] as $item)

                            <div class="border rounded p-3 mb-3">

                                <p>
                                    <strong>Tanggal Pekerjaan:</strong>

                                    @if(!empty($item->work_date))
                                        {{ \Carbon\Carbon::parse($item->work_date)->format('d-m-Y') }}
                                    @else
                                        -
                                    @endif
                                </p>

                                <p class="mb-0">
                                    <strong>Catatan:</strong>
                                    {{ $item->work_description ?? $item->description ?? '-' }}
                                </p>

                            </div>

                        @empty

                            <p class="text-muted mb-0">
                                Belum ada catatan pekerjaan.
                            </p>

                        @endforelse

                    </div>

                </div>

                {{-- RIWAYAT PERUBAHAN STATUS --}}
                <div class="card mb-4">

                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0">Riwayat Perubahan Status</h5>
                    </div>

                    <div class="card-body">

                        @forelse($riwayatStatus ?? [] as $item)

                            <div class="border-start border-3 border-success ps-3 mb-3">

                                <p>
                                    <strong>Status:</strong>

                                    {{ ucfirst(str_replace('_', ' ', $item->new_status ?? $item->status ?? '-')) }}
                                </p>

                                <p>
                                    <strong>Keterangan:</strong>
                                    {{ $item->notes ?? $item->description ?? '-' }}
                                </p>

                                <small class="text-muted">

                                    @if(!empty($item->changed_at))
                                        {{ \Carbon\Carbon::parse($item->changed_at)->format('d-m-Y H:i') }}
                                    @else
                                        -
                                    @endif

                                </small>

                            </div>

                        @empty

                            <p class="text-muted mb-0">
                                Belum ada riwayat perubahan status.
                            </p>

                        @endforelse

                    </div>

                </div>

                {{-- ESTIMASI BIAYA --}}
                <div class="card mb-4">

                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">Estimasi Biaya Servis</h5>
                    </div>

                    <div class="card-body">

                        @if($estimasi)

                            <p>
                                <strong>Biaya Jasa:</strong>

                                Rp{{ number_format($estimasi->service_cost ?? 0, 0, ',', '.') }}
                            </p>

                            <p>
                                <strong>Biaya Sparepart:</strong>

                                Rp{{ number_format($estimasi->sparepart_cost ?? 0, 0, ',', '.') }}
                            </p>

                            <p class="mb-0">
                                <strong>Total Estimasi:</strong>

                                <span class="text-success fw-bold">

                                    Rp{{ number_format($estimasi->total_cost ?? 0, 0, ',', '.') }}

                                </span>
                            </p>

                        @else

                            <p class="text-muted mb-0">
                                Belum ada estimasi biaya.
                            </p>

                        @endif

                    </div>

                </div>

                {{-- TOMBOL KEMBALI --}}
                <div class="mt-4">

                    <a
                        href="{{ route('pemantauan.riwayat') }}"
                        class="btn btn-secondary">

                        <i class="bi bi-arrow-left me-1"></i>
                        Kembali ke Riwayat

                    </a>

                </div>

            @endif

        </div>

    </div>

</div>

@endsection
