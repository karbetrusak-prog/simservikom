
@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <a href="{{ route('admin.technician-availabilities.index') }}" class="text-decoration-none text-muted">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Ketersediaan Teknisi
        </a>
        <h4 class="fw-bold mt-3 mb-1" style="color:#174b35">Tambah Ketersediaan Teknisi</h4>
        <p class="text-muted">Tentukan status ketersediaan teknisi.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white p-4">
            <h6 class="fw-bold mb-0">Formulir Ketersediaan Teknisi</h6>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('admin.technician-availabilities.store') }}" method="POST">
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
                        <label class="form-label fw-semibold">Status Ketersediaan</label>
                        <select name="availability_status"
                            class="form-select @error('availability_status') is-invalid @enderror" required>
                            <option value="">Pilih status</option>
                            <option value="tersedia" @selected(old('availability_status') == 'tersedia')>Tersedia</option>
                            <option value="sedang_bekerja" @selected(old('availability_status') == 'sedang_bekerja')>Sedang Bekerja</option>
                            <option value="tidak_tersedia" @selected(old('availability_status') == 'tidak_tersedia')>Tidak Tersedia</option>
                        </select>
                        @error('availability_status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Catatan</label>
                        <textarea name="notes" rows="4"
                            class="form-control @error('notes') is-invalid @enderror"
                            placeholder="Tambahkan catatan jika diperlukan...">{{ old('notes') }}</textarea>
                        @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('admin.technician-availabilities.index') }}" class="btn btn-light px-4">Batal</a>
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fas fa-save me-2"></i>Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
