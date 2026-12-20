
@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Detail Servis</h4>
        </div>

        <div class="card-body">
            <h5>Informasi Perangkat</h5>

            <table class="table table-bordered">
                <tr>
                    <th width="30%">Nomor Servis</th>
                    <td>{{ $servis->request_code ?? $pekerjaan->request_code }}</td>
                </tr>
                <tr>
                    <th>Pelanggan</th>
                    <td>{{ $servis->nama_pelanggan ?? $pekerjaan->nama_pelanggan ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Jenis Perangkat</th>
                    <td>{{ $servis->device_category ?? $pekerjaan->device_category }}</td>
                </tr>
                <tr>
                    <th>Merek</th>
                    <td>{{ $servis->device_brand ?? $pekerjaan->device_brand ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Model</th>
                    <td>{{ $servis->device_model ?? $pekerjaan->device_model ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Keluhan</th>
                    <td>{{ $servis->customer_complaint ?? $pekerjaan->customer_complaint }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>{{ $servis->request_status ?? $pekerjaan->request_status }}</td>
                </tr>
            </table>

            <h5 class="mt-4">Hasil Diagnosis</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-success">
                        <tr>
                            <th>Hasil Diagnosis</th>
                            <th>Kategori Kerusakan</th>
                            <th>Tindakan Rekomendasi</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($diagnosis as $item)
                        <tr>
                            <td>{{ $item->diagnosis_result }}</td>
                            <td>{{ $item->damage_category ?? '-' }}</td>
                            <td>{{ $item->recommended_action ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->diagnostic_date)->format('d-m-Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center">
                                Belum ada diagnosis.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <h5 class="mt-4">Catatan Pengerjaan</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-success">
                        <tr>
                            <th>Tanggal</th>
                            <th>Deskripsi Pengerjaan</th>
                            <th>Komponen</th>
                            <th>Hasil</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($workLogs as $item)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($item->work_date)->format('d-m-Y H:i') }}</td>
                            <td>{{ $item->work_description }}</td>
                            <td>{{ $item->component_used ?? '-' }}</td>
                            <td>{{ $item->work_result ?? '-' }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $item->work_status)) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada catatan pengerjaan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <a href="javascript:history.back()" class="btn btn-secondary mt-3">
                Kembali
            </a>
        </div>
    </div>
</div>
@endsection
