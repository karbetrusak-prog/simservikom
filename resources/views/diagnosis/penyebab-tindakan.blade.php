
@extends('layouts.app')

@section('content')

<div class="container-fluid py-4 halaman-tindakan">

    {{-- Header --}}
    <div class="mb-4">
        <a href="{{ route('diagnosis.index') }}" class="kembali-diagnosis">
            <i class="bi bi-arrow-left"></i> Kembali ke Diagnosis
        </a>

        <h4 class="fw-bold mt-3 mb-1">Catat Penyebab dan Tindakan Perbaikan</h4>
        <p class="text-muted mb-0">
            Masukkan penyebab kerusakan dan tindakan perbaikan yang disarankan.
        </p>
    </div>

    {{-- Form --}}
    <div class="card card-tindakan border-0">

        <div class="card-header bg-white border-0 px-4 pt-4">
            <div class="d-flex align-items-center gap-3">
                <div class="icon-tindakan">
                    <i class="bi bi-tools"></i>
                </div>

                <div>
                    <h5 class="fw-bold mb-1">Form Penyebab dan Tindakan</h5>
                    <small class="text-muted">
                        Lengkapi informasi berdasarkan hasil diagnosis perangkat.
                    </small>
                </div>
            </div>
        </div>

        <div class="card-body p-4">

            <form id="formTindakan"
                  action="{{ route('diagnosis.tindakan.simpan') }}"
                  method="POST">

                @csrf

                {{-- Nomor Servis --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        No. Permintaan Servis <span class="text-danger">*</span>
                    </label>

                    <select name="service_request_id"
                            class="form-select input-tindakan @error('service_request_id') is-invalid @enderror"
                            required>

                        <option value="">-- Pilih Nomor Servis --</option>

                        @foreach($permintaan as $item)
                            <option value="{{ $item->id }}"
                                {{ old('service_request_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->request_code }} -
                                {{ $item->device_brand }} {{ $item->device_model }}
                            </option>
                        @endforeach

                    </select>

                    @error('service_request_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Penyebab Kerusakan --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Penyebab Kerusakan <span class="text-danger">*</span>
                    </label>

                    <textarea
                        name="damage_cause"
                        rows="4"
                        class="form-control input-tindakan @error('damage_cause') is-invalid @enderror"
                        placeholder="Tuliskan penyebab kerusakan berdasarkan hasil diagnosis..."
                        required>{{ old('damage_cause') }}</textarea>

                    @error('damage_cause')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tindakan Perbaikan --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Tindakan Perbaikan yang Disarankan <span class="text-danger">*</span>
                    </label>

                    <textarea
                        name="recommended_action"
                        rows="4"
                        class="form-control input-tindakan @error('recommended_action') is-invalid @enderror"
                        placeholder="Tuliskan tindakan perbaikan yang disarankan..."
                        required>{{ old('recommended_action') }}</textarea>

                    @error('recommended_action')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tombol --}}
                <div class="d-flex justify-content-end gap-2 pt-3 border-top">

                    <a href="{{ route('diagnosis.index') }}"
                       class="btn btn-secondary btn-aksi">
                        <i class="bi bi-x-circle me-1"></i>
                        Batal
                    </a>

                    <button type="submit"
                            class="btn btn-success btn-aksi">
                        <i class="bi bi-save me-1"></i>
                        Simpan Tindakan
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

{{-- Notifikasi Berhasil --}}
@if(session('status'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    Swal.fire({
        title: @json(session('status')['judul']),
        text: @json(session('status')['pesan']),
        icon: @json(session('status')['icon']),
        confirmButtonText: 'Oke, Mengerti',
        confirmButtonColor: '#198754',
        borderRadius: '20px',
        backdrop: 'rgba(15, 23, 42, 0.35)'
    });
});
</script>
@endif

{{-- Konfirmasi Simpan --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('formTindakan');

    form.addEventListener('submit', function (event) {

        event.preventDefault();

        Swal.fire({
            title: 'Simpan Tindakan Perbaikan?',
            text: 'Pastikan penyebab kerusakan dan tindakan perbaikan sudah benar.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#198754',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Simpan',
            cancelButtonText: 'Periksa Kembali',
            borderRadius: '20px',
            backdrop: 'rgba(15, 23, 42, 0.35)'
        }).then((result) => {

            if (result.isConfirmed) {
                HTMLFormElement.prototype.submit.call(form);
            }

        });

    });

});
</script>

<style>
/* Halaman */
.halaman-tindakan {
    animation: munculHalaman .45s ease;
}

@keyframes munculHalaman {
    from {
        opacity: 0;
        transform: translateY(12px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Link kembali */
.kembali-diagnosis {
    color: #198754;
    text-decoration: none;
    font-weight: 600;
    transition: .25s;
}

.kembali-diagnosis:hover {
    color: #146c43;
    margin-left: 5px;
}

/* Card */
.card-tindakan {
    border-radius: 18px;
    box-shadow: 0 5px 25px rgba(0,0,0,.06);
    transition: .3s ease;
}

.card-tindakan:hover {
    box-shadow: 0 10px 30px rgba(25,135,84,.10);
}

/* Icon */
.icon-tindakan {
    width: 50px;
    height: 50px;
    border-radius: 14px;
    background: #e8f5ed;
    color: #198754;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 23px;
    transition: .3s;
}

.card-tindakan:hover .icon-tindakan {
    transform: rotate(-8deg) scale(1.07);
}

/* Input */
.input-tindakan {
    border: 1px solid #dee2e6;
    border-radius: 10px;
    padding: 12px 14px;
    transition: .25s ease;
}

.input-tindakan:hover {
    border-color: #198754;
    box-shadow: 0 3px 10px rgba(25,135,84,.07);
}

.input-tindakan:focus {
    border-color: #198754;
    box-shadow: 0 0 0 4px rgba(25,135,84,.13);
}

/* Tombol */
.btn-aksi {
    border-radius: 10px;
    padding: 10px 20px;
    transition: .25s ease;
}

.btn-aksi:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 13px rgba(0,0,0,.12);
}

.btn-aksi:active {
    transform: scale(.97);
}
</style>

@endsection
