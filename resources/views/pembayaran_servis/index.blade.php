
@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h3 class="fw-bold mb-1">Tagihan Servis</h3>
            <p class="text-muted mb-0">Melihat rincian tagihan servis pelanggan.</p>
        </div>
    </div>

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
        <div class="card-body">

            <form method="GET" class="row g-3 mb-4">
                <div class="col-md-6">
                    <input type="text" name="cari" class="form-control"
                        placeholder="Cari nomor tagihan, servis, pelanggan..."
                        value="{{ request('cari') }}">
                </div>

                <div class="col-md-4">
                    <select name="status" class="form-select">
                        <option value="">Semua Status Tagihan</option>
                        <option value="belum_dibayar" {{ request('status') == 'belum_dibayar' ? 'selected' : '' }}>Belum Dibayar</option>
                        <option value="sebagian" {{ request('status') == 'sebagian' ? 'selected' : '' }}>Sebagian</option>
                        <option value="lunas" {{ request('status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <button class="btn btn-success w-100">
                        <i class="fas fa-search me-1"></i> Cari
                    </button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-success">
                        <tr>
                            <th>No.</th>
                            <th>No. Tagihan</th>
                            <th>No. Servis</th>
                            <th>Pelanggan</th>
                            <th>Total Tagihan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($tagihan as $invoice)
                        <tr>
                            <td>{{ $loop->iteration + ($tagihan->currentPage() - 1) * $tagihan->perPage() }}</td>
                            <td>{{ $invoice->invoice_code }}</td>
                            <td>{{ $invoice->serviceRequest->request_code ?? '-' }}</td>
                            <td>{{ $invoice->serviceRequest->customer->name ?? '-' }}</td>
                            <td>Rp{{ number_format($invoice->total_amount, 0, ',', '.') }}</td>
                            <td>
                                @if($invoice->invoice_status == 'lunas')
                                    <span class="badge bg-success">Lunas</span>
                                @elseif($invoice->invoice_status == 'sebagian')
                                    <span class="badge bg-warning text-dark">Sebagian</span>
                                @else
                                    <span class="badge bg-danger">Belum Dibayar</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('pembayaran-servis.show', $invoice->id) }}"
                                    class="btn btn-sm btn-outline-success">
                                    <i class="fas fa-eye"></i>
                                </a>

                                @if(!in_array($invoice->invoice_status, ['lunas', 'dibatalkan']))
                                    <a href="{{ route('pembayaran-servis.create', $invoice->id) }}"
                                        class="btn btn-sm btn-success">
                                        <i class="fas fa-money-bill-wave"></i> Bayar
                                    </a>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                Data tagihan tidak ditemukan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $tagihan->links() }}

        </div>
    </div>
</div>
@endsection
