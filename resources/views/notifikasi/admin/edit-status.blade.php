
@extends('layouts.app')

@section('content')
<style>
    .status-page { color: #263238; }
    .status-title { color: #14532d; font-weight: 700; }
    .status-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0,0,0,.04);
    }
    .card-heading {
        background: #e8f5e9;
        color: #14532d;
        font-weight: 700;
        padding: 14px 18px;
        border-radius: 12px 12px 0 0;
    }
    .form-label { font-weight: 600; font-size: 13px; }
    .form-control, .form-select { border-radius: 8px; }
    .btn-green {
        background: #087a2e;
        color: white;
        border-radius: 8px;
    }
    .btn-green:hover { background: #045522; color: white; }
</style>

<div class="container-fluid status-page">
    <div class="mb-3">
        <small class="text-muted">
            <i class="fas fa-home"></i>
            Permintaan Servis &nbsp;›&nbsp;
            Perubahan Status Servis &nbsp;›&nbsp; Ubah Status
        </small>
    </div>

    <div class="mb-4">
        <h3 class="status-title">
            <i class="fas fa-edit me-2"></i>
            Mencatat Perubahan Status Servis (S2-8-a)
        </h3>
        <p class="text-muted mb-0">
            Perbarui status servis berdasarkan kondisi pelayanan servis.
        </p>
    </div>

    @if(session('gagal'))
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('gagal') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Data belum valid.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="status-card mb-4">
        <div class="card-heading">
            <i class="fas fa-laptop me-2"></i>
            Detail Permintaan Servis
        </div>

        <div class="p-3 p-md-4">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">No. Servis</label>
                    <input type="text" class="form-control"
                           value="{{ $servis->request_code }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Pelanggan</label>
                    <input type="text" class="form-control"
                           value="{{ $servis->nama_pelanggan ?? $servis->name ?? '-' }}"
                           readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Jenis Perangkat</label>
                    <input type="text" class="form-control"
                           value="{{ $servis->device_category ?? '-' }}"
                           readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Merek / Model</label>
                    <input type="text" class="form-control"
                           value="{{ ($servis->device_brand ?? '-') . ' ' . ($servis->device_model ?? '') }}"
                           readonly>
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Keluhan Pelanggan</label>
                    <textarea class="form-control" rows="3" readonly>{{ $servis->customer_complaint ?? '-' }}</textarea>
                </div>

                <div class="col-12">
                    <label class="form-label">Status Servis Saat Ini</label>
                    <input type="text" class="form-control"
                           value="{{ $servis->request_status }}"
                           readonly>
                </div>
            </div>
        </div>
    </div>

    <div class="status-card">
        <div class="card-heading">
            <i class="fas fa-sync-alt me-2"></i>
            Form Perubahan Status Servis
        </div>

        <div class="p-3 p-md-4">
            <form action="{{ route('notifikasi.admin.update', $servis->id) }}"
                  method="POST"
                  onsubmit="return confirm('Apakah kamu yakin ingin menyimpan perubahan status servis?')">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">
                        Status Servis Baru <span class="text-danger">*</span>
                    </label>

                    <select name="request_status" class="form-select" required>
                        <option value="">-- Pilih Status Servis --</option>

                        @foreach($daftarStatus as $status)
                            <option value="{{ $status }}"
                                {{ old('request_status') == $status ? 'selected' : '' }}>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        Keterangan Perubahan Status
                    </label>

                    <textarea name="description"
                              class="form-control"
                              rows="4"
                              placeholder="Masukkan keterangan perubahan status apabila diperlukan...">{{ old('description') }}</textarea>

                    <small class="text-muted">
                        Keterangan ini akan disertakan pada informasi notifikasi pelanggan.
                    </small>
                </div>

                <div class="d-flex justify-content-between flex-wrap gap-2">
                    <a href="{{ route('notifikasi.admin.index') }}"
                       class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i>
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-green">
                        <i class="fas fa-save me-1"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
