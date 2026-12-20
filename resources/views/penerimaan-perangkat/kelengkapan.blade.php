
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

.penerimaan-page .table thead th {
    background: #dff5cc;
    color: #005522;
}

.penerimaan-page .form-control {
    border-color: #b5d6a9;
    font-size: 13px;
}

.penerimaan-page .btn-primary-green {
    background: #005522;
    color: white;
    border: 0;
}
</style>

<div class="container-fluid penerimaan-page">

    <div class="section-card">

        <div class="section-header">
            <i class="bi bi-gear"></i>
            S2-2-b – Mencatat Kelengkapan dan Aksesori Perangkat
        </div>

        <div class="section-body">

            <div class="step-indicator">

                <div class="step done">
                    <div class="step-number">
                        <i class="bi bi-check"></i>
                    </div>
                    Identitas & Kondisi
                </div>

                <div class="step active">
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
                  action="{{ route('penerimaan-perangkat.kelengkapan.store', $pengajuan->id) }}">

                @csrf

                <h6 class="fw-bold mb-3" style="color:#005522">
                    Kelengkapan Perangkat
                </h6>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">

                        <thead>
                            <tr>
                                <th width="60">No.</th>
                                <th>Kelengkapan / Aksesori</th>
                                <th width="100" class="text-center">Ada</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($accessoryNames as $index => $name)

                                @php
                                    $saved = $savedAccessories->get($name);
                                @endphp

                                <tr>
                                    <td>{{ $index + 1 }}</td>

                                    <td>{{ $name }}</td>

                                    <td class="text-center">
                                        <input type="checkbox"
                                               class="form-check-input"
                                               name="accessories[{{ $index }}][is_received]"
                                               value="1"
                                               @checked(old("accessories.$index.is_received", $saved->is_received ?? false))>
                                    </td>

                                    <td>
                                        <input type="text"
                                               class="form-control"
                                               name="accessories[{{ $index }}][condition_notes]"
                                               placeholder="Keterangan kondisi..."
                                               value="{{ old("accessories.$index.condition_notes", $saved->condition_notes ?? '') }}">
                                    </td>
                                </tr>

                            @endforeach

                        </tbody>
                    </table>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Catatan Kelengkapan Tambahan
                    </label>

                    <textarea name="completeness_notes"
                              class="form-control"
                              rows="3"
                              placeholder="Masukkan informasi tambahan...">{{ old('completeness_notes', $receipt->completeness_notes ?? '') }}</textarea>
                </div>

                <div class="d-flex justify-content-between mt-4">

                    <a href="{{ route('penerimaan-perangkat.identitas', $pengajuan->id) }}"
                       class="btn btn-outline-success">
                        <i class="bi bi-chevron-left"></i>
                        Kembali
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
