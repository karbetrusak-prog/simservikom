
@extends('layouts.app')

@section('content')
<style>
    .availability-page{color:#263b30}
    .availability-page .page-title{font-weight:750;color:#174b35}
    .availability-page .admin-card{background:#fff;border:1px solid #e8eee9;border-radius:16px;overflow:hidden;box-shadow:0 5px 22px rgba(20,70,45,.06)}
    .availability-page .table{margin:0;white-space:nowrap}
    .availability-page .table th{background:#f6faf7;color:#718078;font-size:12px;text-transform:uppercase;padding:15px}
    .availability-page .table td{padding:15px;vertical-align:middle}
    .availability-page .btn{border-radius:9px;font-weight:600}
    .availability-page .btn-success{background:#176b45;border-color:#176b45}
    .availability-page .status{padding:7px 12px;border-radius:30px;font-size:12px;font-weight:700;display:inline-block}
    .availability-page .available{background:#e5f5eb;color:#187346}
    .availability-page .working{background:#fff3dc;color:#a66a0b}
    .availability-page .unavailable{background:#f0f1f1;color:#68746d}
    @media(max-width:576px){.availability-page .add-button{width:100%}}
</style>

<div class="container-fluid py-4 availability-page">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <div class="small text-muted mb-2">Admin / Layanan Operasional</div>
            <h4 class="page-title mb-1">Ketersediaan Teknisi</h4>
            <p class="text-muted mb-0">Pantau dan kelola status ketersediaan teknisi.</p>
        </div>
        <a href="{{ route('admin.technician-availabilities.create') }}"
           class="btn btn-success add-button px-3 py-2">
            <i class="fas fa-plus me-2"></i>Tambah Ketersediaan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="admin-card">
        <div class="p-4 border-bottom">
            <h6 class="fw-bold mb-1">Daftar Ketersediaan Teknisi</h6>
            <small class="text-muted">Total {{ $technicianAvailabilities->total() }} data ketersediaan</small>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Teknisi</th>
                        <th>Status Ketersediaan</th>
                        <th>Catatan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($technicianAvailabilities as $item)
                        <tr>
                            <td>{{ $technicianAvailabilities->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">{{ $item->technician_name }}</td>
                            <td>
                                @if($item->availability_status === 'tersedia')
                                    <span class="status available">
                                        <i class="fas fa-check-circle me-1"></i>Tersedia
                                    </span>
                                @elseif($item->availability_status === 'sedang_bekerja')
                                    <span class="status working">
                                        <i class="fas fa-tools me-1"></i>Sedang Bekerja
                                    </span>
                                @else
                                    <span class="status unavailable">
                                        <i class="fas fa-minus-circle me-1"></i>Tidak Tersedia
                                    </span>
                                @endif
                            </td>
                            <td style="white-space:normal;min-width:200px">
                                {{ $item->notes ?: '-' }}
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('admin.technician-availabilities.edit', $item->id) }}"
                                       class="btn btn-warning btn-sm">
                                        <i class="fas fa-pen"></i>
                                    </a>

                                    <form action="{{ route('admin.technician-availabilities.destroy', $item->id) }}"
                                          method="POST" class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fas fa-calendar-times fa-2x d-block mb-3"></i>
                                Belum ada data ketersediaan teknisi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3 border-top">
            {{ $technicianAvailabilities->links() }}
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
            title: 'Hapus data ketersediaan?',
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
