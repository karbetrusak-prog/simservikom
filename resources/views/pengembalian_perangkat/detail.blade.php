@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <style>
        .admin-card { border: 0; border-radius: 16px; box-shadow: 0 4px 18px rgba(0,0,0,.06); }
        .info-card { background: #f8fafc; border-radius: 12px; padding: 14px 16px; height: 100%; }
        .info-card small { color: #6b7280; display: block; margin-bottom: 2px; }
        .info-card .val { font-weight: 700; color: #17251b; word-break: break-word; }
        .bukti-preview { max-width: 100%; max-height: 280px; border-radius: 10px; border: 1px solid #e5e7eb; object-fit: contain; cursor: zoom-in; }
        .status-badge { font-size: 12px; padding: 6px 12px; border-radius: 999px; font-weight: 700; white-space: nowrap; }
        .status-menunggu { background: #fef3c7; color: #92400e; }
        .status-dikonfirmasi { background: #dbeafe; color: #1e40af; }
        .status-dalam_proses { background: #e0e7ff; color: #3730a3; }
        .status-berhasil { background: #d1fae5; color: #065f46; }
        .status-gagal { background: #fee2e2; color: #991b1b; }
        .status-dibatalkan { background: #f3f4f6; color: #374151; }
        .btn-save { background: #07845e; color: #fff; border: none; border-radius: 9px; }
        .btn-save:hover { background: #05634d; color: #fff; }
        .btn-verify { background: #1d4ed8; color: #fff; border: none; border-radius: 9px; }
        .btn-verify:hover { background: #1e40af; color: #fff; }
        .btn-tolak { background: #dc2626; color: #fff; border: none; border-radius: 9px; }
        .btn-tolak:hover { background: #b91c1c; color: #fff; }
        .btn-return { background: #07845e; color: #fff; border: none; border-radius: 8px; }
        .btn-return:hover { background: #05634d; color: #fff; }

        .payment-box { background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 14px; padding: 18px; }
        .rekening-box {
            background: #fff; border: 1px dashed #07845e; border-radius: 10px;
            padding: 12px 14px; font-family: monospace; font-size: 16px; font-weight: 700;
            color: #05634d; display: flex; justify-content: space-between; align-items: center;
            gap: 10px; flex-wrap: wrap;
        }

        .equipment-option {
            display: flex; align-items: center; min-height: 54px; height: 100%;
            padding: 14px 16px; border: 1.5px solid #e2ebe5; border-radius: 13px;
            background: #fff; color: #33443a; font-size: 13.5px; font-weight: 600;
            cursor: pointer; transition: border-color .2s ease, background-color .2s ease, box-shadow .2s ease;
        }
        .equipment-option input {
            appearance: none; -webkit-appearance: none; flex: 0 0 auto;
            width: 21px; height: 21px; margin: 0 12px 0 0;
            border: 2px solid #c4d3c9; border-radius: 50%; background-color: #fff; cursor: pointer;
        }
        .equipment-option input[type="radio"]:checked {
            border-color: #07845e; background-color: #07845e; box-shadow: inset 0 0 0 4px #fff;
        }
        .equipment-option:has(input:checked) {
            border-color: #07845e; background: #e9f7ef; color: #0f5a37;
            box-shadow: 0 0 0 3px rgba(7,132,94,.1);
        }
        .equipment-option.disabled { opacity: .55; cursor: not-allowed; }

        .map-container {
            width: 100%; height: 360px; border-radius: 14px; border: 1px solid #e2ebe5;
            background: #e5e3df; margin-bottom: 8px; position: relative; overflow: hidden; cursor: crosshair;
        }
        .map-accuracy-box {
            background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px;
            padding: 10px 14px; font-size: 12px; color: #14532d; margin-bottom: 12px;
        }
        .map-coords-info { font-size: 11.5px; color: #6b7280; margin-top: -4px; margin-bottom: 12px; }
        .map-search-row { display: flex; gap: 8px; margin-bottom: 10px; align-items: center; }
        #pacContainer { flex: 1; width: 100%; }
        #pacContainer place-autocomplete-element,
        #pacContainer .place-autocomplete-element {
            width: 100%; display: block;
            --gmp-input-border-radius: 12px; --gmp-input-height: 46px;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        @media (max-width: 768px) {
            .bukti-preview { max-height: 200px; }
            .admin-card .card-body { padding: 1rem !important; }
            .info-card { padding: 10px 12px; }
            .rekening-box { font-size: 14px; }
            .map-container { height: 280px; }
        }
    </style>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $status = $data->schedule_status ?? 'menunggu';
        $fee = (int) ($data->courier_fee ?? 0);
        $statusLabel = [
            'menunggu' => 'Menunggu',
            'dikonfirmasi' => 'Dikonfirmasi Admin',
            'dalam_proses' => 'Sedang Dikirim',
            'berhasil' => 'Selesai',
            'gagal' => 'Gagal',
            'dibatalkan' => 'Dibatalkan',
        ][$status] ?? ucfirst($status);
        $statusClass = [
            'menunggu' => 'status-menunggu',
            'dikonfirmasi' => 'status-dikonfirmasi',
            'dalam_proses' => 'status-dalam_proses',
            'berhasil' => 'status-berhasil',
            'gagal' => 'status-gagal',
            'dibatalkan' => 'status-dibatalkan',
        ][$status] ?? 'status-menunggu';
        $isKurir = ($data->method ?? '') === 'kurir_eksternal';
        $approved = $data->customer_approved_fee;
        $hasBukti = !empty($data->bukti_pembayaran_kurir);
        $verified = (int) ($data->admin_verified_kurir ?? 0) === 1;
        $isAdmin = auth()->user()->level === 'admin';
        $isLunas = ($data->invoice_status ?? '') === 'lunas';

        $scheduleId = $data->id ?? $data->schedule_id ?? null;
        $serviceRequestId = $data->service_request_id ?? null;

        $sedangDikirim = in_array($status, ['dalam_proses', 'berhasil']);
        $belumAdaBiaya = ($status === 'menunggu' && $approved === null && $fee === 0);
        $ditolakAtauBatal = ((int)$approved === 0 || $status === 'dibatalkan');
        $bisaPilihMetode = !$scheduleId || (!$sedangDikirim && ($belumAdaBiaya || $ditolakAtauBatal));
    @endphp

    <div class="mb-3">
        @if($isAdmin)
            <a href="{{ route('pengembalian.admin.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Data Pengembalian
            </a>
        @else
            <a href="{{ route('pengembalian.pelanggan') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Pengembalian
            </a>
        @endif
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            {{-- INFORMASI PERANGKAT --}}
            <div class="admin-card card mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                        <h5 class="fw-bold mb-0">
                            <i class="fas fa-box-open text-success me-2"></i>Informasi Perangkat
                        </h5>
                        <span class="status-badge {{ $statusClass }}">{{ $statusLabel }}</span>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="info-card">
                                <small>Nomor Servis</small>
                                <div class="val">{{ $data->request_code ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-card">
                                <small>Nomor Pengembalian</small>
                                <div class="val">RB-{{ str_pad($data->id ?? 0, 6, '0', STR_PAD_LEFT) }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-card">
                                <small>Nama Pelanggan</small>
                                <div class="val">{{ $data->customer_name ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-card">
                                <small>Nomor Telepon</small>
                                <div class="val">{{ $data->contact_number ?? $data->customer_phone ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-card">
                                <small>Jenis Perangkat</small>
                                <div class="val">{{ ucfirst(str_replace('_',' ', $data->device_category ?? '-')) }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-card">
                                <small>Merek / Model</small>
                                <div class="val">{{ $data->device_brand ?? '-' }} {{ $data->device_model ?? '' }}</div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="info-card">
                                <small>Alamat Tujuan</small>
                                <div class="val">{{ $data->address ?? $data->customer_address ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-card">
                                <small>Metode Pengembalian</small>
                                <div class="val">
                                    @if($isKurir)
                                        Kurir Eksternal
                                    @elseif($data->method === 'di_toko')
                                        Ambil di Toko
                                    @else
                                        -
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-card">
                                <small>Nama Penerima</small>
                                <div class="val">{{ $data->recipient_name ?? '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- PELANGGAN: PILIH METODE / PETA --}}
            @if(!$isAdmin && $bisaPilihMetode)
                <div class="admin-card card mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Pilih Metode Pengembalian</h5>

                        @if(!$isLunas)
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Tagihan servis belum lunas. Sementara hanya tersedia opsi <strong>Ambil Sendiri di Toko</strong>.
                            </div>
                        @endif

                        <form action="{{ route('pengembalian.metode.simpan', $serviceRequestId) }}"
                              method="POST"
                              class="form-metode"
                              data-service-id="{{ $serviceRequestId }}">
                            @csrf

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="equipment-option">
                                        <input type="radio" name="metode_pengembalian"
                                               value="di_toko" required>
                                        <div>
                                            <strong><i class="fas fa-store me-2 text-success"></i>Ambil Sendiri di Toko</strong>
                                            <div class="small text-muted mt-1">Pelanggan mengambil langsung di toko.</div>
                                        </div>
                                    </label>
                                </div>
                                <div class="col-md-6">
                                    <label class="equipment-option {{ $isLunas ? '' : 'disabled' }}">
                                        <input type="radio" name="metode_pengembalian"
                                               value="kurir_eksternal"
                                               {{ $isLunas ? '' : 'disabled' }} required>
                                        <div>
                                            <strong><i class="fas fa-truck me-2 text-info"></i>Kurir Eksternal</strong>
                                            <div class="small text-muted mt-1">
                                                @if($isLunas)
                                                    Dikirim melalui kurir (biaya ditetapkan admin).
                                                @else
                                                    Lunasi tagihan terlebih dahulu.
                                                @endif
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <div class="pickup-section d-none" id="kurirSection-{{ $serviceRequestId }}">
                                <h6 class="fw-bold mb-3">
                                    <i class="fas fa-map-marked-alt text-success me-1"></i>
                                    Tentukan Lokasi Tujuan Pengiriman
                                </h6>

                                <div class="map-search-row">
                                    <div id="pacContainer-{{ $serviceRequestId }}"></div>
                                </div>

                                <div id="pickupMap-{{ $serviceRequestId }}" class="map-container"></div>

                                <div class="map-accuracy-box">
                                    Klik peta atau pilih hasil pencarian untuk mendapatkan titik yang lebih akurat.
                                </div>

                                <div class="map-coords-info" id="mapCoords-{{ $serviceRequestId }}">
                                    Koordinat terpilih: -
                                </div>

                                <input type="hidden" name="latitude" id="latitude-{{ $serviceRequestId }}" value="{{ old('latitude', $data->latitude ?? '') }}">
                                <input type="hidden" name="longitude" id="longitude-{{ $serviceRequestId }}" value="{{ old('longitude', $data->longitude ?? '') }}">
                                <input type="hidden" name="kelurahan" id="kelurahan-{{ $serviceRequestId }}" value="{{ old('kelurahan', $data->kelurahan ?? '') }}">
                                <input type="hidden" name="kecamatan" id="kecamatan-{{ $serviceRequestId }}" value="{{ old('kecamatan', $data->kecamatan ?? '') }}">
                                <input type="hidden" name="kota" id="kota-{{ $serviceRequestId }}" value="{{ old('kota', $data->kota ?? '') }}">
                                <input type="hidden" name="provinsi" id="provinsi-{{ $serviceRequestId }}" value="{{ old('provinsi', $data->provinsi ?? '') }}">
                                <input type="hidden" name="kode_pos" id="kode_pos-{{ $serviceRequestId }}" value="{{ old('kode_pos', $data->kode_pos ?? '') }}">

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Alamat Tujuan (Otomatis dari Peta)</label>
                                    <textarea name="alamat_tujuan"
                                              id="alamat_tujuan-{{ $serviceRequestId }}"
                                              class="form-control"
                                              rows="2"
                                              placeholder="Klik titik di peta atau cari alamat...">{{ old('alamat_tujuan', $data->return_address ?? '') }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1 flex-wrap gap-2">
                                        <label class="form-label fw-semibold mb-0">Detail Alamat Tambahan / Patokan</label>
                                        <button type="button"
                                                class="btn btn-sm btn-outline-secondary btn-use-customer"
                                                data-target="patokan-{{ $serviceRequestId }}"
                                                data-alamat="{{ $data->customer_address ?? '' }}">
                                            <i class="fas fa-user-check me-1"></i> Gunakan Alamat Pelanggan
                                        </button>
                                    </div>
                                    <textarea name="patokan"
                                              id="patokan-{{ $serviceRequestId }}"
                                              class="form-control"
                                              rows="2"
                                              placeholder="Contoh: Pagar hitam, rumah sebelah warung...">{{ old('patokan', $data->patokan ?? '') }}</textarea>
                                </div>

                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <label class="form-label">Nama Penerima</label>
                                        <input type="text" name="nama_penerima" class="form-control"
                                               value="{{ old('nama_penerima', $data->recipient_name ?? $data->customer_name) }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Nomor Telepon Penerima</label>
                                        <input type="text" name="nomor_telepon" class="form-control"
                                               value="{{ old('nomor_telepon', $data->contact_number ?? $data->customer_phone) }}">
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-return mt-3">
                                <i class="fas fa-save me-1"></i> Simpan Metode
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            {{-- PERSETUJUAN & PEMBAYARAN KURIR --}}
            @if($isKurir)
                <div class="admin-card card mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">
                            <i class="fas fa-file-invoice-dollar text-success me-2"></i>
                            Persetujuan & Pembayaran Kurir
                        </h5>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <div class="info-card">
                                    <small>Biaya Kurir</small>
                                    <div class="val text-success fs-5">Rp {{ number_format($fee, 0, ',', '.') }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-card">
                                    <small>Persetujuan Pelanggan</small>
                                    <div class="val">
                                        @if($approved === null)
                                            <span class="badge bg-warning text-dark">Belum Diputuskan</span>
                                        @elseif((int)$approved === 1)
                                            <span class="badge bg-success">Disetujui</span>
                                        @else
                                            <span class="badge bg-danger">Ditolak</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-card">
                                    <small>Metode Pembayaran</small>
                                    <div class="val">
                                        @if($data->payment_method_kurir === 'transfer_bank')
                                            Transfer Bank
                                        @else
                                            {{ $data->payment_method_kurir ?? '-' }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-card">
                                    <small>Tanggal Pembayaran</small>
                                    <div class="val">
                                        {{ $data->paid_at_kurir ? \Carbon\Carbon::parse($data->paid_at_kurir)->format('d-m-Y H:i') : '-' }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-card">
                                    <small>Status Verifikasi Admin</small>
                                    <div class="val">
                                        @if($verified)
                                            <span class="badge bg-success">Terverifikasi</span>
                                            <small class="text-muted d-block mt-1">
                                                {{ $data->admin_verified_at ? \Carbon\Carbon::parse($data->admin_verified_at)->format('d-m-Y H:i') : '' }}
                                            </small>
                                        @else
                                            <span class="badge bg-secondary">Belum Diverifikasi</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-card">
                                    <small>Status Pengembalian</small>
                                    <div class="val">{{ $statusLabel }}</div>
                                </div>
                            </div>
                        </div>

                        @if($hasBukti)
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Bukti Pembayaran Kurir</label>
                                <div>
                                    <img src="{{ Storage::url($data->bukti_pembayaran_kurir) }}"
                                         alt="Bukti Pembayaran"
                                         class="bukti-preview"
                                         onclick="zoomBukti(this.src)">
                                </div>
                                <small class="text-muted">Klik gambar untuk memperbesar.</small>
                            </div>

                            @if($isAdmin)
                                @if(!$verified && (int)$approved === 1)
                                    <div class="d-flex gap-2 flex-wrap">
                                        <form action="{{ route('pengembalian.admin.verifikasi-kurir', $scheduleId) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-verify py-2 px-3">
                                                <i class="fas fa-check-double me-1"></i> Verifikasi Pembayaran & Kirim
                                            </button>
                                        </form>

                                        <button type="button" class="btn btn-tolak py-2 px-3"
                                                data-bs-toggle="modal" data-bs-target="#modalTolak">
                                            <i class="fas fa-times-circle me-1"></i> Tolak Pembayaran
                                        </button>
                                    </div>

                                    <div class="modal fade" id="modalTolak" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form action="{{ route('pengembalian.admin.tolak-pembayaran', $scheduleId) }}" method="POST">
                                                    @csrf
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Tolak Pembayaran Kurir</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <label class="form-label fw-semibold">Alasan Penolakan <span class="text-danger">*</span></label>
                                                        <textarea name="alasan_penolakan" class="form-control" rows="3" required placeholder="Contoh: Bukti transfer tidak jelas"></textarea>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-danger">Tolak Pembayaran</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @elseif($verified)
                                    <div class="alert alert-success mb-0">
                                        <i class="fas fa-check-circle me-2"></i>
                                        Pembayaran kurir sudah diverifikasi. Status pengembalian: <strong>{{ $statusLabel }}</strong>.
                                    </div>
                                @endif
                            @endif
                        @else
                            <div class="alert alert-warning mb-0">
                                <i class="fas fa-hourglass-half me-2"></i>
                                Pelanggan belum mengunggah bukti pembayaran kurir.
                            </div>
                        @endif

                        {{-- PELANGGAN: TOMBOL PERSETUJUAN & FORM PEMBAYARAN --}}
                        @if(!$isAdmin)
                            {{-- Tampilkan persetujuan selama biaya > 0, belum diputuskan, belum dikirim --}}
                            @if($fee > 0 && $approved === null && !in_array($status, ['dalam_proses', 'berhasil']))
                                <div class="alert alert-info mt-3">
                                    Admin mengajukan biaya kurir sebesar
                                    <strong>Rp {{ number_format($fee, 0, ',', '.') }}</strong>.
                                    Silakan setujui atau tolak.
                                </div>
                                <div class="d-flex gap-2 flex-wrap">
                                    <form action="{{ route('pengembalian.keputusan-biaya', $scheduleId) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="keputusan" value="setuju">
                                        <button class="btn btn-success">
                                            <i class="fas fa-check-circle me-1"></i> Setujui Biaya
                                        </button>
                                    </form>
                                    <form action="{{ route('pengembalian.keputusan-biaya', $scheduleId) }}" method="POST" class="d-flex gap-2 align-items-end">
                                        @csrf
                                        <input type="hidden" name="keputusan" value="tolak">
                                        <div>
                                            <input type="text" name="alasan_penolakan" class="form-control" placeholder="Alasan menolak..." required>
                                        </div>
                                        <button class="btn btn-danger">
                                            <i class="fas fa-times-circle me-1"></i> Tolak Biaya
                                        </button>
                                    </form>
                                </div>
                            @endif

                            {{-- Form pembayaran muncul setelah pelanggan setuju --}}
                            @if((int)$approved === 1 && !$hasBukti && !in_array($status, ['dalam_proses', 'berhasil']))
                                <div class="payment-box mt-3">
                                    <h6 class="fw-bold mb-3">Pembayaran Biaya Kurir</h6>
                                    <div class="mb-2">
                                        Jumlah: <strong class="text-success fs-5">Rp {{ number_format($fee, 0, ',', '.') }}</strong>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Transfer ke Rekening:</label>
                                        <div class="rekening-box">
                                            <span>BRI 1234-5678-9012-3456</span>
                                            <small class="text-muted fw-normal">a.n. SIMSERVIKOM</small>
                                        </div>
                                    </div>
                                    <form action="{{ route('pengembalian.pelanggan.bayar-kurir', $scheduleId) }}"
                                          method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="payment_method_kurir" value="transfer_bank">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Upload Bukti Pembayaran</label>
                                            <input type="file" name="bukti_pembayaran_kurir" class="form-control" accept="image/*" required>
                                            <small class="text-muted">Format JPG/PNG, maks 2MB.</small>
                                        </div>
                                        <button type="submit" class="btn btn-return">
                                            <i class="fas fa-paper-plane me-1"></i> Kirim Pembayaran
                                        </button>
                                    </form>
                                </div>
                            @endif

                            @if((int)$approved === 0)
                                <div class="alert alert-danger mt-3 mb-0">
                                    <i class="fas fa-times-circle me-2"></i>
                                    Anda menolak biaya kurir. Silakan pilih ulang metode pengembalian.
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
            @endif
        </div>

        {{-- FORM ADMIN --}}
        @if($isAdmin)
        <div class="col-lg-4">
            <div class="admin-card card">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">
                        <i class="fas fa-edit text-success me-2"></i>Ubah Status & Biaya
                    </h5>

                    <form action="{{ route('pengembalian.admin.update', $scheduleId) }}" method="POST" id="formAdmin">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Kurir</label>
                            <input type="text" name="courier_name" class="form-control"
                                   value="{{ old('courier_name', $data->courier_name ?? 'JNE') }}"
                                   {{ $isKurir ? '' : 'disabled' }}>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Layanan Kurir</label>
                            <input type="text" name="courier_service" class="form-control"
                                   value="{{ old('courier_service', $data->courier_service ?? 'REGULER') }}"
                                   {{ $isKurir ? '' : 'disabled' }}>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Biaya Pengiriman (Rp)</label>
                            <input type="text" inputmode="numeric" name="courier_fee" id="courier_fee"
                                   class="form-control"
                                   value="{{ old('courier_fee', $fee) }}"
                                   {{ $isKurir ? '' : 'disabled' }}>
                            <small class="text-muted">Ketik angka tanpa titik, contoh: 20000.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Status Pengembalian</label>
                            <select name="schedule_status" class="form-select">
                                @foreach([
                                    'menunggu' => 'Menunggu',
                                    'dikonfirmasi' => 'Dikonfirmasi Admin',
                                    'dalam_proses' => 'Sedang Dikirim',
                                    'berhasil' => 'Selesai',
                                    'gagal' => 'Gagal',
                                    'dibatalkan' => 'Dibatalkan',
                                ] as $val => $label)
                                    <option value="{{ $val }}" {{ $status === $val ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Catatan Admin</label>
                            <textarea name="catatan_admin" class="form-control" rows="3">{{ old('catatan_admin', $data->notes ?? '') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-save w-100 py-2">
                            <i class="fas fa-save me-1"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<div class="modal fade" id="zoomModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body p-0 text-center">
                <img id="zoomImg" src="" class="img-fluid rounded shadow"
                     style="max-height: 90vh; object-fit: contain;">
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function zoomBukti(src) {
    document.getElementById('zoomImg').src = src;
    new bootstrap.Modal(document.getElementById('zoomModal')).show();
}

(function () {
    // Format ribuan biaya admin
    const feeInput = document.getElementById('courier_fee');
    if (feeInput) {
        function parseRupiah(val) {
            const bersih = String(val || '').replace(/[^0-9]/g, '');
            return parseInt(bersih, 10) || 0;
        }
        function formatRupiah(val) {
            const angka = parseRupiah(val);
            return angka ? angka.toLocaleString('id-ID') : '0';
        }

        feeInput.value = formatRupiah(feeInput.value);
        feeInput.addEventListener('input', function () {
            feeInput.value = formatRupiah(feeInput.value);
        });

        const formAdmin = document.getElementById('formAdmin');
        if (formAdmin) {
            formAdmin.addEventListener('submit', function () {
                feeInput.value = parseRupiah(feeInput.value);
            });
        }
    }

    // Peta untuk pelanggan
    const mapInstances = {};
    function parseLat(v) { const n = parseFloat(v); return isFinite(n) ? n : -6.200000; }
    function parseLng(v) { const n = parseFloat(v); return isFinite(n) ? n : 106.816666; }

    function initMapForForm(form) {
        const id = form.dataset.serviceId;
        if (mapInstances[id]) return mapInstances[id];

        const mapDiv = document.getElementById('pickupMap-' + id);
        const pacContainer = document.getElementById('pacContainer-' + id);
        const latInput = document.getElementById('latitude-' + id);
        const lngInput = document.getElementById('longitude-' + id);
        const alamatTextarea = document.getElementById('alamat_tujuan-' + id);
        const coordsInfo = document.getElementById('mapCoords-' + id);

        if (!mapDiv || !pacContainer) return null;
        if (typeof google === 'undefined' || !google.maps) return null;

        let map, marker, geocoder, geocodeTimeout;

        const startPos = { lat: parseLat(latInput?.value), lng: parseLng(lngInput?.value) };

        map = new google.maps.Map(mapDiv, {
            center: startPos, zoom: 15, mapTypeId: 'roadmap',
            mapTypeControl: true, streetViewControl: true, fullscreenControl: true,
            zoomControl: true, gestureHandling: 'greedy'
        });

        marker = new google.maps.Marker({
            position: startPos, map: map, title: 'Lokasi Tujuan', draggable: true
        });

        geocoder = new google.maps.Geocoder();

        google.maps.event.addListener(map, 'click', function (e) {
            if (e.latLng) { marker.setPosition(e.latLng); updateCoordsAndAddress(e.latLng); }
        });

        google.maps.event.addListener(marker, 'dragend', function () {
            const loc = marker.getPosition(); if (loc) updateCoordsAndAddress(loc);
        });

        if (google.maps.places && google.maps.places.PlaceAutocompleteElement) {
            const placeAutocomplete = new google.maps.places.PlaceAutocompleteElement();
            placeAutocomplete.style.width = '100%';
            pacContainer.appendChild(placeAutocomplete);

            placeAutocomplete.addEventListener('gmp-select', async (event) => {
                const place = event.placePrediction.toPlace();
                await place.fetchFields({ fields: ['location','formattedAddress','addressComponents','displayName'] });
                if (!place.location) return;

                map.panTo(place.location); map.setZoom(17);
                marker.setPosition(place.location);
                latInput.value = place.location.lat(); lngInput.value = place.location.lng();

                if (coordsInfo) {
                    coordsInfo.textContent = 'Koordinat terpilih: ' +
                        place.location.lat().toFixed(6) + ', ' + place.location.lng().toFixed(6);
                }
                const nama = place.displayName?.text ? place.displayName.text + ', ' : '';
                alamatTextarea.value = (nama + (place.formattedAddress || '')).trim();

                if (place.addressComponents && place.addressComponents.length) {
                    fillRegionComponents(id, place.addressComponents);
                } else {
                    reverseGeocodeNominatim(id, place.location.lat(), place.location.lng());
                }
            });
        }

        function updateCoordsAndAddress(latLng) {
            const lat = typeof latLng.lat === 'function' ? latLng.lat() : latLng.lat;
            const lng = typeof latLng.lng === 'function' ? latLng.lng() : latLng.lng;
            latInput.value = lat; lngInput.value = lng;
            if (coordsInfo) coordsInfo.textContent = 'Koordinat terpilih: ' + Number(lat).toFixed(6) + ', ' + Number(lng).toFixed(6);
            alamatTextarea.value = 'Mencari alamat...';
            clearTimeout(geocodeTimeout);
            geocodeTimeout = setTimeout(function () {
                geocoder.geocode({ location: latLng }, function (results, status) {
                    if (status === 'OK' && results && results[0]) {
                        setAlamatFromGeocode(id, results[0]);
                    } else {
                        reverseGeocodeNominatim(id, lat, lng);
                    }
                });
            }, 350);
        }

        mapInstances[id] = { map, marker, geocoder };
        return mapInstances[id];
    }

    function setAlamatFromGeocode(id, res) {
        const alamatTextarea = document.getElementById('alamat_tujuan-' + id);
        let namaJalan = '';
        (res.address_components || []).forEach(function (c) {
            if ((c.types || []).includes('route')) namaJalan = c.long_name;
        });
        let alamatLengkap = res.formatted_address || '';
        if (namaJalan && alamatLengkap && !alamatLengkap.toLowerCase().includes(namaJalan.toLowerCase())) {
            alamatLengkap = namaJalan + ', ' + alamatLengkap;
        }
        if (alamatLengkap) alamatTextarea.value = alamatLengkap;
        fillRegionComponents(id, res.address_components || []);
    }

    function reverseGeocodeNominatim(id, lat, lng) {
        const alamatTextarea = document.getElementById('alamat_tujuan-' + id);
        const url = `{{ url('/api/reverse-geocode') }}?lat=${encodeURIComponent(lat)}&lon=${encodeURIComponent(lng)}`;
        fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
        .then(res => res.json())
        .then(data => {
            if (data && data.display_name) {
                const a = data.address || {};
                let bagian = [];
                const road = a.road || a.pedestrian || a.neighbourhood || '';
                if (road) bagian.push(road);
                const desa = a.village || a.suburb || a.neighbourhood || a.hamlet || '';
                if (desa && desa !== road) bagian.push(desa);
                const kec = a.city_district || a.district || a.county || '';
                if (kec) bagian.push(kec);
                const kota = a.city || a.town || a.municipality || a.county || '';
                if (kota && kota !== kec) bagian.push(kota);
                const prov = a.state || a.region || '';
                if (prov) bagian.push(prov);
                const pos = a.postcode || '';
                if (pos) bagian.push(pos);
                alamatTextarea.value = bagian.length ? bagian.join(', ') : data.display_name;

                if (a.village || a.suburb || a.neighbourhood) document.getElementById('kelurahan-' + id).value = a.village || a.suburb || a.neighbourhood;
                if (a.city_district || a.district || a.county) document.getElementById('kecamatan-' + id).value = a.city_district || a.district || a.county;
                if (a.city || a.town || a.municipality) document.getElementById('kota-' + id).value = a.city || a.town || a.municipality;
                if (a.state || a.region) document.getElementById('provinsi-' + id).value = a.state || a.region;
                if (a.postcode) document.getElementById('kode_pos-' + id).value = a.postcode;
            } else {
                alamatTextarea.value = 'Lokasi terpilih (' + Number(lat).toFixed(6) + ', ' + Number(lng).toFixed(6) + ')';
            }
        })
        .catch(() => {
            alamatTextarea.value = 'Lokasi terpilih (' + Number(lat).toFixed(6) + ', ' + Number(lng).toFixed(6) + ')';
        });
    }

    function fillRegionComponents(id, comp) {
        let kel = '', kec = '', kota = '', prov = '', pos = '';
        comp.forEach(function (c) {
            const types = c.types || [];
            const nama = c.longText || c.long_name || '';
            if (types.includes('administrative_area_level_4') || types.includes('sublocality_level_1')) kel = nama;
            if (types.includes('administrative_area_level_3')) kec = nama;
            if (types.includes('administrative_area_level_2') || types.includes('locality')) kota = nama;
            if (types.includes('administrative_area_level_1')) prov = nama;
            if (types.includes('postal_code')) pos = nama;
        });
        if (kel && document.getElementById('kelurahan-' + id)) document.getElementById('kelurahan-' + id).value = kel;
        if (kec && document.getElementById('kecamatan-' + id)) document.getElementById('kecamatan-' + id).value = kec;
        if (kota && document.getElementById('kota-' + id)) document.getElementById('kota-' + id).value = kota;
        if (prov && document.getElementById('provinsi-' + id)) document.getElementById('provinsi-' + id).value = prov;
        if (pos && document.getElementById('kode_pos-' + id)) document.getElementById('kode_pos-' + id).value = pos;
    }

    document.querySelectorAll('.form-metode').forEach(function (form) {
        const radios = form.querySelectorAll('input[name="metode_pengembalian"]');
        const kurirSection = document.getElementById('kurirSection-' + form.dataset.serviceId);

        function toggle() {
            const chosen = form.querySelector('input[name="metode_pengembalian"]:checked');
            const isKurir = chosen && chosen.value === 'kurir_eksternal';
            if (kurirSection) kurirSection.classList.toggle('d-none', !isKurir);

            if (isKurir) {
                const initFn = function () {
                    if (typeof google !== 'undefined' && google.maps) {
                        initMapForForm(form);
                        window.dispatchEvent(new Event('resize'));
                    }
                };
                if (typeof google !== 'undefined' && google.maps) {
                    initFn();
                } else {
                    const check = setInterval(function () {
                        if (typeof google !== 'undefined' && google.maps) {
                            clearInterval(check);
                            initFn();
                        }
                    }, 300);
                }
            }
        }

        radios.forEach(r => r.addEventListener('change', toggle));
        toggle();
    });

    document.querySelectorAll('.btn-use-customer').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = btn.dataset.target;
            const alamat = btn.dataset.alamat || '';
            const target = document.getElementById(targetId);
            if (target) {
                target.value = alamat;
                target.focus();
            }
        });
    });

    function loadGoogleMaps() {
        if (window.__gmapsReturnLoaded) return;
        window.__gmapsReturnLoaded = true;

        const apiKey = @json(config('services.google_maps.api_key'));
        const script = document.createElement('script');
        script.src = `https://maps.googleapis.com/maps/api/js?key=${apiKey}&libraries=places,geocoding&loading=async&v=weekly`;
        script.async = true;
        script.defer = true;
        script.onload = function () {
            document.querySelectorAll('.form-metode').forEach(function (form) {
                const chosen = form.querySelector('input[name="metode_pengembalian"]:checked');
                if (chosen && chosen.value === 'kurir_eksternal') {
                    initMapForForm(form);
                }
            });
        };
        document.head.appendChild(script);
    }

    loadGoogleMaps();
})();
</script>
@endpush