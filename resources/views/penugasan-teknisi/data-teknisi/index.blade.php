@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold text-success mb-1">
                <i class="bi bi-person-gear me-2"></i>
                Keahlian dan Ketersediaan Teknisi
            </h3>
            <div class="text-muted">
                Periksa kompetensi dan beban penugasan teknisi sebelum menetapkan servis.
            </div>
        </div>

        <a href="{{ route('penugasan-teknisi.penetapan') }}"
           class="btn btn-success rounded-3">
            <i class="bi bi-person-check me-1"></i>
            Tetapkan Teknisi
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-6">
                    <input type="text"
                           name="cari"
                           value="{{ request('cari') }}"
                           class="form-control rounded-3"
                           placeholder="Cari nama atau keahlian teknisi...">
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select rounded-3">
                        <option value="">Semua Ketersediaan</option>
                        <option value="tersedia" @selected(request('status') == 'tersedia')>
                            Tersedia
                        </option>
                        <option value="sedang_bekerja" @selected(request('status') == 'sedang_bekerja')>
                            Sedang Bekerja
                        </option>
                        <option value="tidak_tersedia" @selected(request('status') == 'tidak_tersedia')>
                            Tidak Tersedia
                        </option>
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-success rounded-3 flex-fill">
                        <i class="bi bi-search me-1"></i>Cari
                    </button>

                    <a href="{{ route('penugasan-teknisi.data.index') }}"
                       class="btn btn-light border rounded-3">
                        Reset
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Nama Teknisi</th>
                            <th>Keahlian</th>
                            <th>Ketersediaan</th>
                            <th>Penugasan Aktif</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse($teknisi as $i => $item)
                        <tr>
                            <td>{{ $i + 1 }}</td>

                            <td class="fw-semibold">
                                {{ $item->name }}
                            </td>

                            <td>
                                {{ $item->keahlian ?: 'Belum ada data keahlian' }}
                            </td>

                            <td>
                                @php
                                    $status = $item->availability_status ?? 'tidak_tersedia';
                                @endphp

                                <span class="badge rounded-pill
                                    {{ $status == 'tersedia' ? 'text-bg-success' :
                                    ($status == 'sedang_bekerja' ? 'text-bg-warning' : 'text-bg-secondary') }}">
                                    {{ ucwords(str_replace('_', ' ', $status)) }}
                                </span>
                            </td>

                            <td>
                                <span class="badge text-bg-light border text-dark">
                                    {{ $item->jumlah_penugasan }} Servis
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('penugasan-teknisi.data.detail', $item->id) }}"
                                   class="btn btn-sm btn-outline-success rounded-3">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                Belum ada data teknisi yang sesuai.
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
    transition: .2s ease;
}

.table-hover tbody tr:hover {
    background: #effaf2;
    transform: translateY(-1px);
}

.btn, .card {
    transition: all .2s ease;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 14px #08783e20;
}
</style>
@endpush