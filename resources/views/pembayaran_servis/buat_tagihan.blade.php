@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <h4 class="fw-bold mb-3">Buat Tagihan Servis</h4>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <small class="text-muted">No. Servis</small>
                    <div class="fw-bold">{{ $servis->request_code }}</div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Pelanggan</small>
                    <div class="fw-bold">{{ $servis->customer->name ?? '-' }}</div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Perangkat</small>
                    <div class="fw-bold">
                        {{ ucfirst(str_replace('_', ' ', $servis->device_category)) }}
                        {{ $servis->device_brand }} {{ $servis->device_model }}
                    </div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Status Servis</small>
                    <div class="fw-bold">{{ ucwords(str_replace('_', ' ', $servis->request_status)) }}</div>
                </div>
            </div>
        </div>
    </div>

    @if($estimasi)
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">Rincian Estimasi Disetujui</div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Jenis</th>
                            <th class="text-end">Qty</th>
                            <th class="text-end">Harga</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($estimasi->items as $it)
                            <tr>
                                <td>{{ $it->item_name }}</td>
                                <td>{{ ucfirst($it->item_type) }}</td>
                                <td class="text-end">{{ $it->quantity }}</td>
                                <td class="text-end">Rp {{ number_format($it->unit_price, 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($it->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-end">Biaya Jasa</th>
                            <th class="text-end">Rp {{ number_format($estimasi->labor_cost, 0, ',', '.') }}</th>
                        </tr>
                        <tr>
                            <th colspan="4" class="text-end">Biaya Lain-lain</th>
                            <th class="text-end">Rp {{ number_format($estimasi->other_cost, 0, ',', '.') }}</th>
                        </tr>
                        <tr>
                            <th colspan="4" class="text-end">Total Estimasi</th>
                            <th class="text-end">Rp {{ number_format($estimasi->total_cost, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    @else
        <div class="alert alert-warning">
            Belum ada estimasi yang disetujui untuk servis ini. Anda tetap bisa membuat tagihan secara manual.
        </div>
    @endif

    <form action="{{ route('pembayaran-servis.simpan-tagihan', $servis->id) }}" method="POST">
        @csrf
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Penyesuaian Harga Tagihan</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Biaya Jasa / Service</label>
                        <input type="number" step="1" min="0" name="service_amount"
                               class="form-control" required
                               value="{{ old('service_amount', $invoice->service_amount ?? $estimasi->total_cost ?? 0) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Biaya Kurir (Opsional)</label>
                        <input type="number" step="1" min="0" name="courier_amount"
                               class="form-control"
                               value="{{ old('courier_amount', $invoice->courier_amount ?? 0) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Diskon (Opsional)</label>
                        <input type="number" step="1" min="0" name="discount_amount"
                               class="form-control"
                               value="{{ old('discount_amount', $invoice->discount_amount ?? 0) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Catatan</label>
                        <textarea name="notes" class="form-control" rows="2">{{ old('notes', $invoice->notes ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between mt-3">
            <a href="{{ route('pembayaran-servis.index') }}" class="btn btn-outline-secondary">
                Kembali
            </a>
            <button type="submit" class="btn btn-success">
                <i class="bi bi-save me-1"></i> Simpan Tagihan
            </button>
        </div>
    </form>

</div>
@endsection