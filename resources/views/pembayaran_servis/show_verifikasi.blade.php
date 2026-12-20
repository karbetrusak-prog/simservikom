
@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <h3 class="fw-bold mb-1">Verifikasi Penerimaan Dana</h3>
    <p class="text-muted mb-4">Periksa data pembayaran dan konfirmasi penerimaan dana.</p>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">

            <h5 class="fw-bold text-success mb-3">Detail Pembayaran</h5>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <strong>Kode Pembayaran:</strong>
                    <div>{{ $payment->payment_code }}</div>
                </div>

                <div class="col-md-6">
                    <strong>No. Tagihan:</strong>
                    <div>{{ $payment->invoice->invoice_code }}</div>
                </div>

                <div class="col-md-6">
                    <strong>No. Servis:</strong>
                    <div>{{ $payment->invoice->serviceRequest->request_code ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <strong>Pelanggan:</strong>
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
                    <strong>Total Tagihan:</strong>
                    <div>Rp{{ number_format($payment->invoice->total_amount, 0, ',', '.') }}</div>
                </div>
            </div>

            @if($payment->proof_path)
                <div class="mb-4">
                    <strong>Bukti Pembayaran:</strong><br>
                    <a href="{{ asset('storage/' . $payment->proof_path) }}"
                        target="_blank" class="btn btn-outline-success btn-sm mt-2">
                        <i class="fas fa-image me-1"></i> Lihat Bukti Pembayaran
                    </a>
                </div>
            @else
                <div class="alert alert-warning">
                    Bukti pembayaran tidak tersedia. Pastikan dana telah diterima sebelum memverifikasi.
                </div>
            @endif

            <hr>

            <form action="{{ route('pembayaran-servis.simpan-verifikasi', $payment->id) }}"
                method="POST" id="formVerifikasi">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Hasil Verifikasi <span class="text-danger">*</span></label>

                    <div class="form-check">
                        <input class="form-check-input" type="radio"
                            name="hasil_verifikasi" value="terverifikasi"
                            id="diterima" required>
                        <label class="form-check-label text-success" for="diterima">
                            Dana Diterima (Lunas / Sebagian)
                        </label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="radio"
                            name="hasil_verifikasi" value="ditolak"
                            id="ditolak" required>
                        <label class="form-check-label text-danger" for="ditolak">
                            Dana Tidak Diterima (Menunggu / Ditolak)
                        </label>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Catatan Verifikasi (Opsional)</label>
                    <textarea name="notes" class="form-control" rows="3"
                        placeholder="Contoh: Dana telah masuk ke rekening tujuan."></textarea>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('pembayaran-servis.verifikasi') }}"
                        class="btn btn-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check-circle me-1"></i> Simpan Verifikasi
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
document.getElementById('formVerifikasi').addEventListener('submit', function(e) {
    const hasil = document.querySelector('input[name="hasil_verifikasi"]:checked');

    if (!hasil) {
        e.preventDefault();
        alert('Silakan pilih hasil verifikasi terlebih dahulu.');
        return;
    }

    let pesan = hasil.value === 'terverifikasi'
        ? 'Konfirmasi bahwa dana benar-benar telah diterima?'
        : 'Konfirmasi bahwa dana tidak diterima dan pembayaran akan ditolak?';

    if (!confirm(pesan)) {
        e.preventDefault();
    }
});
</script>
@endsection
