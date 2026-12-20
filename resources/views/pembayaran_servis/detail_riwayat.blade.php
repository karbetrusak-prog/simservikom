
@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <h3 class="fw-bold mb-1">Detail Riwayat Pembayaran</h3>
    <p class="text-muted mb-4">Informasi lengkap transaksi pembayaran servis.</p>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">

            <div class="row g-3">
                <div class="col-md-6">
                    <strong>Kode Pembayaran:</strong>
                    <div>{{ $payment->payment_code }}</div>
                </div>

                <div class="col-md-6">
                    <strong>Nomor Tagihan:</strong>
                    <div>{{ $payment->invoice->invoice_code }}</div>
                </div>

                <div class="col-md-6">
                    <strong>Nomor Servis:</strong>
                    <div>{{ $payment->invoice->serviceRequest->request_code ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <strong>Nama Pelanggan:</strong>
                    <div>{{ $payment->invoice->serviceRequest->customer->name ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <strong>Metode Pembayaran:</strong>
                    <div>{{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}</div>
                </div>

                <div class="col-md-6">
                    <strong>Jumlah Pembayaran:</strong>
                    <div class="fw-bold text-success">
                        Rp{{ number_format($payment->amount, 0, ',', '.') }}
                    </div>
                </div>

                <div class="col-md-6">
                    <strong>Tanggal Pembayaran:</strong>
                    <div>{{ $payment->payment_date->format('d-m-Y H:i') }}</div>
                </div>

                <div class="col-md-6">
                    <strong>Status Verifikasi:</strong>
                    <div>
                        @if($payment->payment_status == 'terverifikasi')
                            <span class="badge bg-success">Terverifikasi</span>
                        @elseif($payment->payment_status == 'ditolak')
                            <span class="badge bg-danger">Ditolak</span>
                        @else
                            <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                        @endif
                    </div>
                </div>

                <div class="col-md-6">
                    <strong>Catatan Verifikasi:</strong>
                    <div>{{ $payment->notes ?? '-' }}</div>
                </div>
            </div>

            @if($payment->proof_path)
                <hr>
                <strong>Bukti Pembayaran:</strong>
                <div class="mt-2">
                    <a href="{{ asset('storage/' . $payment->proof_path) }}"
                        target="_blank" class="btn btn-outline-success">
                        <i class="fas fa-image me-1"></i> Lihat Bukti
                    </a>
                </div>
            @endif

            <hr>

            <a href="{{ route('pembayaran-servis.riwayat') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>

        </div>
    </div>
</div>
@endsection
