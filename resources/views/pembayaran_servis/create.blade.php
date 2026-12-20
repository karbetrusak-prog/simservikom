
@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <h3 class="fw-bold mb-1">Pencatatan Pembayaran Servis</h3>
    <p class="text-muted mb-4">Masukkan data pembayaran untuk tagihan servis.</p>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Data belum lengkap:</strong>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">

            <div class="row g-4">

                <div class="col-lg-5">
                    <h5 class="fw-bold text-success mb-3">Informasi Tagihan</h5>

                    <p><strong>No. Tagihan:</strong> {{ $invoice->invoice_code }}</p>
                    <p><strong>No. Servis:</strong> {{ $invoice->serviceRequest->request_code ?? '-' }}</p>
                    <p><strong>Pelanggan:</strong> {{ $invoice->serviceRequest->customer->name ?? '-' }}</p>
                    <p><strong>Perangkat:</strong>
                        {{ $invoice->serviceRequest->device_category ?? '-' }}
                        {{ $invoice->serviceRequest->device_brand ?? '' }}
                        {{ $invoice->serviceRequest->device_model ?? '' }}
                    </p>

                    <hr>

                    <p><strong>Total Tagihan:</strong>
                        Rp{{ number_format($invoice->total_amount, 0, ',', '.') }}
                    </p>

                    <p><strong>Total Terverifikasi:</strong>
                        Rp{{ number_format($totalDibayar, 0, ',', '.') }}
                    </p>

                    <p class="text-danger fw-bold">
                        Sisa Tagihan: Rp{{ number_format($sisaTagihan, 0, ',', '.') }}
                    </p>
                </div>

                <div class="col-lg-7">
                    <h5 class="fw-bold text-success mb-3">Data Pembayaran</h5>

                    <form action="{{ route('pembayaran-servis.store', $invoice->id) }}"
                        method="POST" enctype="multipart/form-data" id="formPembayaran">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                            <select name="payment_method" class="form-select" required>
                                <option value="">Pilih Metode</option>
                                <option value="tunai" {{ old('payment_method') == 'tunai' ? 'selected' : '' }}>Tunai</option>
                                <option value="transfer_bank" {{ old('payment_method') == 'transfer_bank' ? 'selected' : '' }}>Transfer Bank</option>
                                <option value="qris_manual" {{ old('payment_method') == 'qris_manual' ? 'selected' : '' }}>QRIS Manual</option>
                                <option value="lainnya" {{ old('payment_method') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jumlah Pembayaran <span class="text-danger">*</span></label>
                            <input type="number" name="amount" class="form-control"
                                min="1" max="{{ $sisaTagihan }}" step="0.01"
                                value="{{ old('amount', $sisaTagihan) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal Pembayaran <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="payment_date" class="form-control"
                                value="{{ old('payment_date', now()->format('Y-m-d\TH:i')) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Bukti Pembayaran (Opsional)</label>
                            <input type="file" name="proof" class="form-control"
                                accept=".jpg,.jpeg,.png">
                            <small class="text-muted">Format JPG, JPEG, PNG. Maksimal 2 MB.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Catatan (Opsional)</label>
                            <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                        </div>

                        <div class="d-flex gap-2 flex-wrap">
                            <a href="{{ route('pembayaran-servis.index') }}" class="btn btn-secondary">
                                Batal
                            </a>

                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save me-1"></i> Simpan Pembayaran
                            </button>
                        </div>

                    </form>
                </div>

            </div>

        </div>
    </div>
</div>

<script>
document.getElementById('formPembayaran').addEventListener('submit', function(e) {
    if (!confirm('Pembayaran akan dicatat dengan status Menunggu Verifikasi. Lanjutkan?')) {
        e.preventDefault();
    }
});
</script>
@endsection
