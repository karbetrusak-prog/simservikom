
@extends('layouts.app')

@section('content')
<style>
    .detail-card {
        background:#fff; border:1px solid #e5eee7;
        border-radius:14px; padding:20px;
        box-shadow:0 4px 15px rgba(0,0,0,.04);
        transition:.3s;
    }
    .detail-card:hover {
        box-shadow:0 8px 22px rgba(0,80,40,.08);
        transform:translateY(-2px);
    }
    .detail-title {color:#075626;font-weight:800;}
    .detail-section {
        background:#e6f7d9; color:#285a24;
        padding:10px 13px; border-radius:8px;
        font-size:13px; font-weight:800;
        margin-bottom:12px;
    }
    .detail-table thead th {
        background:#edf2ef; font-size:12px;
    }
    .detail-table td {font-size:12px; vertical-align:middle;}
    .total-box {
        background:#dff5d5; border-radius:9px;
        padding:13px 16px; font-weight:800;
        color:#245b29;
    }
    .btn-approve {
        background:#07834f;color:white;border:0;
        border-radius:8px;padding:10px 22px;
        font-size:13px;font-weight:700;transition:.25s;
    }
    .btn-approve:hover {
        background:#045b37;color:white;
        transform:translateY(-2px);
        box-shadow:0 5px 13px rgba(7,131,79,.2);
    }
    .btn-reject {
        background:#ef4444;color:white;border:0;
        border-radius:8px;padding:10px 22px;
        font-size:13px;font-weight:700;transition:.25s;
    }
    .btn-reject:hover {
        background:#c92e2e;color:white;
        transform:translateY(-2px);
    }
    .info-row {
        display:flex; justify-content:space-between;
        gap:15px; padding:6px 0;
        border-bottom:1px dashed #e8eee9;
        font-size:12px;
    }
    .info-row:last-child {border-bottom:0;}
</style>

<div class="container-fluid py-3">
    <div class="detail-card">

        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="approval-icon">
                <i class="bi bi-receipt"></i>
            </div>
            <div>
                <h4 class="detail-title mb-1">Rincian Estimasi Biaya</h4>
                <small class="text-muted">Periksa rincian biaya servis perangkat Anda.</small>
            </div>
        </div>

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row g-3 mb-3">

            <div class="col-lg-5">
                <div class="detail-section">
                    <i class="bi bi-info-circle-fill me-2"></i>Informasi Servis
                </div>

                <div class="info-row">
                    <strong>No. Servis</strong>
                    <span>{{ $estimasi->request_code }}</span>
                </div>
                <div class="info-row">
                    <strong>Tanggal Servis</strong>
                    <span>{{ \Carbon\Carbon::parse($estimasi->sent_at)->format('d/m/Y') }}</span>
                </div>
                <div class="info-row">
                    <strong>Perangkat</strong>
                    <span>{{ ucfirst(str_replace('_',' ',$estimasi->device_category)) }}</span>
                </div>
                <div class="info-row">
                    <strong>Merek/Model</strong>
                    <span>{{ $estimasi->device_brand }} {{ $estimasi->device_model }}</span>
                </div>
                <div class="info-row">
                    <strong>Keluhan</strong>
                    <span>{{ $estimasi->customer_complaint }}</span>
                </div>
                <div class="info-row">
                    <strong>Estimasi Waktu</strong>
                    <span>{{ $estimasi->estimated_duration }}</span>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="detail-section">
                    <i class="bi bi-list-check me-2"></i>Rincian Estimasi Biaya
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered detail-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Uraian</th>
                                <th>Jumlah</th>
                                <th>Biaya</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($detail as $i => $d)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>
                                        {{ $d->item_name }}
                                        <small class="d-block text-muted">
                                            {{ ucfirst($d->item_type) }}
                                        </small>
                                    </td>
                                    <td>{{ $d->quantity }}</td>
                                    <td>Rp {{ number_format($d->subtotal,0,',','.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">Belum ada rincian biaya.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="info-row">
                    <strong>Biaya Jasa</strong>
                    <span>Rp {{ number_format($estimasi->labor_cost,0,',','.') }}</span>
                </div>
                <div class="info-row">
                    <strong>Biaya Lainnya</strong>
                    <span>Rp {{ number_format($estimasi->other_cost,0,',','.') }}</span>
                </div>

                <div class="total-box d-flex justify-content-between mt-3">
                    <span>Total Estimasi</span>
                    <span>Rp {{ number_format($estimasi->total_cost,0,',','.') }}</span>
                </div>
            </div>
        </div>

        <div class="detail-section mt-4">
            <i class="bi bi-check-circle-fill me-2"></i>Konfirmasi Persetujuan
        </div>

        @php
            $status = $approval->approval_status ?? 'menunggu';
        @endphp

        @if($status === 'menunggu')
            <p class="small text-muted">
                Apakah Anda menyetujui estimasi biaya servis di atas?
            </p>

            <form id="formKeputusan"
                  method="POST"
                  action="{{ route('persetujuan-estimasi.pelanggan.keputusan', $estimasi->id) }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Catatan (Opsional)</label>
                    <textarea name="response_notes" class="form-control" rows="2"
                              placeholder="Tambahkan catatan jika diperlukan...">{{ old('response_notes') }}</textarea>
                </div>

                <div class="d-flex justify-content-between flex-wrap gap-2">
                    <a href="{{ route('persetujuan-estimasi.pelanggan.index') }}"
                       class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>

                    <div class="d-flex gap-2">
                        <button type="submit" name="keputusan" value="ditolak"
                                class="btn-reject"
                                onclick="return konfirmasiKeputusan('ditolak')">
                            <i class="bi bi-x-lg"></i> Tolak Estimasi
                        </button>

                        <button type="submit" name="keputusan" value="disetujui"
                                class="btn-approve"
                                onclick="return konfirmasiKeputusan('disetujui')">
                            <i class="bi bi-check-lg"></i> Setujui Estimasi
                        </button>
                    </div>
                </div>
            </form>
        @else
            <div class="alert {{ $status === 'disetujui' ? 'alert-success' : 'alert-danger' }}">
                <strong>
                    {{ $status === 'disetujui' ? 'Estimasi Telah Disetujui' : 'Estimasi Ditolak' }}
                </strong>
                <div class="small mt-1">
                    Tanggal keputusan:
                    {{ $approval->responded_at ? \Carbon\Carbon::parse($approval->responded_at)->format('d/m/Y H:i') : '-' }}
                </div>
                <div class="small">
                    Keterangan: {{ $approval->response_notes ?: '-' }}
                </div>
            </div>

            <div class="text-end">
                <a href="{{ route('persetujuan-estimasi.pelanggan.index') }}"
                   class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        @endif

    </div>
</div>

<script>
function konfirmasiKeputusan(keputusan) {
    if (keputusan === 'disetujui') {
        return confirm('Apakah Anda yakin ingin menyetujui estimasi biaya ini?');
    }

    return confirm('Apakah Anda yakin ingin menolak estimasi biaya ini?');
}
</script>
@endsection
