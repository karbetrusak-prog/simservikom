
@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Pemantauan Pengerjaan Servis</h4>
        </div>

        <div class="card-body">
            <form method="GET" class="row g-2 mb-4">
                <div class="col-md-8">
                    <input name="keyword" class="form-control"
                        placeholder="Cari nomor servis, pelanggan, perangkat..."
                        value="{{ request('keyword') }}">
                </div>

                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="menunggu_pemeriksaan">Menunggu Pemeriksaan</option>
                        <option value="diterima">Diterima</option>
                        <option value="ditolak">Ditolak</option>
                        <option value="selesai">Selesai</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <button class="btn btn-success w-100">Cari</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-success">
                        <tr>
                            <th>No</th>
                            <th>No. Servis</th>
                            <th>Pelanggan</th>
                            <th>Perangkat</th>
                            <th>Keluhan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($servis as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->request_code }}</td>
                            <td>{{ $item->nama_pelanggan ?? '-' }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $item->device_category)) }}</td>
                            <td>{{ $item->customer_complaint }}</td>
                            <td>
                                <span class="badge bg-info text-dark">
                                    {{ ucfirst(str_replace('_', ' ', $item->request_status)) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('pemantauan.admin.detail', $item->id) }}"
                                   class="btn btn-sm btn-success">
                                    Pantau
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Tidak ada data servis.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $servis->links() }}
        </div>
    </div>
</div>
@endsection
