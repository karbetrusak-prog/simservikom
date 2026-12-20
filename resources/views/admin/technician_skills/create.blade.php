
@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <a href="{{ route('admin.technician-skills.index') }}" class="text-decoration-none text-muted">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Keahlian Teknisi
        </a>
        <h4 class="fw-bold mt-3 mb-1" style="color:#174b35">Tambah Keahlian Teknisi</h4>
        <p class="text-muted">Masukkan informasi kemampuan dan spesialisasi teknisi.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white p-4">
            <h6 class="fw-bold mb-0">Formulir Keahlian Teknisi</h6>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('admin.technician-skills.store') }}" method="POST">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Pilih Teknisi</label>
                        <select name="technician_id"
                            class="form-select @error('technician_id') is-invalid @enderror" required>
                            <option value="">Pilih teknisi</option>
                            @foreach($technicians as $technician)
                                <option value="{{ $technician->id }}"
                                    @selected(old('technician_id') == $technician->id)>
                                    {{ $technician->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('technician_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Keahlian</label>
                        <input type="text" name="skill_name"
                            value="{{ old('skill_name') }}"
                            class="form-control @error('skill_name') is-invalid @enderror"
                            placeholder="Contoh: Perbaikan Laptop" required>
                        @error('skill_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Deskripsi Keahlian</label>
                        <textarea name="skill_description" rows="5"
                            class="form-control @error('skill_description') is-invalid @enderror"
                            placeholder="Jelaskan kemampuan atau spesialisasi teknisi...">{{ old('skill_description') }}</textarea>
                        @error('skill_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('admin.technician-skills.index') }}" class="btn btn-light px-4">Batal</a>
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fas fa-save me-2"></i>Simpan Keahlian
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
