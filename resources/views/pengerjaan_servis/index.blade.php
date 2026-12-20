
@extends('layouts.app')

@section('content')

<style>
    .work-wrapper {
        max-width: 1200px;
        margin: auto;
        padding: 20px;
    }

    .work-header {
        padding: 28px;
        border-radius: 16px;
        background: linear-gradient(110deg, #064e3b, #198754);
        color: white;
        margin-bottom: 25px;
        box-shadow: 0 8px 25px rgba(0,0,0,.08);
    }

    .work-header h3 {
        font-weight: 800;
        margin-bottom: 8px;
    }

    .work-card {
        background: white;
        border: 1px solid #e5eee8;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,.05);
        transition: .25s;
    }

    .work-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 28px rgba(25,135,84,.10);
    }

    .work-card-header {
        background: #198754;
        color: white;
        padding: 18px 22px;
        font-weight: 700;
    }

    .work-card-body {
        padding: 22px;
    }

    .service-table th {
        background: #f0f8f3;
        color: #166534;
        font-size: 13px;
        white-space: nowrap;
    }

    .service-table td {
        vertical-align: middle;
        font-size: 13px;
    }

    .service-table tbody tr {
        transition: .2s;
    }

    .service-table tbody tr:hover {
        background: #f6fcf8;
        transform: scale(1.002);
    }

    .btn-success {
        background: #198754;
        border-color: #198754;
    }

    .btn-success:hover {
        background: #146c43;
        transform: translateY(-2px);
    }

    .empty-state {
        text-align: center;
        padding: 45px 20px;
        color: #718078;
    }

    .empty-state i {
        font-size: 45px;
        color: #198754;
        margin-bottom: 12px;
    }

    @media(max-width:768px) {
        .work-wrapper {
            padding: 10px;
        }

        .work-header {
            padding: 20px;
        }

        .work-card-body {
            padding: 15px;
        }
    }
</style>

<div class="work-wrapper">

    <div class="work-header">
        <h3>
            <i class="fas fa-tools me-2"></i>
            Pengerjaan Servis Perangkat
        </h3>

        <p class="mb-0">
            Kelola tindakan perbaikan, komponen pengganti,
            kendala, hasil akhir, dan status pengerjaan servis.
        </p>
    </div>

    <div class="work-card">

        <div class="work-card-header">
            <i class="fas fa-clipboard-list me-2"></i>
            Daftar Servis yang Ditugaskan
        </div>

        <div class="work-card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover service-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nomor Servis</th>
                            <th>Perangkat</th>
                            <th>Merek / Model</th>
                            <th>Keluhan</th>
                            <th>Status Penugasan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($data as $item)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <strong class="text-success">
                                        {{ $item->request_code }}
                                    </strong>
                                </td>

                                <td>
                                    {{ ucfirst(str_replace('_', ' ', $item->device_category)) }}
                                </td>

                                <td>
                                    {{ $item->device_brand ?: '-' }}
                                    {{ $item->device_model ?: '' }}
                                </td>

                                <td>
                                    {{ $item->customer_complaint }}
                                </td>

                                <td>
                                    <span class="badge bg-success">
                                        {{ ucfirst(str_replace('_', ' ', $item->assignment_status)) }}
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ route('pengerjaan-servis.show', $item->assignment_id) }}"
                                       class="btn btn-success btn-sm">
                                        <i class="fas fa-edit me-1"></i>
                                        Kerjakan
                                    </a>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <i class="fas fa-inbox d-block"></i>

                                        <h5>Belum Ada Penugasan Servis</h5>

                                        <p class="mb-0">
                                            Permintaan servis yang ditugaskan kepada Anda
                                            akan ditampilkan di halaman ini.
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

</div>

@endsection
