
@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <h3 class="fw-bold mb-1">Rincian Tagihan Servis</h3>
    <p class="text-muted mb-4">Informasi detail tagihan layanan servis.</p>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">

            <h5 class="fw-bold text-success mb-3">Informasi Servis</h5>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="text-muted">Nomor Tagihan</label>
                    <div class="fw-semibold">{{ $invoice->invoice_code }}</div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted">Nomor Servis</label>
                    <div class="fw-semibold">{{ $invoice->serviceRequest->request_code ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted">Pelanggan</label>
                    <div class="fw-semibold">{{ $invoice->serviceRequest->customer->name ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted">Perangkat</label>
                    <div class="fw-semibold">
                        {{ $invoice->serviceRequest->device_category ?? '-' }}
                        {{ $invoice->serviceRequest->device_brand ?? '' }}
                        {{ $invoice->serviceRequest->device_model ?? '' }}
                    </div>
                </div>

                <div class="col-12">
                    <label class="text-muted">Keluhan</label>
                    <div class="fw-semibold">{{ $invoice->serviceRequest->customer_complaint ?? '-' }}</div>
                </div>
            </div>

            <hr>

            <h5 class="fw-bold text-success mb-3">Rincian Biaya</h5>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <tr>
                        <th>Biaya Servis</th>
                        <td class="text-end">Rp{{ number_format($invoice->service_amount, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Biaya Kurir</th>
                        <td class="text-end">Rp{{ number_format($invoice->courier_amount, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Diskon</th>
                        <td class="text-end">Rp{{ number_format($invoice->discount_amount, 0, ',', '.') }}</td>
                    </tr>
                    <tr class="table-success">
                        <th>Total Tagihan</th>
                        <th class="text-end">Rp{{ number_format($invoice->total_amount, 0, ',', '.') }}</th>
                    </tr>
                </table>
            </div>

            <div class="mb-3">
                <strong>Status Tagihan:</strong>
                @if($invoice->invoice_status == 'lunas')
                    <span class="badge bg-success">Lunas</span>
                @elseif($invoice->invoice_status == 'sebagian')
                    <span class="badge bg-warning text-dark">Sebagian</span>
                @else
                    <span class="badge bg-danger">Belum Dibayar</span>
                @endif
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('pembayaran-servis.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>

                @if(!in_array($invoice->invoice_status, ['lunas', 'dibatalkan']))
                    <a href="{{ route('pembayaran-servis.create', $invoice->id) }}" class="btn btn-success">
                        <i class="fas fa-money-bill-wave me-1"></i> Catat Pembayaran
                    </a>
                @endif
            </div>

        </div>
    </div>
</div>
@endsection
