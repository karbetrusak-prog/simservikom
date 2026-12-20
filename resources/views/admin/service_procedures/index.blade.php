
@extends('layouts.app')

@section('content')
<style>
    .procedure-page{color:#263b30}
    .procedure-page .page-title{font-weight:750;color:#174b35}
    .procedure-page .admin-card{background:white;border:1px solid #e8eee9;border-radius:16px;overflow:hidden;box-shadow:0 5px 22px rgba(20,70,45,.06)}
    .procedure-page .table{margin:0;white-space:nowrap}
    .procedure-page .table th{background:#f6faf7;color:#718078;font-size:12px;text-transform:uppercase;padding:15px}
    .procedure-page .table td{padding:15px;vertical-align:middle}
    .procedure-page .btn{border-radius:9px;font-weight:600}
    .procedure-page .btn-success{background:#176b45;border-color:#176b45}
    .procedure-page .status{padding:6px 11px;border-radius:30px;font-size:12px;font-weight:700}
    @media(max-width:576px){.procedure-page .add-button{width:100%}}
</style>

<div class="container-fluid py-4 procedure-page">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <div class="small text-muted mb-2">Admin / Layanan Operasional</div>
            <h4 class="page-title mb-1">Prosedur Layanan</h4>
            <p class="text-muted mb-0">Kelola tahapan dan urutan prosedur layanan servis.</p>
        </div>
        <a href="{{ route('admin.service-procedures.create') }}" class="btn btn-success add-button px-3 py-2">
            <i class="fas fa-plus me-2"></i>Tambah Prosedur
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
            <h6 class="fw-bold mb-1">Daftar Prosedur</h6>
            <small class="text-muted">Total {{ $serviceProcedures->total() }} prosedur layanan</small>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Urutan</th>
                        <th>Judul Prosedur</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($serviceProcedures as $item)
                        <tr>
                            <td>{{ $serviceProcedures->firstItem() + $loop->index }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $item->sequence_no }}</span></td>
                            <td class="fw-semibold">{{ $item->title }}</td>
                            <td style="white-space:normal;min-width:220px">
                                {{ \Illuminate\Support\Str::limit($item->description, 100) }}
                            </td>
                            <td>
                                @if($item->is_active)
                                    <span class="status bg-success-subtle text-success">Aktif</span>
                                @else
                                    <span class="status bg-secondary-subtle text-secondary">Tidak Aktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('admin.service-procedures.edit', $item->id) }}"
                                       class="btn btn-warning btn-sm">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <form action="{{ route('admin.service-procedures.destroy', $item->id) }}"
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
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="fas fa-clipboard-list fa-2x d-block mb-3"></i>
                                Belum ada prosedur layanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3 border-top">{{ $serviceProcedures->links() }}</div>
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
            title:'Hapus prosedur?',
            text:'Data prosedur ini akan dihapus.',
            icon:'warning',
            showCancelButton:true,
            confirmButtonColor:'#d33',
            cancelButtonColor:'#6c757d',
            confirmButtonText:'Ya, hapus',
            cancelButtonText:'Batal'
        }).then(result => {
            if(result.isConfirmed) form.submit();
        });
    });
});
</script>
@endpush
