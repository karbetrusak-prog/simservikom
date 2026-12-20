
@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <div class="card border-0 shadow-sm mx-auto" style="max-width:1050px;">
        <div class="card-body p-4">

            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="estimate-icon"><i class="bi bi-search"></i></div>
                <div>
                    <h4 class="fw-bold mb-1" style="color:#17315c;">Memeriksa Rincian Estimasi Biaya</h4>
                    <small class="text-muted">Periksa rincian estimasi biaya sebelum memberikan keputusan.</small>
                </div>
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="fw-semibold mb-1">Nomor Servis</label>
                    <input class="form-control" value="{{ $estimasi->request_code }}" readonly>
                </div>
                <div class="col-md-4">
                    <label class="fw-semibold mb-1">Pelanggan</label>
                    <input class="form-control" value="{{ $estimasi->nama_pelanggan ?? '-' }}" readonly>
                </div>
                <div class="col-md-4">
                    <label class="fw-semibold mb-1">Perangkat</label>
                    <input class="form-control"
                           value="{{ $estimasi->device_brand }} {{ $estimasi->device_model }}" readonly>
                </div>
            </div>

            <div class="mb-3">
                <label class="fw-semibold mb-1">Hasil Diagnosis</label>
                <textarea class="form-control" rows="2" readonly>{{ $estimasi->diagnosis_result ?? '-' }}</textarea>
            </div>

            <div class="mb-3">
                <label class="fw-semibold mb-1">Kategori Kerusakan</label>
                <input class="form-control" value="{{ $estimasi->damage_category ?? '-' }}" readonly>
            </div>

            <label class="fw-semibold mb-2">Detail Estimasi</label>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead style="background:#edf2f7;">
                        <tr>
                            <th width="50">No.</th>
                            <th>Nama Rincian</th>
                            <th>Jenis</th>
                            <th>Jumlah</th>
                            <th>Harga Satuan</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($detail as $i => $d)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>
                                    {{ $d->item_name }}
                                    @if($d->notes)
                                        <small class="d-block text-muted">{{ $d->notes }}</small>
                                    @endif
                                </td>
                                <td>{{ ucfirst($d->item_type) }}</td>
                                <td>{{ $d->quantity }}</td>
                                <td>Rp {{ number_format($d->unit_price, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center">Belum ada rincian biaya.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="fw-semibold">Biaya Jasa</label>
                    <input class="form-control"
                           value="Rp {{ number_format($estimasi->labor_cost, 0, ',', '.') }}" readonly>
                </div>
                <div class="col-md-4">
                    <label class="fw-semibold">Biaya Lainnya</label>
                    <input class="form-control"
                           value="Rp {{ number_format($estimasi->other_cost, 0, ',', '.') }}" readonly>
                </div>
                <div class="col-md-4">
                    <label class="fw-semibold">Estimasi Waktu</label>
                    <input class="form-control" value="{{ $estimasi->estimated_duration }}" readonly>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center rounded p-3 mb-3"
                 style="background:#d9f5e5;font-weight:700;">
                <span>Total Estimasi</span>
                <span>Rp {{ number_format($estimasi->total_cost, 0, ',', '.') }}</span>
            </div>

            <div class="mb-3">
                <label class="fw-semibold">Catatan Teknisi</label>
                <textarea class="form-control" rows="2" readonly>{{ $estimasi->notes ?? '-' }}</textarea>
            </div>

            <div class="mb-4">
                <label class="fw-semibold">Status Estimasi</label>
                <div>
                    @if($estimasi->estimate_status == 'menunggu_persetujuan')
                        <span class="badge bg-warning text-dark">Menunggu Persetujuan</span>
                    @elseif($estimasi->estimate_status == 'disetujui')
                        <span class="badge bg-success">Disetujui</span>
                    @elseif($estimasi->estimate_status == 'ditolak')
                        <span class="badge bg-danger">Ditolak</span>
                    @else
                        <span class="badge bg-secondary">{{ ucfirst($estimasi->estimate_status) }}</span>
                    @endif
                </div>
            </div>

            @if($estimasi->estimate_status == 'menunggu_persetujuan')
                <form action="{{ route('estimasi-biaya.decision', $estimasi->id) }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Catatan Pemeriksaan Admin</label>
                        <textarea name="review_notes" class="form-control" rows="3"
                                  placeholder="Catatan, terutama jika estimasi ditolak...">{{ old('review_notes') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('estimasi-biaya.review') }}" class="btn btn-light border">
                            <i class="bi bi-x-lg"></i> Batal
                        </a>

                        <button type="submit" name="decision" value="ditolak"
                                class="btn btn-danger"
                                onclick="return confirm('Yakin ingin menolak estimasi ini?')">
                            <i class="bi bi-x-circle"></i> Tolak
                        </button>

                        <button type="submit" name="decision" value="disetujui"
                                class="btn text-white" style="background:#07834f;"
                                onclick="return confirm('Setujui estimasi biaya ini?')">
                            <i class="bi bi-check-circle"></i> Setujui
                        </button>
                    </div>
                </form>
            @else
                <div class="alert alert-info">
                    Estimasi ini sudah memiliki keputusan Admin.
                </div>
                <div class="text-end">
                    <a href="{{ route('estimasi-biaya.review') }}" class="btn btn-light border">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            @endif

            @if($riwayatKeputusan->count())
                <hr>
                <h6 class="fw-bold mb-3">Riwayat Keputusan Admin</h6>
                @foreach($riwayatKeputusan as $r)
                    <div class="border rounded p-3 mb-2">
                        <div class="d-flex justify-content-between">
                            <strong>{{ $r->nama_admin ?? 'Admin' }}</strong>
                            <small class="text-muted">
                                {{ \Carbon\Carbon::parse($r->decided_at)->format('d M Y H:i') }}
                            </small>
                        </div>
                        <div>Keputusan: {{ ucfirst($r->decision) }}</div>
                        <small class="text-muted">{{ $r->review_notes ?? 'Tidak ada catatan.' }}</small>
                    </div>
                @endforeach
            @endif

        </div>
    </div>
</div>

<style>
.estimate-icon {width:52px;height:52px;border-radius:10px;display:flex;align-items:center;justify-content:center;background:#e5f5ed;color:#07834f;font-size:27px;}
</style>
@endsection
