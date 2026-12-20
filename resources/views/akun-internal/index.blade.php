
@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Kelola Akun Internal dan Hak Akses</h4>
            <small class="text-muted">
                Mengelola akun Admin, Kasir, Teknisi, dan Pemilik Toko.
            </small>
        </div>

        <a href="{{ route('akun-internal.create') }}"
            class="btn btn-success">
            <i class="bi bi-plus-lg"></i> Tambah Akun
        </a>
    </div>

    {{-- PESAN --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- TABEL AKUN --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <strong>
                <i class="bi bi-people text-success"></i>
                Daftar Akun Internal
            </strong>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-success text-center">
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Lengkap</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role / Hak Akses</th>
                            <th>Status</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($akun as $item)

                            <tr>
                                <td class="text-center">
                                    {{ $loop->iteration }}
                                </td>

                                <td>{{ $item->name }}</td>

                                <td>{{ $item->username }}</td>

                                <td>{{ $item->email }}</td>

                                <td class="text-center">

                                    @php
                                        $warnaRole = [
                                            'admin' => 'primary',
                                            'kasir' => 'warning',
                                            'teknisi' => 'success',
                                            'pemilik_toko' => 'info'
                                        ];
                                    @endphp

                                    <span class="badge text-bg-{{ $warnaRole[$item->level] ?? 'secondary' }}">
                                        {{ ucwords(str_replace('_', ' ', $item->level)) }}
                                    </span>

                                </td>

                                <td class="text-center">

                                    @if($item->status_akun == 'aktif')
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-danger">Tidak Aktif</span>
                                    @endif

                                </td>

                                <td class="text-center">

                                    <a href="{{ route('akun-internal.edit', $item->id) }}"
                                        class="btn btn-sm btn-primary"
                                        title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form method="POST"
                                        action="{{ route('akun-internal.destroy', $item->id) }}"
                                        class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus akun ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="btn btn-sm btn-danger"
                                            title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </form>

                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                    Belum ada akun internal.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <small class="text-muted">
                Jumlah akun internal: {{ $akun->count() }} akun
            </small>

        </div>
    </div>

</div>

@endsection
