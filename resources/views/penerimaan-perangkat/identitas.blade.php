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

.penerimaan-page .form-label {
    font-weight: 600;
    color: #174b27;
    font-size: 13px;
}

.penerimaan-page .form-control,
.penerimaan-page .form-select {
    border: 1px solid #b5d6a9;
    font-size: 13px;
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

.penerimaan-page .step.active .step-number,
.penerimaan-page .step.done .step-number {
    background: #087a32;
}

.penerimaan-page .step.active {
    color: #005522;
    font-weight: bold;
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

.penerimaan-page .pilih-box {
    background: #eef8e8;
    border: 1px solid #a7d89b;
    border-radius: 8px;
    padding: 14px 16px;
    margin-bottom: 18px;
}
</style>

<div class="container-fluid penerimaan-page">

    <div class="section-card">

        <div class="section-header">
            <i class="bi bi-laptop"></i>
            S2-2-a – Mencatat Identitas dan Kondisi Awal Perangkat
        </div>

        <div class="section-body">

            {{-- DROPDOWN PILIH PERANGKAT STATUS MENUNGGU PENERIMAAN --}}
            <div class="pilih-box">
                <label class="form-label mb-1">
                    <i class="bi bi-list-check"></i> Pilih Perangkat yang Akan Diproses
                </label>

                <select class="form-select"
                        onchange="if(this.value){ window.location.href = this.value; }">
                    <option value="">-- Pilih Nomor Pengajuan (Menunggu Penerimaan) --</option>

                    @foreach($daftarPengajuan as $item)
                        <option value="{{ route('penerimaan-perangkat.identitas', $item->id) }}"
                                {{ $pengajuan->id == $item->id ? 'selected' : '' }}>
                            {{ $item->request_code }}
                            — {{ $item->nama_pelanggan }}
                            — {{ ucfirst(str_replace('_', ' ', $item->device_category ?? '-')) }}
                            {{ $item->device_brand ?? '' }} {{ $item->device_model ?? '' }}
                            ({{ ucwords(str_replace('_', ' ', $item->request_status)) }})
                        </option>
                    @endforeach
                </select>

                <small class="text-muted">
                    Daftar ini hanya menampilkan perangkat dengan status <strong>Menunggu Penerimaan</strong>.
                </small>
            </div>

            {{-- INDIKATOR TAHAP --}}
            <div class="step-indicator">

                <div class="step active">
                    <div class="step-number">1</div>
                    Identitas & Kondisi
                </div>

                <div class="step">
                    <div class="step-number">2</div>
                    Kelengkapan & Aksesori
                </div>

                <div class="step">
                    <div class="step-number">3</div>
                    Status Penerimaan
                </div>

            </div>

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form method="POST"
                  action="{{ route('penerimaan-perangkat.identitas.store', $pengajuan->id) }}">

                @csrf

                <h6 class="fw-bold mb-3" style="color:#005522">
                    Identitas Perangkat
                </h6>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Nomor Penerimaan</label>
                        <input type="text"
                               class="form-control"
                               value="{{ 'RCV-' . $pengajuan->request_code }}"
                               readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">No. Seri (S/N)</label>
                        <input type="text"
                               class="form-control"
                               value="{{ $pengajuan->serial_number ?? '-' }}"
                               readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Pelanggan</label>
                        <input type="text"
                               class="form-control"
                               value="{{ $pengajuan->nama_pelanggan }}"
                               readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Jenis Perangkat</label>
                        <input type="text"
                               class="form-control"
                               value="{{ ucfirst(str_replace('_', ' ', $pengajuan->device_category ?? '-')) }}"
                               readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Merek</label>
                        <input type="text"
                               class="form-control"
                               value="{{ $pengajuan->device_brand ?? '-' }}"
                               readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tipe / Model</label>
                        <input type="text"
                               class="form-control"
                               value="{{ $pengajuan->device_model ?? '-' }}"
                               readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Keluhan Pelanggan</label>
                        <textarea class="form-control"
                                  rows="3"
                                  readonly>{{ $pengajuan->customer_complaint ?? $pengajuan->notes ?? '-' }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Kondisi Awal Perangkat <span class="text-danger">*</span>
                        </label>

                        <textarea name="physical_condition"
                                  class="form-control"
                                  rows="3"
                                  required
                                  placeholder="Contoh: Layar tidak retak, casing terdapat goresan...">{{ old('physical_condition', $receipt->physical_condition ?? '') }}</textarea>

                        @error('physical_condition')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Catatan Kondisi Awal</label>

                        <textarea name="initial_condition_notes"
                                  class="form-control"
                                  rows="2"
                                  placeholder="Masukkan catatan tambahan kondisi perangkat...">{{ old('initial_condition_notes', $receipt->initial_condition_notes ?? '') }}</textarea>
                    </div>

                </div>

                <div class="d-flex justify-content-between mt-4">

                    <a href="{{ route('penerimaan-perangkat.index') }}"
                       class="btn btn-outline-success">
                        <i class="bi bi-arrow-left"></i>
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary-green">
                        Simpan & Lanjut
                        <i class="bi bi-chevron-right"></i>
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>
@endsection