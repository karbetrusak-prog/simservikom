
@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <style>
        .return-header {
            background: linear-gradient(135deg, #05634d, #0b8f6b);
            color: white;
            border-radius: 16px;
            padding: 22px;
        }
        .return-card {
            border: 0;
            border-radius: 16px;
            box-shadow: 0 4px 18px rgba(0,0,0,.06);
            transition: .25s;
        }
        .return-card:hover {
            box-shadow: 0 8px 25px rgba(0,0,0,.10);
        }
        .info-box {
            background: #f8fafc;
            border-radius: 12px;
            padding: 15px;
            height: 100%;
        }
        .info-label {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 4px;
        }
        .info-value {
            font-weight: 600;
            color: #1e293b;
            overflow-wrap: anywhere;
        }
        .btn-return {
            background: #07845e;
            color: white;
            border: none;
            border-radius: 8px;
        }
        .btn-return:hover {
            background: #05634d;
            color: white;
            transform: translateY(-2px);
        }
    </style>

    <div class="return-header mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-white text-success rounded-3 p-3">
                <i class="fas fa-box-open fa-2x"></i>
            </div>
            <div>
                <h3 class="fw-bold mb-1">Detail Pengembalian Perangkat</h3>
                <p class="mb-0">Informasi lengkap proses pengembalian perangkat servis.</p>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card return-card mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">
                        <i class="fas fa-laptop text-success me-2"></i>
                        Informasi Perangkat
                    </h5>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="info-box">
                                <div class="info-label">Nomor Servis</div>
                                <div class="info-value">{{ $data->request_code }}</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-box">
                                <div class="info-label">Nomor Pengembalian</div>
                                <div class="info-value">
                                    RB-{{ str_pad($data->id, 6, '0', STR_PAD_LEFT) }}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-box">
                                <div class="info-label">Nama Pelanggan</div>
                                <div class="info-value">{{ $data->customer_name }}</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-box">
                                <div class="info-label">Nomor Telepon</div>
                                <div class="info-value">{{ $data->customer_phone }}</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-box">
                                <div class="info-label">Jenis Perangkat</div>
                                <div class="info-value">
                                    {{ ucfirst(str_replace('_', ' ', $data->device_category)) }}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-box">
                                <div class="info-label">Merek / Model</div>
                                <div class="info-value">
                                    {{ $data->device_brand ?: '-' }}
                                    {{ $data->device_model ?: '' }}
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="info-box">
                                <div class="info-label">Alamat Tujuan</div>
                                <div class="info-value">
                                    {{ $data->address ?: '-' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card return-card">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">
                        <i class="fas fa-truck text-info me-2"></i>
                        Informasi Pengiriman
                    </h5>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="info-box">
                                <div class="info-label">Metode Pengembalian</div>
                                <div class="info-value">
                                    @if($data->method === 'kurir_eksternal')
                                        Kurir Eksternal
                                    @else
                                        Diambil Sendiri di Toko
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-box">
                                <div class="info-label">Nama Kurir</div>
                                <div class="info-value">{{ $data->courier_name ?: '-' }}</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-box">
                                <div class="info-label">Layanan Kurir</div>
                                <div class="info-value">{{ $data->courier_service ?: '-' }}</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-box">
                                <div class="info-label">Biaya Pengiriman</div>
                                <div class="info-value text-success">
                                    Rp {{ number_format($data->courier_fee ?? 0, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-box">
                                <div class="info-label">Persetujuan Pelanggan</div>
                                <div class="info-value">
                                    @if($data->customer_approved_fee === 1 || $data->customer_approved_fee === true)
                                        <span class="badge bg-success">Disetujui</span>
                                    @elseif($data->customer_approved_fee === 0 || $data->customer_approved_fee === false)
                                        <span class="badge bg-danger">Ditolak</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-box">
                                <div class="info-label">Status Pengembalian</div>
                                <div class="info-value">
                                    {{ ucfirst(str_replace('_', ' ', $data->schedule_status)) }}
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($data->notes)
                        <div class="alert alert-light border mt-3 mb-0">
                            <strong>Catatan:</strong><br>
                            {{ $data->notes }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            @if(auth()->user()->level === 'admin')
                <div class="card return-card">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">
                            <i class="fas fa-edit text-warning me-2"></i>
                            Kelola Biaya dan Status
                        </h5>

                        <form action="{{ route('pengembalian.admin.simpan', $data->id) }}"
                              method="POST"
                              id="formAdmin">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nama Kurir</label>
                                <input type="text"
                                       name="courier_name"
                                       class="form-control"
                                       maxlength="100"
                                       value="{{ old('courier_name', $data->courier_name) }}"
                                       placeholder="Contoh: JNE">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Layanan Kurir</label>
                                <input type="text"
                                       name="courier_service"
                                       class="form-control"
                                       maxlength="100"
                                       value="{{ old('courier_service', $data->courier_service) }}"
                                       placeholder="Contoh: Reguler">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Biaya Pengiriman (Rp)
                                </label>
                                <input type="number"
                                       name="courier_fee"
                                       class="form-control"
                                       min="0"
                                       step="1"
                                       required
                                       value="{{ old('courier_fee', $data->courier_fee ?? 0) }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Status Pengembalian</label>
                                <select name="schedule_status" class="form-select" required>
                                    @foreach([
                                        'menunggu',
                                        'dikonfirmasi',
                                        'dalam_proses',
                                        'berhasil',
                                        'gagal',
                                        'dibatalkan'
                                    ] as $status)
                                        <option value="{{ $status }}"
                                            {{ old('schedule_status', $data->schedule_status) === $status ? 'selected' : '' }}>
                                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Catatan Admin</label>
                                <textarea name="catatan_admin"
                                          class="form-control"
                                          rows="3"
                                          maxlength="2000"
                                          placeholder="Catatan pengelolaan">{{ old('catatan_admin', $data->notes) }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-return w-100 py-2">
                                <i class="fas fa-save me-2"></i>
                                Simpan Perubahan
                            </button>
                        </form>
                    </div>
                </div>
            @elseif($data->method === 'kurir_eksternal' && $data->schedule_status === 'dikonfirmasi' && $data->customer_approved_fee === null)
                <div class="card return-card">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">
                            <i class="fas fa-file-invoice-dollar text-warning me-2"></i>
                            Persetujuan Biaya Pengiriman
                        </h5>

                        <div class="alert alert-info">
                            Admin mengajukan biaya pengiriman sebesar:
                            <h4 class="fw-bold text-success mt-2">
                                Rp {{ number_format($data->courier_fee ?? 0, 0, ',', '.') }}
                            </h4>
                            Silakan pilih setuju atau tolak biaya pengiriman.
                        </div>

                        <form action="{{ route('pengembalian.keputusan-biaya', $data->id) }}"
                              method="POST"
                              class="form-keputusan">
                            @csrf

                            <input type="hidden" name="keputusan" value="setuju">

                            <button type="submit" class="btn btn-success w-100 mb-2 tombol-setuju">
                                <i class="fas fa-check-circle me-2"></i>
                                Setujui Biaya
                            </button>
                        </form>

                        <form action="{{ route('pengembalian.keputusan-biaya', $data->id) }}"
                              method="POST"
                              class="form-keputusan">
                            @csrf

                            <input type="hidden" name="keputusan" value="tolak">

                            <button type="submit" class="btn btn-danger w-100 tombol-tolak">
                                <i class="fas fa-times-circle me-2"></i>
                                Tolak Biaya
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="card return-card">
                    <div class="card-body p-4 text-center">
                        <i class="fas fa-info-circle fa-3x text-info mb-3"></i>
                        <h5 class="fw-bold">Informasi Status</h5>
                        <p class="text-muted mb-0">
                            Status pengembalian perangkat saat ini:
                        </p>
                        <span class="badge bg-success mt-2">
                            {{ ucfirst(str_replace('_', ' ', $data->schedule_status)) }}
                        </span>
                    </div>
                </div>
            @endif

            <div class="mt-3">
                @if(auth()->user()->level === 'admin')
                    <a href="{{ route('pengembalian.admin.index') }}"
                       class="btn btn-outline-secondary w-100">
                        <i class="fas fa-arrow-left me-2"></i>
                        Kembali ke Data Pengembalian
                    </a>
                @else
                    <a href="{{ route('pengembalian.pelanggan') }}"
                       class="btn btn-outline-secondary w-100">
                        <i class="fas fa-arrow-left me-2"></i>
                        Kembali
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const formAdmin = document.getElementById('formAdmin');

    if (formAdmin) {
        formAdmin.addEventListener('submit', function (e) {
            if (!confirm('Apakah Anda yakin ingin menyimpan perubahan biaya dan status pengembalian?')) {
                e.preventDefault();
            }
        });
    }

    document.querySelectorAll('.form-keputusan').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            const keputusan = form.querySelector('input[name="keputusan"]').value;
            const pesan = keputusan === 'setuju'
                ? 'Apakah Anda yakin menyetujui biaya pengiriman ini?'
                : 'Apakah Anda yakin menolak biaya pengiriman ini? Pengembalian akan ditunda.';

            if (!confirm(pesan)) {
                e.preventDefault();
            }
        });
    });
});
</script>
@endsection
