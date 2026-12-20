
@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <div class="card border-0 shadow-sm mx-auto" style="max-width:950px;">
        <div class="card-body p-4">

            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="estimate-icon"><i class="bi bi-send-fill"></i></div>
                <div>
                    <h4 class="fw-bold mb-1" style="color:#17315c;">Kirim Estimasi Biaya</h4>
                    <small class="text-muted">Sampaikan estimasi biaya kepada pelanggan.</small>
                </div>
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('estimasi-biaya.send', $estimasi->id) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nomor Servis</label>
                    <input type="text" class="form-control"
                           value="{{ $estimasi->request_code }}" readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Pelanggan</label>
                    <input type="text" class="form-control"
                           value="{{ $estimasi->nama_pelanggan ?? '-' }}" readonly>
                </div>

                <label class="form-label fw-semibold">Rincian Estimasi Biaya</label>
                <div class="table-responsive mb-3">
                    <table class="table table-bordered align-middle">
                        <thead style="background:#edf2f7;">
                            <tr>
                                <th>No.</th>
                                <th>Nama Rincian</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($detail as $i => $d)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ $d->item_name }}</td>
                                    <td>{{ $d->quantity }}</td>
                                    <td>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="rounded p-3 mb-4 d-flex justify-content-between align-items-center"
                     style="background:#d9f5e5;font-weight:700;">
                    <span>Total Biaya</span>
                    <span>Rp {{ number_format($estimasi->total_cost, 0, ',', '.') }}</span>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Metode Penyampaian</label>

                    <div class="d-flex flex-wrap gap-4">
                        <div class="form-check">
                            <input type="radio" name="delivery_method" id="notifikasi"
                                   value="notifikasi" class="form-check-input"
                                   {{ old('delivery_method', 'notifikasi') == 'notifikasi' ? 'checked' : '' }}>
                            <label for="notifikasi" class="form-check-label">
                                <i class="bi bi-bell-fill text-success"></i>
                                Notifikasi Sistem
                            </label>
                        </div>

                        <div class="form-check">
                            <input type="radio" name="delivery_method" id="email"
                                   value="email" class="form-check-input"
                                   {{ old('delivery_method') == 'email' ? 'checked' : '' }}>
                            <label for="email" class="form-check-label">
                                <i class="bi bi-envelope-fill text-primary"></i>
                                Email Pelanggan
                            </label>
                        </div>
                    </div>

                    <small class="text-muted d-block mt-2">
                        Email pelanggan: {{ $estimasi->email ?? 'Belum tersedia' }}
                    </small>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Pesan (Opsional)</label>
                    <textarea name="additional_message" class="form-control" rows="3"
                              placeholder="Masukkan pesan untuk pelanggan...">{{ old('additional_message') }}</textarea>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('estimasi-biaya.delivery') }}" class="btn btn-light border">
                        <i class="bi bi-x-lg"></i> Batal
                    </a>
                    <button type="submit" class="btn text-white"
                            style="background:#07834f;"
                            onclick="return confirm('Kirim estimasi biaya kepada pelanggan?')">
                        <i class="bi bi-send-fill"></i> Kirim
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<style>
.estimate-icon {width:52px;height:52px;border-radius:10px;display:flex;align-items:center;justify-content:center;background:#e5f5ed;color:#07834f;font-size:27px;}
</style>
@endsection
