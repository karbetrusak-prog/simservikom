
@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <h3 class="fw-bold mb-1">Riwayat Pembayaran Servis</h3>
    <p class="text-muted mb-4">Lihat dan kelola data transaksi pembayaran servis.</p>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form method="GET" class="row g-3 mb-4">
                <div class="col-md-3">
                    <input type="text" name="cari" class="form-control"
                        placeholder="Cari no. servis / pelanggan"
                        value="{{ request('cari') }}">
                </div>

                <div class="col-md-2">
                    <select name="metode" class="form-select">
                        <option value="">Semua Metode</option>
                        <option value="tunai" {{ request('metode') == 'tunai' ? 'selected' : '' }}>Tunai</option>
                        <option value="transfer_bank" {{ request('metode') == 'transfer_bank' ? 'selected' : '' }}>Transfer Bank</option>
                        <option value="qris_manual" {{ request('metode') == 'qris_manual' ? 'selected' : '' }}>QRIS Manual</option>
                        <option value="lainnya" {{ request('metode') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="menunggu_verifikasi" {{ request('status') == 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                        <option value="terverifikasi" {{ request('status') == 'terverifikasi' ? 'selected' : '' }}>Terverifikasi</option>
                        <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <input type="date" name="tanggal_mulai" class="form-control"
                        value="{{ request('tanggal_mulai') }}">
                </div>

                <div class="col-md-2">
                    <input type="date" name="tanggal_akhir" class="form-control"
                        value="{{ request('tanggal_akhir') }}">
                </div>

                <div class="col-md-1">
                    <button class="btn btn-success w-100">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-success">
                        <tr>
                            <th>No.</th>
                            <th>Kode Pembayaran</th>
                            <th>No. Servis</th>
                            <th>Pelanggan</th>
                            <th>Jumlah</th>
                            <th>Metode</th>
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
                            <td>Rp{{ number_format($payment->amount, 0, ',', '.') }}</td>
                            <td>{{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}</td>
                            <td>{{ $payment->payment_date->format('d-m-Y') }}</td>
                            <td>
                                @if($payment->payment_status == 'terverifikasi')
                                    <span class="badge bg-success">Terverifikasi</span>
                                @elseif($payment->payment_status == 'ditolak')
                                    <span class="badge bg-danger">Ditolak</span>
                                @else
                                    <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('pembayaran-servis.detail-riwayat', $payment->id) }}"
                                    class="btn btn-sm btn-outline-success">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                Riwayat pembayaran tidak ditemukan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $payments->links() }}

        </div>
    </div>
</div>
@endsection
