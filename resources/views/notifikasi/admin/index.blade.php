
@extends('layouts.app')

@section('content')
<style>
    .notif-page { color: #263238; }
    .notif-title { font-weight: 700; color: #14532d; }
    .notif-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0,0,0,.04);
    }
    .notif-table thead th {
        background: #e8f5e9;
        color: #14532d;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
    }
    .notif-table td { vertical-align: middle; font-size: 13px; }
    .status-badge {
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        display: inline-block;
    }
    .status-default { background: #e5e7eb; color: #374151; }
    .status-process { background: #dbeafe; color: #1d4ed8; }
    .status-warning { background: #fef3c7; color: #92400e; }
    .status-success { background: #dcfce7; color: #166534; }
    .status-danger { background: #fee2e2; color: #991b1b; }
    .btn-green {
        background: #087a2e;
        color: white;
        border-radius: 8px;
        font-size: 12px;
    }
    .btn-green:hover { background: #045522; color: white; }
</style>

<div class="container-fluid notif-page">
    <div class="mb-3">
        <small class="text-muted">
            <i class="fas fa-home"></i>
            Permintaan Servis &nbsp;›&nbsp; Perubahan Status Servis
        </small>
    </div>

    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h3 class="notif-title">
                <i class="fas fa-edit me-2"></i>Perubahan Status Servis
            </h3>
            <p class="text-muted mb-0">
                Kelola perubahan status servis pelanggan.
            </p>
        </div>
    </div>

    @if(session('berhasil'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('berhasil') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('gagal'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('gagal') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="notif-card p-3 p-md-4">
        <div class="row mb-3">
            <div class="col-md-5">
                <label class="form-label fw-semibold">Cari No. Servis / Pelanggan</label>
                <input type="text" id="cariServis"
                       class="form-control"
                       placeholder="Cari nomor servis atau nama pelanggan...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover notif-table" id="tabelServis">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>No. Servis</th>
                        <th>Pelanggan</th>
                        <th>Perangkat</th>
                        <th>Status Saat Ini</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($dataServis as $index => $servis)
                        @php
                            $status = strtolower($servis->request_status ?? '');

                            if (str_contains($status, 'selesai')) {
                                $badge = 'status-success';
                            } elseif (str_contains($status, 'tolak')) {
                                $badge = 'status-danger';
                            } elseif (str_contains($status, 'menunggu')) {
                                $badge = 'status-warning';
                            } elseif (
                                str_contains($status, 'proses') ||
                                str_contains($status, 'pemeriksaan')
                            ) {
                                $badge = 'status-process';
                            } else {
                                $badge = 'status-default';
                            }
                        @endphp

                        <tr>
                            <td>{{ $dataServis->firstItem() + $index }}</td>

                            <td class="fw-semibold">
                                {{ $servis->request_code }}
                            </td>

                            <td>
                                {{ $servis->nama_pelanggan ?? $servis->name ?? '-' }}
                            </td>

                            <td>
                                {{ $servis->device_category ?? '-' }}
                                {{ $servis->device_brand ?? '' }}
                            </td>

                            <td>
                                <span class="status-badge {{ $badge }}">
                                    {{ $servis->request_status }}
                                </span>
                            </td>

                            <td class="text-center">
                                <a href="{{ route('notifikasi.admin.edit', $servis->id) }}"
                                   class="btn btn-green btn-sm">
                                    <i class="fas fa-edit me-1"></i>
                                    Ubah Status
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2"></i>
                                <br>
                                Belum ada data permintaan servis.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">
            <small class="text-muted">
                Menampilkan data permintaan servis
            </small>

            {{ $dataServis->links() }}
        </div>
    </div>
</div>

<script>
    document.getElementById('cariServis').addEventListener('keyup', function () {
        let keyword = this.value.toLowerCase();

        document.querySelectorAll('#tabelServis tbody tr').forEach(function (row) {
            row.style.display = row.innerText.toLowerCase().includes(keyword)
                ? ''
                : 'none';
        });
    });
</script>
@endsection
