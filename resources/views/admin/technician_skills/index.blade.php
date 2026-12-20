
@extends('layouts.app')

@section('content')
<style>
    .skill-page{color:#263b30}
    .skill-page .page-title{font-weight:750;color:#174b35}
    .skill-page .admin-card{background:#fff;border:1px solid #e8eee9;border-radius:16px;overflow:hidden;box-shadow:0 5px 22px rgba(20,70,45,.06)}
    .skill-page .table{margin:0;white-space:nowrap}
    .skill-page .table th{background:#f6faf7;color:#718078;font-size:12px;text-transform:uppercase;padding:15px}
    .skill-page .table td{padding:15px;vertical-align:middle}
    .skill-page .btn{border-radius:9px;font-weight:600}
    .skill-page .btn-success{background:#176b45;border-color:#176b45}
    .skill-page .avatar{width:38px;height:38px;border-radius:50%;background:#e5f5eb;color:#176b45;display:flex;align-items:center;justify-content:center;font-weight:700}
    @media(max-width:576px){.skill-page .add-button{width:100%}}
</style>

<div class="container-fluid py-4 skill-page">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <div class="small text-muted mb-2">Admin / Layanan Operasional</div>
            <h4 class="page-title mb-1">Keahlian Teknisi</h4>
            <p class="text-muted mb-0">Kelola kemampuan dan spesialisasi setiap teknisi.</p>
        </div>
        <a href="{{ route('admin.technician-skills.create') }}" class="btn btn-success add-button px-3 py-2">
            <i class="fas fa-plus me-2"></i>Tambah Keahlian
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
            <h6 class="fw-bold mb-1">Daftar Keahlian Teknisi</h6>
            <small class="text-muted">Total {{ $technicianSkills->total() }} data keahlian</small>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Teknisi</th>
                        <th>Keahlian</th>
                        <th>Deskripsi Keahlian</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($technicianSkills as $item)
                        <tr>
                            <td>{{ $technicianSkills->firstItem() + $loop->index }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar">
                                        {{ strtoupper(substr($item->technician_name, 0, 1)) }}
                                    </div>
                                    <span class="fw-semibold">{{ $item->technician_name }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">
                                    {{ $item->skill_name }}
                                </span>
                            </td>
                            <td style="white-space:normal;min-width:220px">
                                {{ $item->skill_description ?: '-' }}
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('admin.technician-skills.edit', $item->id) }}"
                                       class="btn btn-warning btn-sm">
                                        <i class="fas fa-pen"></i>
                                    </a>

                                    <form action="{{ route('admin.technician-skills.destroy', $item->id) }}"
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
                                <i class="fas fa-user-cog fa-2x d-block mb-3"></i>
                                Belum ada data keahlian teknisi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3 border-top">
            {{ $technicianSkills->links() }}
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
            title: 'Hapus keahlian teknisi?',
            text: 'Data keahlian ini akan dihapus.',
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
