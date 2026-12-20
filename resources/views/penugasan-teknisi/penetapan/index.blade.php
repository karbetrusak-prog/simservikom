
@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">

    {{-- HEADER --}}
    <div class="mb-4">
        <h3 class="fw-bold text-success mb-1">
            <i class="bi bi-person-check me-2"></i>
            Penetapan Teknisi
        </h3>

        <p class="text-muted mb-0">
            Pilih permintaan servis dan teknisi berdasarkan keahlian serta ketersediaannya.
        </p>
    </div>

    <div class="row g-4">

        {{-- DAFTAR PERMINTAAN SERVIS --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">
                            Permintaan Servis Belum Ditugaskan
                        </h5>

                        <span class="badge text-bg-success rounded-pill">
                            {{ $permintaan->count() }} Permintaan
                        </span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">

                            <thead class="table-light">
                                <tr>
                                    <th>No. Servis</th>
                                    <th>Pelanggan</th>
                                    <th>Perangkat</th>
                                    <th>Keluhan</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($permintaan as $item)
                                    <tr>
                                        <td class="fw-semibold text-success">
                                            {{ $item->request_code }}
                                        </td>

                                        <td>
                                            {{ $item->nama_pelanggan }}
                                        </td>

                                        <td>
                                            {{ ucfirst(str_replace('_', ' ', $item->device_category)) }}

                                            <br>

                                            <small class="text-muted">
                                                {{ $item->device_brand }}
                                                {{ $item->device_model }}
                                            </small>
                                        </td>

                                        <td class="small">
                                            {{ \Illuminate\Support\Str::limit($item->customer_complaint, 65) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4"
                                            class="text-center text-muted py-4">

                                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>

                                            Tidak ada permintaan yang menunggu penugasan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                </div>
            </div>
        </div>

        {{-- FORM PENETAPAN --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    <h5 class="fw-bold text-success mb-3">
                        <i class="bi bi-person-plus me-2"></i>
                        Form Penetapan Teknisi
                    </h5>

                    <form method="POST"
                          action="{{ route('penugasan-teknisi.penetapan.simpan') }}"
                          id="formPenetapan">

                        @csrf

                        {{-- PERMINTAAN SERVIS --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nomor Permintaan Servis
                            </label>

                            <select name="service_request_id"
                                    class="form-select rounded-3"
                                    required>

                                <option value="">
                                    Pilih permintaan servis
                                </option>

                                @foreach($permintaan as $item)
                                    <option value="{{ $item->id }}"
                                        @selected(old('service_request_id') == $item->id)>

                                        {{ $item->request_code }}
                                        - {{ $item->nama_pelanggan }}
                                        ({{ ucfirst(str_replace('_', ' ', $item->device_category)) }})

                                    </option>
                                @endforeach

                            </select>

                            @error('service_request_id')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>

                        {{-- PILIH TEKNISI --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Pilih Teknisi
                            </label>

                            <select name="technician_id"
                                    id="pilihTeknisi"
                                    class="form-select rounded-3"
                                    required>

                                <option value="">
                                    Pilih teknisi
                                </option>

                                @foreach($teknisi as $item)
                                    <option value="{{ $item->id }}"
                                            data-status="{{ $item->availability_status }}"
                                            data-skill="{{ $item->keahlian ?? '' }}"
                                            @selected(old('technician_id') == $item->id)>

                                        {{ $item->name }}
                                        -
                                        {{ ucwords(str_replace(
                                            '_',
                                            ' ',
                                            $item->availability_status ?? 'belum diatur'
                                        )) }}

                                    </option>
                                @endforeach

                            </select>

                            @error('technician_id')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror

                            {{-- INFORMASI TEKNISI --}}
                            <div id="infoTeknisi"
                                 class="alert alert-light border rounded-3 small mt-3 mb-0">

                                Pilih teknisi untuk melihat keahlian dan status ketersediaan.
                            </div>
                        </div>

                        {{-- CATATAN --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Catatan Penugasan (Opsional)
                            </label>

                            <textarea name="notes"
                                      rows="3"
                                      class="form-control rounded-3"
                                      placeholder="Contoh: Periksa kondisi perangkat terlebih dahulu.">{{ old('notes') }}</textarea>

                            @error('notes')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>

                        {{-- TOMBOL --}}
                        <button type="submit"
                                class="btn btn-success w-100 rounded-3 py-2">

                            <i class="bi bi-check-circle me-1"></i>
                            Tetapkan Teknisi

                        </button>

                    </form>

                </div>
            </div>
        </div>

    </div>
</div>

{{-- NOTIFIKASI --}}
@include('penugasan-teknisi.notifikasi')

@endsection

@push('styles')
<style>
.card {
    transition: transform .22s ease, box-shadow .22s ease;
}

.card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 28px #12321b14 !important;
}

.table-hover tbody tr {
    transition: .18s;
}

.table-hover tbody tr:hover {
    background: #effaf2;
}

.btn {
    transition: .2s;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 14px #08783e24;
}

.form-control:focus,
.form-select:focus {
    border-color: #198754;
    box-shadow: 0 0 0 .2rem rgba(25, 135, 84, .12);
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // INFORMASI TEKNISI
    const select = document.getElementById('pilihTeknisi');
    const info = document.getElementById('infoTeknisi');

    function tampilkanInfo() {

        const option = select.options[select.selectedIndex];

        if (!option || !option.value) {
            info.textContent =
                'Pilih teknisi untuk melihat keahlian dan status ketersediaan.';
            return;
        }

        const keahlian = option.dataset.skill || 'Belum dicatat';
        const status = option.dataset.status || 'Belum diatur';

        info.innerHTML = '';

        const skillElement = document.createElement('div');
        skillElement.innerHTML = '<strong>Keahlian:</strong> ';
        skillElement.appendChild(document.createTextNode(keahlian));

        const statusElement = document.createElement('div');
        statusElement.classList.add('mt-1');
        statusElement.innerHTML = '<strong>Status:</strong> ';
        statusElement.appendChild(document.createTextNode(
            status.replaceAll('_', ' ')
        ));

        info.appendChild(skillElement);
        info.appendChild(statusElement);
    }

    select.addEventListener('change', tampilkanInfo);
    tampilkanInfo();

    // KONFIRMASI PENETAPAN
    const form = document.getElementById('formPenetapan');

    form.addEventListener('submit', function (event) {

        event.preventDefault();

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        Swal.fire({
            title: 'Tetapkan teknisi?',
            text: 'Pastikan permintaan servis dan teknisi yang dipilih sudah benar.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Tetapkan',
            cancelButtonText: 'Periksa Lagi',
            confirmButtonColor: '#08783e',
            cancelButtonColor: '#6c757d',
            reverseButtons: true
        }).then(function (result) {

            if (result.isConfirmed) {
                HTMLFormElement.prototype.submit.call(form);
            }

        });

    });

});
</script>
@endpush
