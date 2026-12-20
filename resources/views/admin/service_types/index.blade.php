
@extends('layouts.app')

@section('content')
<style>
    .admin-page { color:#263b30; }
    .page-title { font-weight:750;color:#174b35; }
    .page-subtitle { color:#7b8b81; }
    .admin-card {
        background:#fff;border:1px solid #e8eee9;
        border-radius:16px;box-shadow:0 5px 22px rgba(20,70,45,.06);
        overflow:hidden;
    }
    .admin-card-header {
        padding:20px 22px;border-bottom:1px solid #edf1ee;
        display:flex;justify-content:space-between;align-items:center;gap:12px;
    }
    .table { margin:0;white-space:nowrap; }
    .table thead th {
        background:#f6faf7;color:#718078;font-size:12px;
        text-transform:uppercase;letter-spacing:.5px;padding:15px;
    }
    .table tbody td { padding:15px;vertical-align:middle; }
    .btn { border-radius:9px;font-weight:600; }
    .btn-success { background:#176b45;border-color:#176b45; }
    .btn-success:hover { background:#125537; }
    .status-active { background:#e5f5eb;color:#187346; }
    .status-inactive { background:#f0f1f1;color:#68746d; }
    .status-pill { padding:6px 11px;border-radius:30px;font-size:12px;font-weight:700; }
    .action-btn { width:34px;height:34px;padding:0; }
    @media(max-width:576px) {
        .admin-card-header { align-items:flex-start;flex-direction:column; }
        .add-button { width:100%; }
    }
</style>

<div class="container-fluid py-4 admin-page">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <div class="small text-muted mb-2">Admin / Layanan Operasional</div>
            <h4 class="page-title mb-1">Jenis Layanan Servis</h4>
            <p class="page-subtitle mb-0">Kelola jenis dan informasi layanan servis toko.</p>
        </div>
        <a href="{{ route('admin.service-types.create') }}" class="btn btn-success add-button px-3 py-2">
            <i class="fas fa-plus me-2"></i>Tambah Layanan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <h6 class="fw-bold mb-1">Daftar Jenis Layanan</h6>
                <small class="text-muted">Total {{ $serviceTypes->total() }} data layanan</small>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode</th>
                        <th>Kategori Perangkat</th>
                        <th>Nama Layanan</th>
                        <th>Durasi</th>
                        <th>Estimasi Biaya</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($serviceTypes as $item)
                        <tr>
                            <td>{{ $serviceTypes->firstItem() + $loop->index }}</td>
                            <td><span class="fw-semibold">{{ $item->code }}</span></td>
                            <td>{{ ucwords(str_replace('_', ' ', $item->device_category)) }}</td>
                            <td class="fw-semibold">{{ $item->service_name }}</td>
                            <td>{{ $item->estimated_duration ?: '-' }}</td>
                            <td>Rp{{ number_format($item->estimated_cost ?? 0, 0, ',', '.') }}</td>
                            <td>
                                @if($item->is_active)
                                    <span class="status-pill status-active">Aktif</span>
                                @else
                                    <span class="status-pill status-inactive">Tidak Aktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('admin.service-types.edit', $item->id) }}"
                                       class="btn btn-warning btn-sm action-btn">
                                        <i class="fas fa-pen"></i>
                                    </a>

                                    <form action="{{ route('admin.service-types.destroy', $item->id) }}"
                                          method="POST" class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm action-btn">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="fas fa-inbox fa-2x mb-3 d-block"></i>
                                Belum ada data jenis layanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3 border-top">
            {{ $serviceTypes->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.querySelectorAll('.delete-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        Swal.fire({
            title: 'Hapus jenis layanan?',
            text: 'Data yang dihapus tidak dapat dikembalikan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal'
        }).then(result => {
            if (result.isConfirmed) form.submit();
        });
    });
});
</script>
@endpush
