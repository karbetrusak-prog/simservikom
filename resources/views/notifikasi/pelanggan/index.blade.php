@extends('layouts.app')

@section('content')
<style>
    .notif-customer { color: #263238; }
    .notif-title { color: #14532d; font-weight: 700; }
    .notif-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0,0,0,.04);
    }
    .notif-item {
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 16px;
        margin-bottom: 12px;
        transition: .2s;
    }
    .notif-item:hover {
        border-color: #087a2e;
        background: #f8fff9;
    }
    .notif-unread {
        background: #f0fdf4;
        border-left: 4px solid #087a2e;
    }
    .notif-read {
        background: #fff;
        border-left: 4px solid #d1d5db;
    }
    .notif-icon {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: #dcfce7;
        color: #087a2e;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }
    .badge-unread {
        background: #087a2e;
        color: white;
        font-size: 11px;
        border-radius: 20px;
        padding: 5px 9px;
    }
    .badge-read {
        background: #e5e7eb;
        color: #4b5563;
        font-size: 11px;
        border-radius: 20px;
        padding: 5px 9px;
    }
    .btn-green {
        background: #087a2e;
        color: white;
        border-radius: 8px;
    }
    .btn-green:hover { background: #045522; color: white; }
    .btn-delete-item {
        border: 1px solid #fca5a5;
        background: #fff5f5;
        color: #b91c1c;
        border-radius: 8px;
        font-size: 12px;
    }
    .btn-delete-item:hover {
        background: #fee2e2;
        color: #7f1d1d;
    }
</style>

<div class="container-fluid notif-customer py-3">
    <div class="mb-3">
        <small class="text-muted">
            <i class="fas fa-home"></i>
            <a href="{{ route('dashboard.pelanggan') }}" class="text-decoration-none text-muted">Dashboard</a>
            &nbsp;›&nbsp; Notifikasi Servis
        </small>
    </div>

    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4 gap-2">
        <div>
            <h3 class="notif-title">
                <i class="fas fa-bell me-2"></i>
                Notifikasi Servis
            </h3>
            <p class="text-muted mb-0">
                Informasi perubahan status servis perangkat kamu.
            </p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="badge-unread">
                {{ $jumlahBelumDibaca ?? 0 }} Belum Dibaca
            </span>

            @if($notifikasi->count() > 0)
                <form action="{{ route('notifikasi.destroy-all') }}" method="POST"
                      onsubmit="return confirm('Hapus semua notifikasi Anda?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger">
                        <i class="fas fa-trash me-1"></i> Hapus Semua
                    </button>
                </form>
            @endif
        </div>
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

    {{-- FORM PENCARIAN --}}
    <div class="notif-card p-3 mb-3">
        <form method="GET" action="{{ route('notifikasi.index') }}" class="row g-2 align-items-center">
            <div class="col-md-8">
                <input type="text"
                       name="keyword"
                       class="form-control"
                       value="{{ request('keyword') }}"
                       placeholder="Cari judul, pesan, atau nomor servis...">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-green flex-grow-1">
                    <i class="fas fa-search me-1"></i> Cari
                </button>
                @if(request('keyword'))
                    <a href="{{ route('notifikasi.index') }}" class="btn btn-outline-secondary">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="notif-card p-3 p-md-4">
        @forelse($notifikasi as $item)
            <div class="notif-item {{ $item->read_at ? 'notif-read' : 'notif-unread' }}">
                <div class="d-flex align-items-start gap-3">
                    <div class="notif-icon">
                        <i class="fas fa-bell"></i>
                    </div>

                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                            <h6 class="fw-bold mb-1">
                                {{ $item->title }}
                            </h6>

                            @if($item->read_at)
                                <span class="badge-read">Sudah Dibaca</span>
                            @else
                                <span class="badge-unread">Belum Dibaca</span>
                            @endif
                        </div>

                        <p class="text-muted mb-2">
                            {{ $item->message }}
                        </p>

                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <small class="text-muted">
                                <i class="far fa-clock me-1"></i>
                                {{ $item->created_at
                                    ? \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i')
                                    : '-' }}
                            </small>

                            <div class="d-flex gap-2 mt-2 mt-md-0">
                                <a href="{{ route('notifikasi.detail', $item->id) }}"
                                   class="btn btn-green btn-sm">
                                    <i class="fas fa-eye me-1"></i>
                                    Lihat Detail
                                </a>

                                <form action="{{ route('notifikasi.destroy', $item->id) }}" method="POST"
                                      onsubmit="return confirm('Hapus notifikasi ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-delete-item">
                                        <i class="fas fa-trash me-1"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5">
                <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Belum Ada Notifikasi</h5>
                <p class="text-muted mb-0">
                    Notifikasi perubahan status servis akan muncul di halaman ini.
                </p>
            </div>
        @endforelse

        <div class="mt-3">
            {{ $notifikasi->links() }}
        </div>
    </div>
</div>
@endsection