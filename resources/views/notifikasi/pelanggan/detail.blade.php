@extends('layouts.app')

@section('content')
<style>
    .notification-detail-page {
        padding: 20px;
        color: #1f2937;
    }

    .notification-wrapper {
        max-width: 1100px;
        margin: auto;
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 8px 30px rgba(15, 23, 42, 0.06);
        overflow: hidden;
    }

    .notification-header {
        background: linear-gradient(135deg, #14532d, #087a2e);
        color: white;
        padding: 30px;
    }

    .notification-header h3 {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .notification-header p {
        color: #dcfce7;
        margin: 0;
        font-size: 14px;
    }

    .notification-icon {
        width: 55px;
        height: 55px;
        border-radius: 16px;
        background: rgba(255,255,255,.15);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 18px;
    }

    .notification-content {
        padding: 30px;
    }

    .notification-message {
        background: #f0fdf4;
        border: 1px solid #dcfce7;
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 28px;
    }

    .notification-message h5 {
        font-weight: 700;
        color: #14532d;
        margin-bottom: 10px;
    }

    .notification-message p {
        color: #4b5563;
        line-height: 1.7;
        margin: 0;
    }

    .section-title {
        color: #14532d;
        font-weight: 700;
        font-size: 16px;
        margin-bottom: 20px;
    }

    .information-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .information-item {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 18px;
    }

    .information-label {
        font-size: 12px;
        color: #6b7280;
        font-weight: 600;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: .4px;
    }

    .information-value {
        font-size: 14px;
        color: #111827;
        font-weight: 600;
        word-break: break-word;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
        border-radius: 30px;
        padding: 7px 13px;
        font-size: 12px;
        font-weight: 700;
    }

    .read-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        border-radius: 30px;
        padding: 7px 13px;
        font-size: 12px;
        font-weight: 700;
    }

    .read-badge.read {
        background: #e5e7eb;
        color: #4b5563;
    }

    .read-badge.unread {
        background: #fef3c7;
        color: #92400e;
    }

    .notification-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding: 22px 30px;
        background: #f9fafb;
        border-top: 1px solid #e5e7eb;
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
        transition: .2s;
    }

    .btn-back:hover {
        background: #f3f4f6;
        color: #111827;
    }

    .btn-service {
        background: #087a2e;
        color: white;
        padding: 10px 18px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 13px;
        text-decoration: none;
        transition: .2s;
    }

    .btn-service:hover {
        background: #14532d;
        color: white;
        transform: translateY(-1px);
    }

    .btn-delete {
        border: 1px solid #fca5a5;
        background: #fff5f5;
        color: #b91c1c;
        padding: 10px 18px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 13px;
        transition: .2s;
        cursor: pointer;
    }

    .btn-delete:hover {
        background: #fee2e2;
        color: #7f1d1d;
    }

    .breadcrumb-custom {
        font-size: 12px;
        color: #9ca3af;
        margin-bottom: 20px;
    }

    .breadcrumb-custom span {
        color: #087a2e;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .notification-detail-page {
            padding: 10px;
        }

        .notification-header,
        .notification-content {
            padding: 20px;
        }

        .notification-footer {
            padding: 18px 20px;
            flex-direction: column;
            align-items: stretch;
        }

        .notification-footer > * {
            width: 100%;
            text-align: center;
        }

        .information-grid {
            grid-template-columns: 1fr;
        }

        .notification-header h3 {
            font-size: 20px;
        }
    }
</style>

<div class="container-fluid notification-detail-page">

    <div class="breadcrumb-custom">
        <i class="fas fa-home me-1"></i>
        <a href="{{ route('dashboard.pelanggan') }}" class="text-decoration-none text-muted">Dashboard</a>
        <i class="fas fa-chevron-right mx-2"></i>
        <a href="{{ route('notifikasi.index') }}" class="text-decoration-none text-muted">Notifikasi Servis</a>
        <i class="fas fa-chevron-right mx-2"></i>
        <span>Detail Notifikasi</span>
    </div>

    @if(session('berhasil'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('berhasil') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('gagal'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('gagal') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="notification-wrapper">

        {{-- HEADER --}}
        <div class="notification-header">
            <div class="notification-icon">
                <i class="fas fa-bell"></i>
            </div>

            <h3>Detail Notifikasi Servis</h3>

            <p>
                Informasi perkembangan dan perubahan status servis perangkat Anda.
            </p>
        </div>

        {{-- CONTENT --}}
        <div class="notification-content">

            {{-- PESAN NOTIFIKASI --}}
            <div class="notification-message">
                <h5>
                    <i class="fas fa-info-circle me-2"></i>
                    {{ $item->title }}
                </h5>

                <p>{{ $item->message }}</p>
            </div>

            {{-- INFORMASI SERVIS --}}
            <h6 class="section-title">
                <i class="fas fa-tools me-2"></i>
                Informasi Permintaan Servis
            </h6>

            <div class="information-grid">

                <div class="information-item">
                    <div class="information-label">
                        Nomor Servis
                    </div>

                    <div class="information-value">
                        {{ $item->request_code ?? '-' }}
                    </div>
                </div>

                <div class="information-item">
                    <div class="information-label">
                        Status Servis Terbaru
                    </div>

                    <div class="information-value">
                        <span class="status-badge">
                            <i class="fas fa-circle-check"></i>
                            {{ ucwords(str_replace('_', ' ', $item->request_status ?? '-')) }}
                        </span>
                    </div>
                </div>

                <div class="information-item">
                    <div class="information-label">
                        Keterangan Perubahan Status
                    </div>

                    <div class="information-value">
                        {{ $item->description ?? $item->message ?? '-' }}
                    </div>
                </div>

                <div class="information-item">
                    <div class="information-label">
                        Waktu Notifikasi
                    </div>

                    <div class="information-value">
                        <i class="far fa-calendar-alt me-2 text-success"></i>

                        {{ $item->created_at
                            ? \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i')
                            : '-' }}
                    </div>
                </div>

                <div class="information-item">
                    <div class="information-label">
                        Status Notifikasi
                    </div>

                    <div class="information-value">
                        @if($item->read_at)
                            <span class="read-badge read">
                                <i class="fas fa-check-double"></i>
                                Sudah Dibaca
                            </span>
                        @else
                            <span class="read-badge unread">
                                <i class="fas fa-envelope"></i>
                                Belum Dibaca
                            </span>
                        @endif
                    </div>
                </div>

            </div>
        </div>

        {{-- FOOTER --}}
        <div class="notification-footer">

            <a href="{{ route('notifikasi.index') }}"
               class="btn-back">
                <i class="fas fa-arrow-left me-2"></i>
                Kembali ke Notifikasi
            </a>

            <div class="d-flex gap-2 flex-wrap ms-auto">
                @if($item->service_request_id)
                    <a href="{{ route('pemantauan.status.detail', $item->service_request_id) }}"
                       class="btn-service">
                        <i class="fas fa-search me-2"></i>
                        Lihat Status Servis
                    </a>
                @endif

                <form action="{{ route('notifikasi.destroy', $item->id) }}" method="POST"
                      onsubmit="return confirm('Hapus notifikasi ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-delete">
                        <i class="fas fa-trash me-2"></i>
                        Hapus Notifikasi
                    </button>
                </form>
            </div>

        </div>

    </div>
</div>
@endsection