
@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <a href="{{ route('admin.service-types.index') }}" class="text-decoration-none text-muted">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Jenis Layanan
        </a>
        <h4 class="fw-bold mt-3 mb-1" style="color:#174b35">Edit Jenis Layanan</h4>
        <p class="text-muted">Perbarui informasi jenis layanan servis.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white p-4">
            <h6 class="fw-bold mb-0">Formulir Edit Layanan</h6>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('admin.service-types.update', $serviceType->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kode Layanan</label>
                        <input type="text" name="code"
                            value="{{ old('code', $serviceType->code) }}"
                            class="form-control @error('code') is-invalid @enderror" required>
                        @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kategori Perangkat</label>
                        <select name="device_category" class="form-select" required>
                            <option value="komputer_desktop" @selected(old('device_category', $serviceType->device_category) == 'komputer_desktop')>Komputer Desktop</option>
                            <option value="laptop" @selected(old('device_category', $serviceType->device_category) == 'laptop')>Laptop</option>
                            <option value="printer" @selected(old('device_category', $serviceType->device_category) == 'printer')>Printer</option>
                        </select>
                        @error('device_category') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Nama Layanan</label>
                        <input type="text" name="service_name"
                            value="{{ old('service_name', $serviceType->service_name) }}"
                            class="form-control" required>
                        @error('service_name') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Deskripsi Layanan</label>
                        <textarea name="description" rows="4" class="form-control">{{ old('description', $serviceType->description) }}</textarea>
                        @error('description') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Estimasi Durasi</label>
                        <input type="text" name="estimated_duration"
                            value="{{ old('estimated_duration', $serviceType->estimated_duration) }}"
                            class="form-control">
                        @error('estimated_duration') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Estimasi Biaya (Rp)</label>
                        <input type="number" name="estimated_cost"
                            value="{{ old('estimated_cost', $serviceType->estimated_cost) }}"
                            min="0" step="0.01" class="form-control">
                        @error('estimated_cost') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status Layanan</label>
                        <select name="is_active" class="form-select" required>
                            <option value="1" @selected(old('is_active', $serviceType->is_active) == '1')>Aktif</option>
                            <option value="0" @selected(old('is_active', $serviceType->is_active) == '0')>Tidak Aktif</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('admin.service-types.index') }}" class="btn btn-light px-4">Batal</a>
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fas fa-save me-2"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
