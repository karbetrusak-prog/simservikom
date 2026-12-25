@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <h4 class="fw-bold mb-1">Tagihan Saya</h4>
    <small class="text-muted d-block mb-4">Lihat tagihan servis dan pilih metode pembayaran.</small>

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

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" width="55">No</th>
                            <th>No. Tagihan</th>
                            <th>No. Servis</th>
                            <th>Perangkat</th>
                            <th class="text-end">Total</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" width="140">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tagihan as $i => $inv)
                            @php
                                $statusClass = match($inv->invoice_status) {
                                    'lunas' => 'success',
                                    'sebagian' => 'warning text-dark',
                                    'dibatalkan' => 'secondary',
                                    default => 'danger',
                                };
                            @endphp
                            <tr>
                                <td class="text-center">{{ $tagihan->firstItem() + $i }}</td>
                                <td class="fw-bold">{{ $inv->invoice_code }}</td>
                                <td>{{ $inv->serviceRequest->request_code ?? '-' }}</td>
                                <td>
                                    {{ ucfirst(str_replace('_', ' ', $inv->serviceRequest->device_category ?? '-')) }}
                                    {{ $inv->serviceRequest->device_brand ?? '' }}
                                    {{ $inv->serviceRequest->device_model ?? '' }}
                                </td>
                                <td class="text-end">
                                    Rp {{ number_format($inv->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-{{ $statusClass }}">
                                        {{ ucwords(str_replace('_', ' ', $inv->invoice_status)) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('pembayaran-servis.pelanggan.show', $inv->id) }}"
                                       class="btn btn-sm btn-success">
                                        Lihat
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Belum ada tagihan.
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