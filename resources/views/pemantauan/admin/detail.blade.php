@extends('layouts.app')

@section('content')

<style>
    .pemantauan-detail-page {
        padding: 20px;
        color: #1f2937;
    }

    .pemantauan-wrapper {
        max-width: 1150px;
        margin: auto;
    }

    .pemantauan-header {
        background: linear-gradient(135deg, #14532d, #087a2e);
        color: white;
        padding: 26px 30px;
        border-radius: 18px;
        margin-bottom: 22px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.10);
    }

    .pemantauan-header h3 {
        font-weight: 700;
        margin-bottom: 6px;
        font-size: 22px;
    }

    .pemantauan-header p {
        color: #dcfce7;
        margin: 0;
        font-size: 14px;
    }

    .info-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        margin-bottom: 20px;
        overflow: hidden;
    }

    .info-card-header {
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

    .info-card-body {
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

    .btn-back {
        border: 1px solid #d1d5db;
        background: white;
        color: #374151;
        padding: 10px 18px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 13px;
        text-decoration: none;
    }

    .btn-back:hover {
        background: #f3f4f6;
        color: #111827;
    }

    .table-custom th {
        background: #f0fdf4;
        color: #14532d;
        font-size: 12.5px;
        white-space: nowrap;
    }

    .table-custom td {
        font-size: 13px;
        vertical-align: middle;
    }

    @media (max-width: 768px) {
        .info-grid {
            grid-template-columns: 1fr;
        }

        .pemantauan-header {
            padding: 20px;
        }
    }
</style>

<div class="container-fluid pemantauan-detail-page">
    <div class="pemantauan-wrapper">

        {{-- HEADER --}}
        <div class="pemantauan-header">
            <h3>
                <i class="bi bi-search me-2"></i>
                Detail Pemantauan Servis
            </h3>
            <p>
                Nomor Servis: <strong>{{ $servis->request_code }}</strong>
            </p>
        </div>

        {{-- INFORMASI PENGAJUAN --}}
        <div class="info-card">
            <div class="info-card-header">
                <i class="bi bi-info-circle"></i>
                Informasi Pengajuan Servis
            </div>
            <div class="info-card-body">
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">No. Servis</div>
                        <div class="info-value">{{ $servis->request_code }}</div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">Status Saat Ini</div>
                        <div class="info-value">
                            <span class="status-badge">
                                {{ ucwords(str_replace('_', ' ', $servis->request_status)) }}
                            </span>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">Pelanggan</div>
                        <div class="info-value">{{ $servis->nama_pelanggan ?? '-' }}</div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">Metode Penyerahan</div>
                        <div class="info-value">
                            {{ ucwords(str_replace('_', ' ', $servis->request_method ?? '-')) }}
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">Jenis Perangkat</div>
                        <div class="info-value">
                            {{ ucfirst(str_replace('_', ' ', $servis->device_category ?? '-')) }}
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">Merek / Model</div>
                        <div class="info-value">
                            {{ $servis->device_brand ?? '-' }} {{ $servis->device_model ?? '' }}
                        </div>
                    </div>

                    <div class="info-item" style="grid-column: 1 / -1;">
                        <div class="info-label">Keluhan Pelanggan</div>
                        <div class="info-value">{{ $servis->customer_complaint ?? '-' }}</div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">Tanggal Pengajuan</div>
                        <div class="info-value">
                            {{ $servis->submitted_at
                                ? \Carbon\Carbon::parse($servis->submitted_at)->format('d/m/Y H:i')
                                : '-' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- PENUGASAN TEKNISI --}}
        <div class="info-card">
            <div class="info-card-header">
                <i class="bi bi-person-gear"></i>
                Penugasan Teknisi
            </div>
            <div class="info-card-body">
                @if($assignment)
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">Teknisi</div>
                            <div class="info-value">{{ $assignment->nama_teknisi ?? '-' }}</div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">Status Penugasan</div>
                            <div class="info-value">
                                {{ ucwords(str_replace('_', ' ', $assignment->assignment_status ?? '-')) }}
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">Tanggal Ditugaskan</div>
                            <div class="info-value">
                                {{ $assignment->assigned_at
                                    ? \Carbon\Carbon::parse($assignment->assigned_at)->format('d/m/Y H:i')
                                    : '-' }}
                            </div>
                        </div>
                    </div>
                @else
                    <p class="text-muted mb-0">Belum ada penugasan teknisi untuk pengajuan ini.</p>
                @endif
            </div>
        </div>

        {{-- HASIL DIAGNOSIS --}}
        <div class="info-card">
            <div class="info-card-header">
                <i class="bi bi-clipboard2-pulse"></i>
                Hasil Diagnosis
            </div>
            <div class="info-card-body">
                @if($diagnosis->isEmpty())
                    <p class="text-muted mb-0">Belum ada data diagnosis.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered table-custom mb-0">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Keluhan / Temuan</th>
                                    <th>Diagnosis</th>
                                    <th>Tindakan Disarankan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($diagnosis as $d)
                                    <tr>
                                        <td>
                                            {{ $d->diagnostic_date
                                                ? \Carbon\Carbon::parse($d->diagnostic_date)->format('d/m/Y')
                                                : '-' }}
                                        </td>
                                        <td>{{ $d->complaint ?? $d->symptoms ?? '-' }}</td>
                                        <td>{{ $d->diagnosis_result ?? $d->result ?? '-' }}</td>
                                        <td>{{ $d->recommended_action ?? $d->action ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        {{-- REKOMENDASI PERBAIKAN --}}
        @if(isset($repairRecommendations) && $repairRecommendations->isNotEmpty())
            <div class="info-card">
                <div class="info-card-header">
                    <i class="bi bi-tools"></i>
                    Rekomendasi Perbaikan
                </div>
                <div class="info-card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-custom mb-0">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Rekomendasi</th>
                                    <th>Catatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($repairRecommendations as $rec)
                                    <tr>
                                        <td>
                                            {{ $rec->created_at
                                                ? \Carbon\Carbon::parse($rec->created_at)->format('d/m/Y H:i')
                                                : '-' }}
                                        </td>
                                        <td>{{ $rec->recommendation ?? '-' }}</td>
                                        <td>{{ $rec->notes ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif

        {{-- ESTIMASI BIAYA --}}
        <div class="info-card">
            <div class="info-card-header">
                <i class="bi bi-calculator"></i>
                Estimasi Biaya
            </div>
            <div class="info-card-body">
                @if($estimasi)
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">Total Estimasi</div>
                            <div class="info-value">
                                Rp {{ number_format($estimasi->total_estimate ?? $estimasi->total_cost ?? 0, 0, ',', '.') }}
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">Status Estimasi</div>
                            <div class="info-value">
                                {{ ucwords(str_replace('_', ' ', $estimasi->status ?? '-')) }}
                            </div>
                        </div>
                    </div>
                @else
                    <p class="text-muted mb-0">Belum ada estimasi biaya.</p>
                @endif
            </div>
        </div>

        {{-- LOG PEKERJAAN --}}
        <div class="info-card">
            <div class="info-card-header">
                <i class="bi bi-journal-text"></i>
                Log Pekerjaan Teknisi
            </div>
            <div class="info-card-body">
                @if($workLogs->isEmpty())
                    <p class="text-muted mb-0">Belum ada log pekerjaan.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered table-custom mb-0">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Deskripsi Pekerjaan</th>
                                    <th>Catatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($workLogs as $log)
                                    <tr>
                                        <td>
                                            {{ $log->work_date
                                                ? \Carbon\Carbon::parse($log->work_date)->format('d/m/Y')
                                                : '-' }}
                                        </td>
                                        <td>{{ $log->description ?? $log->work_description ?? '-' }}</td>
                                        <td>{{ $log->notes ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        {{-- RIWAYAT PERUBAHAN STATUS --}}
        <div class="info-card">
            <div class="info-card-header">
                <i class="bi bi-clock-history"></i>
                Riwayat Perubahan Status
            </div>
            <div class="info-card-body">
                @if($riwayatStatus->isEmpty())
                    <p class="text-muted mb-0">Belum ada riwayat perubahan status.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered table-custom mb-0">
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
                                        <td>{{ $r->old_status ? ucwords(str_replace('_', ' ', $r->old_status)) : '-' }}</td>
                                        <td class="fw-bold text-success">
                                            {{ ucwords(str_replace('_', ' ', $r->new_status)) }}
                                        </td>
                                        <td>{{ $r->description ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <div class="d-flex justify-content-between mt-4">
            <a href="{{ route('pemantauan.admin.index') }}" class="btn-back">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
            </a>
        </div>

    </div>
</div>

@endsection