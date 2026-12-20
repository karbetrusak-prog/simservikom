
@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <h3 class="fw-bold mb-1">Verifikasi Pembayaran</h3>
    <p class="text-muted mb-4">Periksa penerimaan dana sebelum menetapkan status pembayaran.</p>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-times-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body table-responsive">

            <table class="table table-hover align-middle">
                <thead class="table-success">
                    <tr>
                        <th>No.</th>
                        <th>Kode Pembayaran</th>
                        <th>No. Servis</th>
                        <th>Pelanggan</th>
                        <th>Metode</th>
                        <th>Jumlah</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($payments as $payment)
                    <tr>
                        <td>{{ $loop->iteration + ($payments->currentPage() - 1) * $payments->perPage() }}</td>
                        <td>{{ $payment->payment_code }}</td>
                        <td>{{ $payment->invoice->serviceRequest->request_code ?? '-' }}</td>
                        <td>{{ $payment->invoice->serviceRequest->customer->name ?? '-' }}</td>
                        <td>{{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}</td>
                        <td>Rp{{ number_format($payment->amount, 0, ',', '.') }}</td>
                        <td>{{ $payment->payment_date->format('d-m-Y H:i') }}</td>
                        <td><span class="badge bg-warning text-dark">Menunggu Verifikasi</span></td>
                        <td>
                            <a href="{{ route('pembayaran-servis.show-verifikasi', $payment->id) }}"
                                class="btn btn-sm btn-success">
                                <i class="fas fa-eye"></i> Periksa
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4">
                            Tidak ada pembayaran yang menunggu verifikasi.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $payments->links() }}

        </div>
    </div>
</div>
@endsection
