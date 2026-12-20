
@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <style>
        .return-card {
            border: 0;
            border-radius: 16px;
            box-shadow: 0 4px 18px rgba(0,0,0,.06);
            transition: .25s;
        }
        .return-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,.10);
        }
        .return-header {
            background: linear-gradient(135deg, #05634d, #0b8f6b);
            color: white;
            border-radius: 16px;
            padding: 22px;
        }
        .return-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #e0f7ef;
            color: #07845e;
            font-size: 20px;
        }
        .method-option {
            border: 2px solid #e5e7eb;
            border-radius: 14px;
            padding: 18px;
            cursor: pointer;
            transition: .25s;
            height: 100%;
        }
        .method-option:hover {
            border-color: #0b8f6b;
            background: #f0fdf7;
            transform: translateY(-3px);
        }
        .method-option input:checked + .method-content {
            color: #047857;
        }
        .method-option:has(input:checked) {
            border-color: #059669;
            background: #ecfdf5;
        }
        .btn-return {
            background: #07845e;
            color: white;
            border: none;
            border-radius: 9px;
            transition: .2s;
        }
        .btn-return:hover {
            background: #05634d;
            color: white;
            transform: translateY(-2px);
        }
        .device-info {
            background: #f8fafc;
            border-radius: 12px;
            padding: 15px;
        }
    </style>

    <div class="return-header mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-white text-success rounded-3 p-3">
                <i class="fas fa-box-open fa-2x"></i>
            </div>
            <div>
                <h3 class="mb-1 fw-bold">Pengembalian Perangkat</h3>
                <p class="mb-0">Pilih metode pengembalian perangkat servis Anda.</p>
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
            <strong>Periksa kembali data:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        @forelse($servis as $item)
            <div class="col-12">
                <div class="card return-card">
                    <div class="card-body p-4">
                        <div class="row g-4 align-items-center">
                            <div class="col-lg-4">
                                <div class="device-info">
                                    <div class="d-flex gap-3 align-items-center mb-3">
                                        <div class="return-icon">
                                            <i class="fas fa-laptop"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted">Nomor Servis</small>
                                            <h5 class="fw-bold mb-0">
                                                {{ $item->request_code }}
                                            </h5>
                                        </div>
                                    </div>

                                    <div class="mb-2">
                                        <small class="text-muted">Nama Pelanggan</small>
                                        <div class="fw-semibold">
                                            {{ $item->customer_name }}
                                        </div>
                                    </div>

                                    <div class="mb-2">
                                        <small class="text-muted">Perangkat</small>
                                        <div class="fw-semibold">
                                            {{ ucfirst(str_replace('_', ' ', $item->device_category)) }}
                                            {{ $item->device_brand }}
                                            {{ $item->device_model }}
                                        </div>
                                    </div>

                                    <div>
                                        <small class="text-muted">Status Servis</small>
                                        <div>
                                            <span class="badge bg-success">
                                                {{ ucfirst(str_replace('_', ' ', $item->request_status)) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-8">
                                @if($item->schedule_id)
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Metode pengembalian telah dipilih.
                                        <a href="{{ route('pengembalian.pelanggan.detail', $item->schedule_id) }}"
                                           class="fw-bold">
                                            Lihat detail
                                        </a>
                                    </div>
                                @else
                                    <h5 class="fw-bold mb-3">
                                        <i class="fas fa-truck text-success me-2"></i>
                                        Pilih Metode Pengembalian
                                    </h5>

                                    <form action="{{ route('pengembalian.metode.simpan', $item->service_request_id) }}"
                                          method="POST"
                                          class="form-metode">
                                        @csrf

                                        <div class="row g-3 mb-3">
                                            <div class="col-md-6">
                                                <label class="method-option d-block">
                                                    <input type="radio"
                                                           name="metode_pengembalian"
                                                           value="di_toko"
                                                           required>
                                                    <div class="method-content mt-2">
                                                        <i class="fas fa-store fa-2x mb-2"></i>
                                                        <h6 class="fw-bold">Diambil Sendiri</h6>
                                                        <small class="text-muted">
                                                            Pelanggan mengambil perangkat langsung di toko.
                                                        </small>
                                                    </div>
                                                </label>
                                            </div>

                                            <div class="col-md-6">
                                                <label class="method-option d-block">
                                                    <input type="radio"
                                                           name="metode_pengembalian"
                                                           value="kurir_eksternal"
                                                           required>
                                                    <div class="method-content mt-2">
                                                        <i class="fas fa-shipping-fast fa-2x mb-2"></i>
                                                        <h6 class="fw-bold">Kurir Eksternal</h6>
                                                        <small class="text-muted">
                                                            Perangkat dikirim ke alamat tujuan pelanggan.
                                                        </small>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>

                                        <div class="alamat-kurir d-none">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">
                                                        Nama Penerima
                                                    </label>
                                                    <input type="text"
                                                           name="nama_penerima"
                                                           class="form-control"
                                                           maxlength="120"
                                                           placeholder="Nama penerima">
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">
                                                        Nomor Telepon
                                                    </label>
                                                    <input type="text"
                                                           name="nomor_telepon"
                                                           class="form-control"
                                                           maxlength="25"
                                                           placeholder="Nomor penerima">
                                                </div>

                                                <div class="col-12">
                                                    <label class="form-label fw-semibold">
                                                        Alamat Tujuan Pengiriman
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <textarea name="alamat_tujuan"
                                                              class="form-control"
                                                              rows="3"
                                                              maxlength="2000"
                                                              placeholder="Masukkan alamat lengkap tujuan"></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mt-3">
                                            <label class="form-label fw-semibold">
                                                Catatan Tambahan
                                            </label>
                                            <textarea name="catatan"
                                                      class="form-control"
                                                      rows="2"
                                                      maxlength="2000"
                                                      placeholder="Catatan opsional"></textarea>
                                        </div>

                                        <div class="d-flex justify-content-end mt-4">
                                            <button type="submit" class="btn btn-return px-4 py-2">
                                                <i class="fas fa-save me-2"></i>
                                                Simpan Metode
                                            </button>
                                        </div>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card return-card text-center p-5">
                    <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                    <h5 class="fw-bold">Belum Ada Perangkat Siap Dikembalikan</h5>
                    <p class="text-muted mb-0">
                        Perangkat akan muncul di halaman ini setelah proses servis selesai.
                    </p>
                </div>
            </div>
        @endforelse
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.form-metode').forEach(function (form) {
        const radios = form.querySelectorAll('input[name="metode_pengembalian"]');
        const alamat = form.querySelector('.alamat-kurir');
        const textarea = form.querySelector('textarea[name="alamat_tujuan"]');

        function toggleAlamat() {
            const selected = form.querySelector('input[name="metode_pengembalian"]:checked');
            const kurir = selected && selected.value === 'kurir_eksternal';

            alamat.classList.toggle('d-none', !kurir);
            textarea.required = !!kurir;
        }

        radios.forEach(radio => radio.addEventListener('change', toggleAlamat));
        toggleAlamat();

        form.addEventListener('submit', function (event) {
            if (!confirm('Apakah Anda yakin ingin menyimpan metode pengembalian perangkat ini?')) {
                event.preventDefault();
            }
        });
    });
});
</script>
@endsection
