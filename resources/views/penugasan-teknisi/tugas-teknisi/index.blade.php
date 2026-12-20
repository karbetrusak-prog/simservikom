@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">

    <div class="mb-4">
        <h3 class="fw-bold text-success mb-1">
            <i class="bi bi-clipboard2-check me-2"></i>
            Daftar Tugas dan Jadwal Servis
        </h3>

        <p class="text-muted mb-0">
            Daftar permintaan servis yang ditugaskan kepada akun teknisi ini.
        </p>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <form method="GET" class="row g-2 mb-3">

                <div class="col-md-7">
                    <input name="cari"
                           value="{{ request('cari') }}"
                           class="form-control rounded-3"
                           placeholder="Cari nomor servis, pelanggan, atau perangkat...">
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select rounded-3">

                        <option value="">Semua Status</option>

                        @foreach(['ditugaskan','diterima','berjalan','selesai','dibatalkan'] as $status)
                            <option value="{{ $status }}"
                                @selected(request('status') == $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-md-2 d-grid">
                    <button class="btn btn-success rounded-3">
                        <i class="bi bi-filter me-1"></i>
                        Filter
                    </button>
                </div>

            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>No. Servis</th>
                            <th>Pelanggan</th>
                            <th>Perangkat</th>
                            <th>Jadwal Pemeriksaan</th>
                            <th>Jadwal Pengerjaan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse($tugas as $i => $item)
                        <tr>

                            <td>{{ $i + 1 }}</td>

                            <td class="fw-semibold">
                                {{ $item->request_code }}
                            </td>

                            <td>
                                {{ $item->nama_pelanggan }}
                            </td>

                            <td>
                                {{ ucfirst(str_replace('_',' ',$item->device_category)) }}
                                <br>
                                <small class="text-muted">
                                    {{ $item->device_brand }}
                                    {{ $item->device_model }}
                                </small>
                            </td>

                            <td>
                                {{ $item->scheduled_start
                                    ? \Carbon\Carbon::parse($item->scheduled_start)->format('d-m-Y H:i')
                                    : '-' }}
                            </td>

                            <td>
                                {{ $item->scheduled_end
                                    ? \Carbon\Carbon::parse($item->scheduled_end)->format('d-m-Y H:i')
                                    : '-' }}
                            </td>

                            <td>
                                <span class="badge rounded-pill text-bg-{{ $item->assignment_status == 'selesai' ? 'success' : ($item->assignment_status == 'berjalan' ? 'primary' : 'warning') }}">
                                    {{ ucfirst($item->assignment_status) }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('penugasan-teknisi.tugas.detail', $item->id) }}"
                                   class="btn btn-sm btn-outline-success rounded-3">

                                    <i class="bi bi-eye"></i>
                                    Detail

                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                Belum ada tugas servis yang ditetapkan kepada Anda.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>
</div>

@include('penugasan-teknisi.notifikasi')
@endsection

@push('styles')
<style>
.table-hover tbody tr {
    transition: .2s;
}

.table-hover tbody tr:hover {
    background: #effaf2;
}

.btn {
    transition: .2s;
}

.btn:hover {
    transform: translateY(-2px);
}
</style>
@endpush