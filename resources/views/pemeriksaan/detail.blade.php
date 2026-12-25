@extends('layouts.app')

@section('content')

<style>
    .detail-wrapper {
        max-width: 1150px;
        margin: 0 auto;
        padding: 20px 15px 40px;
    }
    .detail-card {
        background: #ffffff;
        border: 1px solid #e2ebe5;
        border-radius: 14px;
        box-shadow: 0 4px 16px rgba(20, 70, 45, .05);
        margin-bottom: 20px;
        overflow: hidden;
    }
    .detail-card-header {
        background: #f0fdf4;
        border-bottom: 1px solid #dcfce7;
        padding: 14px 20px;
        font-weight: 700;
        color: #14532d;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 15px;
    }
    .detail-card-header i {
        color: #14804a;
        font-size: 18px;
    }
    .detail-card-body {
        padding: 20px;
    }
    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }
    .info-item {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 14px 16px;
    }
    .info-item.full-width {
        grid-column: 1 / -1;
    }
    .info-label {
        font-size: 11.5px;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: .4px;
        margin-bottom: 5px;
    }
    .info-value {
        font-size: 14px;
        font-weight: 600;
        color: #111827;
        word-break: break-word;
        white-space: pre-line;
    }
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #dbeafe;
        color: #1d4ed8;
        border-radius: 30px;
        padding: 6px 12px;
        font-size: 12px;
        font-weight: 700;
    }
    .status-badge.bg-lengkap {
        background: #dcfce7;
        color: #166534;
    }
    .status-badge.bg-belum {
        background: #fef3c7;
        color: #92400e;
    }
    .map-container {
        width: 100%;
        height: 360px;
        border-radius: 14px;
        border: 1px solid #d1e7da;
        overflow: hidden;
        margin-bottom: 12px;
        background: #e5e3df;
    }
    .btn-back {
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #374151;
        padding: 10px 18px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 13px;
        text-decoration: none;
        transition: .2s;
    }
    .btn-back:hover {
        background: #f3f4f6;
        color: #111827;
    }
    .table-riwayat th {
        background: #f0fdf4;
        color: #14532d;
        font-size: 12.5px;
        white-space: nowrap;
    }
    .table-riwayat td {
        font-size: 13px;
        vertical-align: middle;
    }
    @media (max-width: 768px) {
        .info-grid {
            grid-template-columns: 1fr;
        }
        .map-container {
            height: 280px;
        }
    }
</style>

<div class="container-fluid detail-wrapper">

    {{-- HEADER & TOMBOL KEMBALI --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item">
                        <a href="{{ route('pemeriksaan.index') }}">Daftar Permintaan Servis</a>
                    </li>
                    <li class="breadcrumb-item active">Detail Pengajuan</li>
                </ol>
            </nav>
            <h4 class="fw-bold text-success mb-0">
                <i class="bi bi-file-earmark-text me-1"></i>
                Detail Permintaan Servis
            </h4>
        </div>

        <a href="{{ route('pemeriksaan.index') }}" class="btn-back">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
        </a>
    </div>

    {{-- 1. DATA PELANGGAN & PENGAJUAN --}}
    <div class="detail-card">
        <div class="detail-card-header">
            <i class="bi bi-person-vcard"></i>
            Informasi Pelanggan & Pengajuan
        </div>
        <div class="detail-card-body">
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">No. Pengajuan</div>
                    <div class="info-value">{{ $pengajuan->request_code }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Status Saat Ini</div>
                    <div class="info-value">
                        <span class="status-badge">
                            {{ ucwords(str_replace('_', ' ', $pengajuan->request_status)) }}
                        </span>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Nama Pelanggan</div>
                    <div class="info-value">
                        {{ $catatan['nama_pelanggan'] ?? $pengajuan->nama_pelanggan ?? '-' }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Nomor Telepon</div>
                    <div class="info-value">
                        {{ $catatan['nomor_telepon'] ?? $pengajuan->no_telepon_pelanggan ?? '-' }}
                    </div>
                </div>

                <div class="info-item full-width">
                    <div class="info-label">Alamat Pelanggan</div>
                    <div class="info-value">
                        {{ $catatan['alamat'] ?? $pengajuan->alamat_pelanggan ?? '-' }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Tanggal Pengajuan</div>
                    <div class="info-value">
                        {{ $pengajuan->submitted_at
                            ? \Carbon\Carbon::parse($pengajuan->submitted_at)->format('d/m/Y H:i')
                            : '-' }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Jenis Layanan</div>
                    <div class="info-value">{{ $pengajuan->nama_layanan ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. DATA PERANGKAT --}}
    <div class="detail-card">
        <div class="detail-card-header">
            <i class="bi bi-laptop"></i>
            Informasi Perangkat & Keluhan
        </div>
        <div class="detail-card-body">
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Jenis Perangkat</div>
                    <div class="info-value">
                        {{ ucfirst(str_replace('_', ' ', $pengajuan->device_category ?? '-')) }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Merek Perangkat</div>
                    <div class="info-value">{{ $pengajuan->device_brand ?? '-' }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Tipe / Model</div>
                    <div class="info-value">{{ $pengajuan->device_model ?? '-' }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Kelengkapan</div>
                    <div class="info-value">
                        {{ !empty($catatan['kelengkapan']) ? implode(', ', $catatan['kelengkapan']) : '-' }}
                    </div>
                </div>

                <div class="info-item full-width">
                    <div class="info-label">Keluhan / Kerusakan</div>
                    <div class="info-value">{{ $pengajuan->customer_complaint ?? '-' }}</div>
                </div>

                @if(!empty($catatan['catatan_perangkat']))
                    <div class="info-item full-width">
                        <div class="info-label">Catatan Perangkat</div>
                        <div class="info-value">{{ $catatan['catatan_perangkat'] }}</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- 3. METODE PENYERAHAN & PETA READ-ONLY --}}
    <div class="detail-card">
        <div class="detail-card-header">
            <i class="bi bi-truck"></i>
            Metode Penyerahan Perangkat
        </div>
        <div class="detail-card-body">

            <div class="info-grid mb-3">
                <div class="info-item">
                    <div class="info-label">Metode Penyerahan</div>
                    <div class="info-value">
                        @if($pengajuan->request_method === 'jemput_perangkat')
                            Jemput Perangkat (Dijemput Toko)
                        @elseif($pengajuan->request_method === 'antar_ke_toko')
                            Antar Sendiri ke Toko
                        @else
                            {{ ucwords(str_replace('_', ' ', $pengajuan->request_method ?? '-')) }}
                        @endif
                    </div>
                </div>

                @if($pengajuan->request_method === 'jemput_perangkat' && $pickup)
                    <div class="info-item">
                        <div class="info-label">Jadwal Penjemputan</div>
                        <div class="info-value">
                            {{ $pickup->scheduled_at
                                ? \Carbon\Carbon::parse($pickup->scheduled_at)->format('d/m/Y H:i')
                                : '-' }}
                        </div>
                    </div>
                @endif
            </div>

            @if($pengajuan->request_method === 'jemput_perangkat')
                <div class="row g-3">
                    <div class="col-12">
                        <div class="info-item">
                            <div class="info-label">Alamat Penjemputan (Otomatis dari Peta)</div>
                            <div class="info-value">
                                {{ $pickup->address ?? $catatan['alamat_penjemputan'] ?? '-' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="info-item">
                            <div class="info-label">Detail Alamat Tambahan / Patokan</div>
                            <div class="info-value">
                                {{ $pickup->patokan ?? $catatan['patokan'] ?? '-' }}
                            </div>
                        </div>
                    </div>

                    @if($pickup && $pickup->latitude && $pickup->longitude)
                        <div class="col-12">
                            <div class="info-label mb-2">
                                Peta Lokasi Penjemputan (Hanya Dilihat)
                            </div>
                            <div class="map-container" id="detailMap"></div>
                            <small class="text-muted">
                                <i class="bi bi-info-circle me-1"></i>
                                Peta hanya dapat digeser dan di-zoom. Titik merah penjemputan bersifat tetap.
                            </small>
                        </div>
                    @else
                        <div class="col-12">
                            <div class="alert alert-warning mb-0">
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                Koordinat lokasi penjemputan tidak tersedia.
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>

    {{-- 4. HASIL PEMERIKSAAN KELENGKAPAN --}}
    @if($pemeriksaan)
        <div class="detail-card">
            <div class="detail-card-header">
                <i class="bi bi-clipboard2-check"></i>
                Hasil Pemeriksaan Kelengkapan
            </div>
            <div class="detail-card-body">
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Hasil Pemeriksaan</div>
                        <div class="info-value">
                            @if($pemeriksaan->inspection_result === 'lengkap')
                                <span class="status-badge bg-lengkap">
                                    <i class="bi bi-check-circle-fill"></i> Lengkap
                                </span>
                            @else
                                <span class="status-badge bg-belum">
                                    <i class="bi bi-exclamation-circle-fill"></i> Belum Lengkap
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="info-item full-width">
                        <div class="info-label">Catatan Pemeriksaan</div>
                        <div class="info-value">{{ $pemeriksaan->inspection_notes ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- 5. RIWAYAT PERUBAHAN STATUS --}}
    @if(isset($riwayatStatus) && $riwayatStatus->isNotEmpty())
        <div class="detail-card">
            <div class="detail-card-header">
                <i class="bi bi-clock-history"></i>
                Riwayat Perubahan Status
            </div>
            <div class="detail-card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-riwayat mb-0">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Status Lama</th>
                                <th>Status Baru</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($riwayatStatus as $r)
                                <tr>
                                    <td>
                                        {{ $r->changed_at
                                            ? \Carbon\Carbon::parse($r->changed_at)->format('d/m/Y H:i')
                                            : '-' }}
                                    </td>
                                    <td>
                                        {{ $r->old_status
                                            ? ucwords(str_replace('_', ' ', $r->old_status))
                                            : '-' }}
                                    </td>
                                    <td class="fw-bold text-success">
                                        {{ ucwords(str_replace('_', ' ', $r->new_status)) }}
                                    </td>
                                    <td>{{ $r->description ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

</div>

{{-- SCRIPT PETA READ-ONLY (KHUSUS JIKA ADA KOORDINAT PENJEMPUTAN) --}}
@if($pengajuan->request_method === 'jemput_perangkat' && $pickup && $pickup->latitude && $pickup->longitude)
<script>
window.__detailPickupCoords = {
    lat: {{ (float) $pickup->latitude }},
    lng: {{ (float) $pickup->longitude }}
};

window.initGoogleMapsReadonly = async function () {
    const mapDiv = document.getElementById('detailMap');
    if (!mapDiv || typeof google === 'undefined' || !google.maps) return;

    try {
        const { Map } = await google.maps.importLibrary('maps');
        const { Marker } = await google.maps.importLibrary('marker');

        const map = new Map(mapDiv, {
            center: window.__detailPickupCoords,
            zoom: 16,
            mapTypeId: 'roadmap',
            mapTypeControl: true,
            streetViewControl: true,
            fullscreenControl: true,
            zoomControl: true,
            gestureHandling: 'greedy',
            clickableIcons: false
        });

        new Marker({
            position: window.__detailPickupCoords,
            map: map,
            title: 'Lokasi Penjemputan Pelanggan'
        });
    } catch (err) {
        console.error('Detail pickup map init error:', err);
    }
};
</script>
<script async defer
    src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.api_key') }}&libraries=maps,marker&loading=async&v=weekly&callback=initGoogleMapsReadonly">
</script>
@endif

@endsection