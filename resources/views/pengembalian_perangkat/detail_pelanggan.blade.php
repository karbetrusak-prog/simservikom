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
        .info-box {
            background: #f8fafc;
            border-radius: 12px;
            padding: 12px 14px;
            height: 100%;
        }
        .info-label {
            color: #64748b;
            font-size: 12px;
            margin-bottom: 2px;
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
        }
        .payment-box {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 14px;
            padding: 18px;
        }
        .rekening-box {
            background: #fff;
            border: 1px dashed #07845e;
            border-radius: 10px;
            padding: 12px 14px;
            font-family: monospace;
            font-size: 16px;
            font-weight: 700;
            color: #05634d;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .map-container {
            width: 100%;
            height: 360px;
            border-radius: 14px;
            border: 1px solid #e2ebe5;
            background: #e5e3df;
            margin-bottom: 8px;
            position: relative;
            overflow: hidden;
            cursor: crosshair;
        }
        .map-accuracy-box {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 12px;
            color: #14532d;
            margin-bottom: 12px;
        }
        .map-coords-info {
            font-size: 11.5px;
            color: #6b7280;
            margin-top: -4px;
            margin-bottom: 12px;
        }
        .map-search-row {
            display: flex;
            gap: 8px;
            margin-bottom: 10px;
            align-items: center;
        }
        #pacContainer {
            flex: 1;
            width: 100%;
        }
        #pacContainer place-autocomplete-element,
        #pacContainer .place-autocomplete-element {
            width: 100%;
            display: block;
            --gmp-input-border-radius: 12px;
            --gmp-input-height: 46px;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
        .equipment-option {
            display: flex;
            align-items: center;
            min-height: 54px;
            height: 100%;
            padding: 14px 16px;
            border: 1.5px solid #e2ebe5;
            border-radius: 13px;
            background: #fff;
            color: #33443a;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            transition: border-color .2s ease, background-color .2s ease, box-shadow .2s ease;
        }
        .equipment-option input {
            appearance: none;
            -webkit-appearance: none;
            flex: 0 0 auto;
            width: 21px;
            height: 21px;
            margin: 0 12px 0 0;
            border: 2px solid #c4d3c9;
            border-radius: 50%;
            background-color: #fff;
            cursor: pointer;
        }
        .equipment-option input[type="radio"]:checked {
            border-color: #07845e;
            background-color: #07845e;
            box-shadow: inset 0 0 0 4px #fff;
        }
        .equipment-option:has(input:checked) {
            border-color: #07845e;
            background: #e9f7ef;
            color: #0f5a37;
            box-shadow: 0 0 0 3px rgba(7,132,94,.1);
        }
        .equipment-option.disabled {
            opacity: .55;
            cursor: not-allowed;
        }
        @media (max-width: 768px) {
            .return-header { padding: 16px; }
            .rekening-box { font-size: 14px; }
            .map-container { height: 280px; }
        }
    </style>

    @php
        $scheduleId = $data->schedule_id ?? null;
        $isKurir = ($data->method ?? '') === 'kurir_eksternal';
        $approved = $data->customer_approved_fee;
        $hasBukti = !empty($data->bukti_pembayaran_kurir);
        $status = $data->schedule_status ?? 'menunggu';
        $fee = (int) ($data->courier_fee ?? 0);
        $isLunas = ($data->invoice_status ?? '') === 'lunas';
        $verified = (int) ($data->admin_verified_kurir ?? 0) === 1;

        $sedangDikirim = in_array($status, ['dalam_proses', 'berhasil']);
        $belumAdaBiaya = ($status === 'menunggu' && $approved === null && $fee === 0);
        $ditolakAtauBatal = ((int)$approved === 0 || $status === 'dibatalkan');

        // Form pilih metode hanya tampil jika BELUM ada jadwal atau BELUM ada biaya / benar-benar ditolak
        $bisaPilihMetode = !$scheduleId
            || (!$sedangDikirim && $belumAdaBiaya)
            || (!$sedangDikirim && $ditolakAtauBatal && $approved === 0);

        $bisaPilihUlang = $scheduleId && !$sedangDikirim && $ditolakAtauBatal;

        // Bersihkan alamat duplikat
        $alamatMentah = $data->customer_address ?? '';
        $bagianAlamat = array_filter(array_map('trim', preg_split('/[,]+/', $alamatMentah)));
        $alamatUnik = [];
        foreach ($bagianAlamat as $b) {
            if (!in_array(strtolower($b), array_map('strtolower', $alamatUnik))) {
                $alamatUnik[] = $b;
            }
        }
        $alamatPelanggan = implode(', ', $alamatUnik);
    @endphp

    <div class="return-header mb-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-white text-success rounded-3 p-3">
                    <i class="fas fa-box-open fa-2x"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-1">{{ $data->request_code }}</h3>
                    <p class="mb-0">
                        {{ ucfirst(str_replace('_',' ', $data->device_category ?? '-')) }} &middot;
                        {{ $data->device_brand ?? '-' }} {{ $data->device_model ?? '' }}
                    </p>
                </div>
            </div>
            <a href="{{ route('pengembalian.pelanggan') }}" class="btn btn-light">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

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

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card return-card mb-4">
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="info-box">
                                <div class="info-label">Nama Pelanggan</div>
                                <div class="info-value">{{ $data->customer_name }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box">
                                <div class="info-label">Nomor Telepon</div>
                                <div class="info-value">{{ $data->contact_number ?? $data->customer_phone ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="info-box">
                                <div class="info-label">Alamat Pelanggan</div>
                                <div class="info-value">{{ $alamatPelanggan ?: '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- FORM PILIH METODE: hanya jika belum ada jadwal atau belum ada biaya --}}
            @if($bisaPilihMetode)
                <div class="card return-card mb-4">
                    <div class="card-body p-4">
                        @if($bisaPilihUlang)
                            <div class="alert alert-warning">
                                <i class="fas fa-info-circle me-2"></i>
                                Sebelumnya Anda menolak biaya kurir. Silakan pilih ulang metode pengembalian.
                            </div>
                        @endif

                        @if(!$isLunas)
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Tagihan belum lunas.</strong> Sementara hanya tersedia opsi <strong>Ambil Sendiri di Toko</strong>.
                            </div>
                        @endif

                        <h5 class="fw-bold mb-3">Pilih Metode Pengembalian</h5>

                        <form action="{{ route('pengembalian.metode.simpan', $data->service_request_id) }}"
                              method="POST"
                              class="form-metode"
                              data-service-id="{{ $data->service_request_id }}"
                              data-alamat-pelanggan="{{ $alamatPelanggan }}">
                            @csrf

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="equipment-option">
                                        <input type="radio" name="metode_pengembalian"
                                               value="di_toko"
                                               {{ old('metode_pengembalian', $data->method ?? '') == 'di_toko' ? 'checked' : '' }}
                                               required>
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
                                               {{ old('metode_pengembalian', $data->method ?? '') == 'kurir_eksternal' ? 'checked' : '' }}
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

                            <div class="pickup-section d-none" id="kurirSection-{{ $data->service_request_id }}">
                                <h6 class="fw-bold mb-3">
                                    <i class="fas fa-map-marked-alt text-success me-1"></i>
                                    Tentukan Lokasi Tujuan Pengiriman
                                </h6>

                                <div class="map-search-row">
                                    <div id="pacContainer-{{ $data->service_request_id }}"></div>
                                </div>

                                <div id="pickupMap-{{ $data->service_request_id }}" class="map-container"></div>

                                <div class="map-accuracy-box">
                                    Klik peta atau pilih hasil pencarian untuk mendapatkan titik yang lebih akurat.
                                </div>

                                <div class="map-coords-info" id="mapCoords-{{ $data->service_request_id }}">
                                    Koordinat terpilih: -
                                </div>

                                <input type="hidden" name="latitude" id="latitude-{{ $data->service_request_id }}" value="{{ old('latitude', $data->latitude ?? '') }}">
                                <input type="hidden" name="longitude" id="longitude-{{ $data->service_request_id }}" value="{{ old('longitude', $data->longitude ?? '') }}">
                                <input type="hidden" name="kelurahan" id="kelurahan-{{ $data->service_request_id }}" value="{{ old('kelurahan', $data->kelurahan ?? '') }}">
                                <input type="hidden" name="kecamatan" id="kecamatan-{{ $data->service_request_id }}" value="{{ old('kecamatan', $data->kecamatan ?? '') }}">
                                <input type="hidden" name="kota" id="kota-{{ $data->service_request_id }}" value="{{ old('kota', $data->kota ?? '') }}">
                                <input type="hidden" name="provinsi" id="provinsi-{{ $data->service_request_id }}" value="{{ old('provinsi', $data->provinsi ?? '') }}">
                                <input type="hidden" name="kode_pos" id="kode_pos-{{ $data->service_request_id }}" value="{{ old('kode_pos', $data->kode_pos ?? '') }}">

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Alamat Tujuan (Otomatis dari Peta)</label>
                                    <textarea name="alamat_tujuan"
                                              id="alamat_tujuan-{{ $data->service_request_id }}"
                                              class="form-control"
                                              rows="2"
                                              placeholder="Klik titik di peta atau cari alamat...">{{ old('alamat_tujuan', $data->return_address ?? '') }}</textarea>
                                    <small class="text-muted">Terisi otomatis setelah Anda memilih titik lokasi di peta. Bisa diedit manual.</small>
                                </div>

                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1 flex-wrap gap-2">
                                        <label class="form-label fw-semibold mb-0">
                                            Detail Alamat Tambahan / Patokan
                                            <span class="badge bg-light text-dark border">Opsional</span>
                                        </label>
                                        <button type="button"
                                                class="btn btn-sm btn-outline-secondary btn-use-customer"
                                                data-target="patokan-{{ $data->service_request_id }}"
                                                data-alamat="{{ $alamatPelanggan }}">
                                            <i class="fas fa-user-check me-1"></i> Gunakan Alamat Pelanggan
                                        </button>
                                    </div>
                                    <textarea name="patokan"
                                              id="patokan-{{ $data->service_request_id }}"
                                              class="form-control"
                                              rows="2"
                                              placeholder="Contoh: Pagar hitam, rumah sebelah warung, RT 02/RW 05, lantai 2, dll.">{{ old('patokan', $data->patokan ?? '') }}</textarea>
                                    <small class="text-muted">Isi jika titik pada peta kurang akurat, atau klik tombol "Gunakan Alamat Pelanggan".</small>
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

            {{-- PERSETUJUAN BIAYA & PEMBAYARAN --}}
            @if($scheduleId && $isKurir && !$bisaPilihMetode)
                <div class="card return-card mb-4">
                    <div class="card-body p-4">
                        <p class="mb-2"><strong>Metode:</strong> Kurir Eksternal</p>
                        <p class="mb-2"><strong>Alamat Tujuan:</strong> {{ $data->return_address ?? '-' }}</p>
                        @if(!empty($data->patokan))
                            <p class="mb-2"><strong>Patokan:</strong> {{ $data->patokan }}</p>
                        @endif
                        <p class="mb-2"><strong>Biaya Kurir:</strong> Rp {{ number_format($fee, 0, ',', '.') }}</p>

                        {{-- TOMBOL SETUJU / TOLAK BIAYA --}}
                        @if($fee > 0 && $approved === null && !$sedangDikirim)
                            <div class="alert alert-info">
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

                        {{-- FORM PEMBAYARAN --}}
                        @if((int)$approved === 1 && !$hasBukti && !$sedangDikirim)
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

                        @if($hasBukti && !$verified)
                            <div class="alert alert-info mt-3 mb-0">
                                <i class="fas fa-hourglass-half me-2"></i>
                                Pembayaran sudah dikirim. Menunggu verifikasi admin.
                            </div>
                        @endif

                        @if($hasBukti && $verified)
                            <div class="alert alert-success mt-3 mb-0">
                                <i class="fas fa-check-double me-2"></i>
                                Pembayaran kurir sudah diverifikasi admin. Status:
                                <strong>{{ ucfirst(str_replace('_',' ', $status)) }}</strong>.
                            </div>
                        @endif

                        @if((int)$approved === 0)
                            <div class="alert alert-danger mt-3 mb-0">
                                <i class="fas fa-times-circle me-2"></i>
                                Anda menolak biaya kurir. Silakan pilih ulang metode pengembalian.
                            </div>
                        @endif

                        @if($data->schedule_notes && str_contains($data->schedule_notes, 'Pembayaran ditolak admin'))
                            <div class="alert alert-danger mt-3 mb-0">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                {{ $data->schedule_notes }}
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        {{-- SIDEBAR RINGKASAN --}}
        <div class="col-lg-4">
            <div class="card return-card">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">Ringkasan Pengembalian</h6>
                    <div class="mb-2"><strong>Status:</strong> {{ ucfirst(str_replace('_',' ', $status)) }}</div>
                    <div class="mb-2"><strong>Metode:</strong>
                        @if($isKurir)
                            Kurir Eksternal
                        @elseif($data->method === 'di_toko')
                            Ambil di Toko
                        @else
                            Belum dipilih
                        @endif
                    </div>
                    <div class="mb-2"><strong>Biaya Kurir:</strong> Rp {{ number_format($fee, 0, ',', '.') }}</div>
                    <div class="mb-2"><strong>Persetujuan:</strong>
                        @if($approved === null)
                            Belum diputuskan
                        @elseif((int)$approved === 1)
                            Disetujui
                        @else
                            Ditolak
                        @endif
                    </div>
                    <div class="mb-2"><strong>Verifikasi:</strong>
                        {{ $verified ? 'Terverifikasi' : 'Belum diverifikasi' }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const mapInstances = {};

    function parseLat(v) {
        const n = parseFloat(v);
        return isFinite(n) ? n : -6.200000;
    }
    function parseLng(v) {
        const n = parseFloat(v);
        return isFinite(n) ? n : 106.816666;
    }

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

        const startPos = {
            lat: parseLat(latInput?.value),
            lng: parseLng(lngInput?.value)
        };

        map = new google.maps.Map(mapDiv, {
            center: startPos,
            zoom: 15,
            mapTypeId: 'roadmap',
            mapTypeControl: true,
            streetViewControl: true,
            fullscreenControl: true,
            zoomControl: true,
            gestureHandling: 'greedy'
        });

        marker = new google.maps.Marker({
            position: startPos,
            map: map,
            title: 'Lokasi Tujuan',
            draggable: true
        });

        geocoder = new google.maps.Geocoder();

        google.maps.event.addListener(map, 'click', function (e) {
            if (e.latLng) {
                marker.setPosition(e.latLng);
                updateCoordsAndAddress(e.latLng);
            }
        });

        google.maps.event.addListener(marker, 'dragend', function () {
            const loc = marker.getPosition();
            if (loc) updateCoordsAndAddress(loc);
        });

        if (google.maps.places && google.maps.places.PlaceAutocompleteElement) {
            const placeAutocomplete = new google.maps.places.PlaceAutocompleteElement();
            placeAutocomplete.style.width = '100%';
            pacContainer.appendChild(placeAutocomplete);

            placeAutocomplete.addEventListener('gmp-select', async (event) => {
                const place = event.placePrediction.toPlace();
                await place.fetchFields({
                    fields: ['location', 'formattedAddress', 'addressComponents', 'displayName']
                });
                if (!place.location) return;

                map.panTo(place.location);
                map.setZoom(17);
                marker.setPosition(place.location);
                latInput.value = place.location.lat();
                lngInput.value = place.location.lng();

                if (coordsInfo) {
                    coordsInfo.textContent = 'Koordinat terpilih: ' +
                        place.location.lat().toFixed(6) + ', ' +
                        place.location.lng().toFixed(6);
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

            latInput.value = lat;
            lngInput.value = lng;

            if (coordsInfo) {
                coordsInfo.textContent = 'Koordinat terpilih: ' +
                    Number(lat).toFixed(6) + ', ' + Number(lng).toFixed(6);
            }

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
            if ((c.types || []).includes('route')) {
                namaJalan = c.long_name;
            }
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

        fetch(url, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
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

                if (a.village || a.suburb || a.neighbourhood) {
                    document.getElementById('kelurahan-' + id).value = a.village || a.suburb || a.neighbourhood;
                }
                if (a.city_district || a.district || a.county) {
                    document.getElementById('kecamatan-' + id).value = a.city_district || a.district || a.county;
                }
                if (a.city || a.town || a.municipality) {
                    document.getElementById('kota-' + id).value = a.city || a.town || a.municipality;
                }
                if (a.state || a.region) {
                    document.getElementById('provinsi-' + id).value = a.state || a.region;
                }
                if (a.postcode) {
                    document.getElementById('kode_pos-' + id).value = a.postcode;
                }
            } else {
                alamatTextarea.value = 'Lokasi terpilih (' +
                    Number(lat).toFixed(6) + ', ' + Number(lng).toFixed(6) + ')';
            }
        })
        .catch(() => {
            alamatTextarea.value = 'Lokasi terpilih (' +
                Number(lat).toFixed(6) + ', ' + Number(lng).toFixed(6) + ')';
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