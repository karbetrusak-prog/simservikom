
@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">
            {{ $mode == 'tambah' ? 'Tambah Akun Internal' : 'Ubah Akun Internal' }}
        </h4>

        <small class="text-muted">
            Lengkapi informasi akun dan hak akses pengguna.
        </small>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <strong>
                <i class="bi bi-person-gear text-success"></i>
                Informasi Akun Pengguna
            </strong>
        </div>

        <div class="card-body">

            <form method="POST"
                action="{{ $mode == 'tambah'
                    ? route('akun-internal.store')
                    : route('akun-internal.update', $akun->id) }}">

                @csrf

                @if($mode == 'edit')
                    @method('PUT')
                @endif

                <div class="row">

                    {{-- NAMA --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Nama Lengkap *
                        </label>

                        <input type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name', $akun->name ?? '') }}"
                            placeholder="Masukkan nama lengkap"
                            required>
                    </div>

                    {{-- USERNAME --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Username *
                        </label>

                        <input type="text"
                            name="username"
                            class="form-control"
                            value="{{ old('username', $akun->username ?? '') }}"
                            placeholder="Masukkan username"
                            required>
                    </div>

                    {{-- EMAIL --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Email *
                        </label>

                        <input type="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email', $akun->email ?? '') }}"
                            placeholder="Masukkan email"
                            required>
                    </div>

                    {{-- TELEPON --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Nomor Telepon *
                        </label>

                        <input type="text"
                            name="whatsapp"
                            class="form-control"
                            value="{{ old('whatsapp', $akun->whatsapp ?? '') }}"
                            placeholder="Masukkan nomor telepon"
                            required>
                    </div>

                    {{-- ROLE --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Role / Hak Akses *
                        </label>

                        <select name="level" class="form-select" required>

                            <option value="">-- Pilih Role --</option>

                            @foreach($roles as $role)
                                <option value="{{ $role }}"
                                    @selected(old('level', $akun->level ?? '') == $role)>
                                    {{ ucwords(str_replace('_', ' ', $role)) }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    {{-- STATUS --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Status Akun *
                        </label>

                        <select name="status_akun" class="form-select" required>

                            <option value="">-- Pilih Status --</option>

                            <option value="aktif"
                                @selected(old('status_akun', $akun->status_akun ?? 'aktif') == 'aktif')>
                                Aktif
                            </option>

                            <option value="tidak_aktif"
                                @selected(old('status_akun', $akun->status_akun ?? '') == 'tidak_aktif')>
                                Tidak Aktif
                            </option>

                        </select>
                    </div>

                    {{-- PASSWORD --}}
                    <div class="col-md-12 mb-3">

                        <label class="form-label fw-semibold">
                            Kata Sandi
                            @if($mode == 'tambah')
                                *
                            @else
                                <span class="text-muted fw-normal">
                                    (Kosongkan jika tidak diubah)
                                </span>
                            @endif
                        </label>

                        <input type="password"
                            name="password"
                            class="form-control"
                            placeholder="Minimal 8 karakter"
                            {{ $mode == 'tambah' ? 'required' : '' }}>

                    </div>

                </div>

                <div class="d-flex justify-content-between mt-3">

                    <a href="{{ route('akun-internal.index') }}"
                        class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>

                    <button type="submit" class="btn btn-success">

                        <i class="bi bi-save"></i>

                        {{ $mode == 'tambah' ? 'Simpan Akun' : 'Simpan Perubahan' }}

                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
