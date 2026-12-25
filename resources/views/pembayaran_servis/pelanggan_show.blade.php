@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <a href="{{ route('pembayaran-servis.pelanggan.index') }}" class="btn btn-outline-secondary btn-sm mb-3">
        Kembali
    </a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h5 class="fw-bold">Informasi Tagihan</h5>
            <p class="mb-1"><strong>No. Tagihan:</strong> {{ $invoice->invoice_code }}</p>
            <p class="mb-1"><strong>No. Servis:</strong> {{ $invoice->serviceRequest->request_code ?? '-' }}</p>
            <p class="mb-1"><strong>Total Tagihan:</strong> Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}</p>
            <p class="mb-0">
                <strong>Status:</strong>
                <span class="badge bg-{{ $invoice->invoice_status === 'lunas' ? 'success' : 'danger' }}">
                    {{ ucwords(str_replace('_', ' ', $invoice->invoice_status)) }}
                </span>
            </p>
        </div>
    </div>

    @if($invoice->invoice_status !== 'lunas')

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h5 class="fw-bold">Pilih Metode Pembayaran</h5>

                <form action="{{ route('pembayaran-servis.pelanggan.pilih-metode', $invoice->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Metode Pembayaran</label>
                        <select name="customer_payment_choice" class="form-select" required>
                            <option value="">-- Pilih Metode --</option>
                            <option value="tunai_di_toko">Tunai di Toko (ambil perangkat sambil bayar)</option>
                            <option value="transfer_bank">Transfer Bank</option>
                            <option value="qris_manual">QRIS Manual</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                        <small class="text-muted">
                            Jika memilih <strong>Tunai di Toko</strong>, metode pengembalian perangkat otomatis menjadi <strong>Ambil Sendiri di Toko</strong>.
                        </small>
                    </div>
                    <button type="submit" class="btn btn-success">Simpan Pilihan</button>
                </form>
            </div>
        </div>

        @if($invoice->customer_payment_choice && $invoice->customer_payment_choice !== 'tunai_di_toko')
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold">Pembayaran {{ ucwords(str_replace('_', ' ', $invoice->customer_payment_choice)) }}</h5>

                    @if($invoice->customer_payment_choice === 'transfer_bank')
                        <div class="alert alert-info">
                            <strong>Rekening Resmi SIMSERVIKOM:</strong><br>
                            Bank Nusantara Sejahtera — a.n. CV SIMSERVIKOM: <strong>123-456-7890</strong><br>
                            Bank Sentosa Mandiri — a.n. CV SIMSERVIKOM: <strong>987-654-3210</strong><br>
                            <small class="text-muted">Nomor rekening hanya contoh untuk keperluan demo.</small>
                        </div>
                    @endif

                    <form action="{{ route('pembayaran-servis.pelanggan.unggah-bukti', $invoice->id) }}"
                          method="POST"
                          enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Bukti Pembayaran <span class="text-danger">*</span></label>
                            <input type="file" name="proof" class="form-control" accept="image/*" required>
                            <small class="text-muted">Format JPG, JPEG, PNG. Maks 2 MB.</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Catatan (Opsional)</label>
                            <textarea name="notes" class="form-control" rows="2"></textarea>
                        </div>
                        <button type="submit" class="btn btn-success">Kirim Bukti Pembayaran</button>
                    </form>
                </div>
            </div>
        @elseif($invoice->customer_payment_choice === 'tunai_di_toko')
            <div class="alert alert-warning">
                Anda memilih pembayaran <strong>Tunai di Toko</strong>. Silakan datang ke toko untuk membayar sambil mengambil perangkat. Metode pengembalian perangkat sudah otomatis diatur ke <strong>Ambil Sendiri di Toko</strong>.
            </div>
        @endif
    @endif
</div>
@endsection