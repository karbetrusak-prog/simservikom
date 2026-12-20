
@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <a href="{{ route('admin.service-procedures.index') }}" class="text-decoration-none text-muted">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Prosedur
        </a>
        <h4 class="fw-bold mt-3 mb-1" style="color:#174b35">Edit Prosedur Layanan</h4>
        <p class="text-muted">Perbarui informasi tahapan prosedur servis.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white p-4">
            <h6 class="fw-bold mb-0">Formulir Edit Prosedur</h6>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.service-procedures.update', $serviceProcedure->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Judul Prosedur</label>
                        <input type="text" name="title"
                            value="{{ old('title', $serviceProcedure->title) }}"
                            class="form-control @error('title') is-invalid @enderror" required>
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Deskripsi Prosedur</label>
                        <textarea name="description" rows="5"
                            class="form-control @error('description') is-invalid @enderror"
                            required>{{ old('description', $serviceProcedure->description) }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Urutan Prosedur</label>
                        <input type="number" name="sequence_no" min="1"
                            value="{{ old('sequence_no', $serviceProcedure->sequence_no) }}"
                            class="form-control @error('sequence_no') is-invalid @enderror" required>
                        @error('sequence_no') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status Prosedur</label>
                        <select name="is_active" class="form-select" required>
                            <option value="1" @selected(old('is_active', $serviceProcedure->is_active) == '1')>Aktif</option>
                            <option value="0" @selected(old('is_active', $serviceProcedure->is_active) == '0')>Tidak Aktif</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('admin.service-procedures.index') }}" class="btn btn-light px-4">Batal</a>
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fas fa-save me-2"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
