
@extends('layouts.app')

@section('content')

<style>
.penerimaan-page {
    background: #f3fbed;
    min-height: 100vh;
    padding: 22px;
}

.penerimaan-page .section-card {
    border: 1px solid #16802d;
    border-radius: 9px;
    overflow: hidden;
    background: white;
}

.penerimaan-page .section-header {
    background: #005522;
    color: white;
    font-weight: 700;
    padding: 12px 16px;
}

.penerimaan-page .section-body {
    padding: 20px;
    background: #f8fff4;
}

.penerimaan-page .step-indicator {
    display: flex;
    justify-content: center;
    margin: 20px auto 25px;
    max-width: 650px;
}

.penerimaan-page .step {
    flex: 1;
    text-align: center;
    position: relative;
    font-size: 12px;
    color: #777;
}

.penerimaan-page .step:not(:last-child)::after {
    content: "";
    position: absolute;
    height: 3px;
    background: #cbd5ce;
    width: 100%;
    left: 50%;
    top: 14px;
    z-index: 0;
}

.penerimaan-page .step-number {
    width: 29px;
    height: 29px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #aab3ad;
    color: white;
    font-weight: bold;
    margin: 0 auto 7px;
    position: relative;
    z-index: 1;
}

.penerimaan-page .step.done .step-number,
.penerimaan-page .step.active .step-number {
    background: #087a32;
}

.penerimaan-page .step.active {
    color: #005522;
    font-weight: bold;
}

.penerimaan-page .form-label {
    font-size: 13px;
    font-weight: 600;
    color: #174b27;
}

.penerimaan-page .form-control,
.penerimaan-page .form-select {
    border-color: #b5d6a9;
    font-size: 13px;
}

.penerimaan-page .btn-primary-green {
    background: #005522;
    color: white;
    border: 0;
}

.penerimaan-page .btn-primary-green:hover {
    background: #087a32;
    color: white;
}
</style>

<div class="container-fluid penerimaan-page">

    <div class="section-card">

        <div class="section-header">
            <i class="bi bi-layers"></i>
            S2-2-c – Memperbarui Status Penerimaan Perangkat
        </div>

        <div class="section-body">

            <div class="step-indicator">

                <div class="step done">
                    <div class="step-number">
                        <i class="bi bi-check"></i>
                    </div>
                    Identitas & Kondisi
                </div>

                <div class="step done">
                    <div class="step-number">
                        <i class="bi bi-check"></i>
                    </div>
                    Kelengkapan & Aksesori
                </div>

                <div class="step active">
                    <div class="step-number">3</div>
                    Status Penerimaan
                </div>

            </div>

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali data:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                  action="{{ route('penerimaan-perangkat.status.store', $pengajuan->id) }}">

                @csrf

                <div class="row g-3">

                    <div class="col-md-6">

                        <label class="form-label">
                            Status Penerimaan <span class="text-danger">*</span>
                        </label>

                        <select name="acceptance_status"
                                class="form-select"
                                required>

                            <option value="menunggu"
                                @selected(old('acceptance_status', $receipt->acceptance_status) === 'menunggu')>
                                Menunggu
                            </option>

                            <option value="diterima"
                                @selected(old('acceptance_status', $receipt->acceptance_status) === 'diterima')>
                                Diterima
                            </option>

                            <option value="ditolak"
                                @selected(old('acceptance_status', $receipt->acceptance_status) === 'ditolak')>
                                Ditolak
                            </option>

                        </select>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">Tanggal Penerimaan</label>

                        <input type="datetime-local"
                               name="received_at"
                               class="form-control"
                               value="{{ old('received_at', $receipt->received_at ? \Carbon\Carbon::parse($receipt->received_at)->format('Y-m-d\TH:i') : '') }}">

                        @error('received_at')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">Estimasi Selesai</label>

                        <input type="date"
                               name="estimated_completion_at"
                               class="form-control"
                               value="{{ old('estimated_completion_at', $receipt->estimated_completion_at) }}">

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">Nomor Pengajuan</label>

                        <input type="text"
                               class="form-control"
                               value="{{ $pengajuan->request_code }}"
                               readonly>

                    </div>

                    <div class="col-12">

                        <label class="form-label">Catatan Penerimaan</label>

                        <textarea name="completeness_notes"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Tambahkan catatan penerimaan (opsional)...">{{ old('completeness_notes', $receipt->completeness_notes) }}</textarea>

                    </div>

                </div>

                <div class="alert alert-info mt-3">
                    <i class="bi bi-info-circle"></i>
                    Jika perangkat diterima atau ditolak, sistem akan mengirimkan
                    notifikasi kepada pelanggan.
                </div>

                <div class="d-flex justify-content-between mt-4">

                    <a href="{{ route('penerimaan-perangkat.kelengkapan', $pengajuan->id) }}"
                       class="btn btn-outline-success">
                        <i class="bi bi-chevron-left"></i>
                        Kembali
                    </a>

                    <button type="submit"
                            class="btn btn-primary-green"
                            onclick="return confirm('Simpan perubahan status penerimaan perangkat?')">
                        <i class="bi bi-save"></i>
                        Simpan
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>
@endsection
