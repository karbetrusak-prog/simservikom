@extends('layouts.app')

@section('content')

<style>
    .estimasi-create {
        padding: 20px 10px;
        animation: masukHalaman .45s ease;
    }

    @keyframes masukHalaman {
        from { opacity: 0; transform: translateY(15px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .estimate-card {
        max-width: 1050px;
        border: 1px solid #edf0ee;
        border-radius: 18px;
        overflow: hidden;
        transition: .3s ease;
        box-shadow: 0 5px 20px rgba(0,0,0,.05);
    }

    .estimate-card:hover {
        box-shadow: 0 12px 30px rgba(7,131,79,.10);
        transform: translateY(-3px);
    }

    .estimate-heading {
        color: #17315c;
        font-weight: 800;
        letter-spacing: -.4px;
    }

    .estimate-icon {
        width: 58px;
        height: 58px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e5f5ed;
        color: #07834f;
        font-size: 28px;
        transition: .35s ease;
    }

    .estimate-card:hover .estimate-icon {
        transform: rotate(-8deg) scale(1.08);
        box-shadow: 0 6px 15px rgba(7,131,79,.15);
    }

    .estimate-input {
        border: 1px solid #dce4df;
        border-radius: 9px;
        padding: 10px 12px;
        transition: .25s ease;
    }

    .estimate-input:hover {
        border-color: #07834f;
        box-shadow: 0 3px 10px rgba(7,131,79,.07);
    }

    .estimate-input:focus {
        border-color: #07834f;
        box-shadow: 0 0 0 4px rgba(7,131,79,.12);
    }

    .estimate-input:read-only {
        background: #f5f8f6;
    }

    .estimate-table {
        border-color: #e2e8e4;
    }

    .estimate-table thead th {
        background: #edf2f7;
        color: #26384b;
        white-space: nowrap;
        font-size: 13px;
        padding: 12px 9px;
    }

    .estimate-table tbody tr {
        transition: background .2s ease;
    }

    .estimate-table tbody tr:hover {
        background: #f5fbf7;
    }

    .estimate-table td {
        padding: 8px;
        vertical-align: middle;
    }

    .estimate-total {
        background: #d9f5e5;
        border: 1px solid #c3ebd3;
        border-radius: 11px;
        font-weight: 750;
        color: #075d38;
        transition: .25s ease;
    }

    .estimate-total:hover {
        box-shadow: 0 5px 15px rgba(7,131,79,.10);
    }

    .btn-estimate {
        background: #07834f;
        color: white;
        border: none;
        border-radius: 9px;
        padding: 10px 17px;
        font-weight: 600;
        transition: .25s ease;
    }

    .btn-estimate:hover {
        background: #056b40;
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(7,131,79,.20);
    }

    .btn-estimate:active {
        transform: scale(.97);
    }

    .btn-cancel {
        border-radius: 9px;
        padding: 10px 17px;
        transition: .25s ease;
    }

    .btn-cancel:hover {
        transform: translateY(-2px);
    }

    .btn-delete {
        transition: .2s ease;
    }

    .btn-delete:hover {
        transform: scale(1.1);
    }

    .estimate-label {
        color: #26384b;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .section-estimate {
        font-size: 14px;
        font-weight: 750;
        color: #173b2c;
        margin-bottom: 12px;
    }

    @media(max-width:768px) {
        .estimate-card .card-body { padding: 20px !important; }
        .estimate-heading { font-size: 19px; }
        .estimate-table { min-width: 750px; }
    }
</style>

<div class="container-fluid estimasi-create">

    <div class="card estimate-card shadow-sm mx-auto">

        <div class="card-body p-4">

            {{-- HEADER --}}
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="estimate-icon">
                    <i class="bi bi-calculator-fill"></i>
                </div>
                <div>
                    <h4 class="estimate-heading mb-1">
                        Membuat Estimasi Biaya Servis
                    </h4>
                    <small class="text-muted">
                        Buat estimasi biaya servis sesuai kebutuhan pelanggan.
                    </small>
                </div>
            </div>

            {{-- ERROR VALIDASI --}}
            @if ($errors->any())
                <div class="alert alert-danger rounded-3 shadow-sm">
                    <div class="fw-bold mb-2">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>
                        Periksa kembali data berikut:
                    </div>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="formEstimasi"
                  action="{{ route('estimasi-biaya.store') }}"
                  method="POST">

                @csrf

                {{-- NOMOR SERVIS --}}
                <div class="mb-4">
                    <label class="estimate-label">
                        Nomor Servis <span class="text-danger">*</span>
                    </label>

                    <div class="input-group">
                        <select name="service_request_id"
                                id="service_request_id"
                                class="form-select estimate-input"
                                required>

                            <option value="">Pilih Nomor Servis</option>

                            @foreach ($permintaan as $p)
                                <option value="{{ $p->id }}"
                                    data-perangkat="{{ $p->device_brand ?? '-' }} {{ $p->device_model ?? '' }}"
                                    data-diagnosis="{{ $p->diagnosis_result ?? '-' }}"
                                    data-diagnosis-id="{{ $p->diagnosis_id }}"
                                    data-status="{{ $p->request_status }}"
                                    {{ old('service_request_id', $serviceRequestId) == $p->id ? 'selected' : '' }}>

                                    {{ $p->request_code }}
                                    - {{ $p->device_brand ?? '-' }} {{ $p->device_model ?? '' }}
                                    ({{ ucwords(str_replace('_', ' ', $p->request_status)) }})

                                </option>
                            @endforeach
                        </select>

                        <button type="button"
                                class="btn btn-estimate"
                                onclick="tampilkanDiagnosis()"
                                title="Tampilkan informasi diagnosis">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>

                    <small class="text-muted d-block mt-1">
                        Daftar hanya menampilkan pengajuan berstatus
                        <strong>Dalam Diagnosis</strong>,
                        <strong>Menunggu Estimasi</strong>,
                        <strong>Menunggu Persetujuan</strong>,
                        <strong>Diterima</strong>, dan
                        <strong>Dalam Pengerjaan</strong>.
                    </small>
                </div>

                <input type="hidden"
                       name="diagnosis_id"
                       id="diagnosis_id"
                       value="{{ old('diagnosis_id') }}">

                {{-- INFORMASI PERANGKAT --}}
                <div class="section-estimate">
                    <i class="bi bi-pc-display me-1"></i>
                    Informasi Perangkat dan Diagnosis
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="estimate-label">Perangkat</label>
                        <input type="text"
                               id="perangkat"
                               class="form-control estimate-input"
                               placeholder="Informasi perangkat"
                               readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="estimate-label">Hasil Diagnosis</label>
                        <textarea id="diagnosis"
                                  class="form-control estimate-input"
                                  rows="1"
                                  placeholder="Hasil diagnosis"
                                  readonly></textarea>
                    </div>
                </div>

                {{-- RINCIAN ESTIMASI --}}
                <div class="section-estimate">
                    <i class="bi bi-list-check me-1"></i>
                    Rincian Estimasi Biaya
                </div>

                <div class="table-responsive mb-3">
                    <table class="table table-bordered align-middle estimate-table"
                           id="tabelRincian">

                        <thead>
                            <tr>
                                <th width="45">No.</th>
                                <th>Nama Rincian</th>
                                <th width="135">Jenis</th>
                                <th width="90">Jumlah</th>
                                <th width="155">Harga Satuan</th>
                                <th width="155">Subtotal</th>
                                <th width="55">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @php
                                $jumlahBaris = count(old('item_name', ['']));
                                $oldItems = old('item_name', ['']);
                                $oldQty = old('quantity', [1]);
                                $oldPrice = old('unit_price', [0]);
                                $oldType = old('item_type', ['jasa']);
                            @endphp

                            @for ($i = 0; $i < $jumlahBaris; $i++)
                                <tr>
                                    <td class="nomor text-center">{{ $i + 1 }}</td>

                                    <td>
                                        <input type="text"
                                               name="item_name[]"
                                               class="form-control form-control-sm estimate-input"
                                               value="{{ $oldItems[$i] ?? '' }}"
                                               required>
                                        <input type="hidden"
                                               name="item_notes[]"
                                               value="{{ old('item_notes.'.$i) }}">
                                    </td>

                                    <td>
                                        <select name="item_type[]"
                                                class="form-select form-select-sm estimate-input">
                                            <option value="jasa" {{ ($oldType[$i] ?? '') == 'jasa' ? 'selected' : '' }}>Jasa</option>
                                            <option value="komponen" {{ ($oldType[$i] ?? '') == 'komponen' ? 'selected' : '' }}>Komponen</option>
                                            <option value="lainnya" {{ ($oldType[$i] ?? '') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                                        </select>
                                    </td>

                                    <td>
                                        <input type="number"
                                               name="quantity[]"
                                               min="1"
                                               class="form-control form-control-sm jumlah estimate-input"
                                               value="{{ $oldQty[$i] ?? 1 }}"
                                               required>
                                    </td>

                                    <td>
                                        <input type="text"
                                               inputmode="numeric"
                                               name="unit_price[]"
                                               class="form-control form-control-sm harga estimate-input"
                                               value="{{ number_format((int) ($oldPrice[$i] ?? 0), 0, ',', '.') }}"
                                               required>
                                        <input type="hidden" name="unit_price_raw[]" class="harga-raw">
                                    </td>

                                    <td class="subtotal text-end">Rp 0</td>

                                    <td class="text-center">
                                        <button type="button"
                                                class="btn btn-sm btn-danger btn-delete"
                                                onclick="hapusBaris(this)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>

                <button type="button"
                        class="btn btn-sm btn-estimate mb-4"
                        onclick="tambahBaris()">
                    <i class="bi bi-plus-lg me-1"></i>
                    Tambah Rincian
                </button>

                {{-- BIAYA --}}
                <div class="section-estimate">
                    <i class="bi bi-cash-stack me-1"></i>
                    Rincian Biaya dan Waktu Pengerjaan
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="estimate-label">Biaya Jasa</label>
                        <input type="text"
                               inputmode="numeric"
                               name="labor_cost"
                               id="labor_cost"
                               class="form-control estimate-input"
                               value="{{ number_format((int) old('labor_cost', 0), 0, ',', '.') }}"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="estimate-label">Biaya Lainnya</label>
                        <input type="text"
                               inputmode="numeric"
                               name="other_cost"
                               id="other_cost"
                               class="form-control estimate-input"
                               value="{{ number_format((int) old('other_cost', 0), 0, ',', '.') }}"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="estimate-label">Estimasi Waktu Pengerjaan</label>
                        <input type="text"
                               name="estimated_duration"
                               class="form-control estimate-input"
                               value="{{ old('estimated_duration') }}"
                               placeholder="Contoh: 2 hari"
                               maxlength="60"
                               required>
                    </div>
                </div>

                {{-- TOTAL --}}
                <div class="d-flex justify-content-between align-items-center estimate-total p-3 mb-4">
                    <span>
                        <i class="bi bi-calculator me-1"></i>
                        Total Estimasi
                    </span>
                    <span id="totalEstimasi">Rp 0</span>
                </div>

                {{-- CATATAN --}}
                <div class="mb-4">
                    <label class="estimate-label">Catatan (Opsional)</label>
                    <textarea name="notes"
                              class="form-control estimate-input"
                              rows="2"
                              placeholder="Masukkan catatan tambahan...">{{ old('notes') }}</textarea>
                </div>

                {{-- TOMBOL --}}
                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ route('estimasi-biaya.index') }}"
                       class="btn btn-light border btn-cancel">
                        <i class="bi bi-x-lg me-1"></i>
                        Batal
                    </a>

                    <button type="submit" class="btn btn-estimate">
                        <i class="bi bi-check-lg me-1"></i>
                        Simpan Estimasi
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<script>
// Bersihkan angka dari titik/koma menjadi integer murni
function parseRupiah(val) {
    if (val === null || val === undefined) return 0;
    const bersih = String(val).replace(/[^0-9]/g, '');
    return parseInt(bersih, 10) || 0;
}

// Format angka ke format ribuan Indonesia
function formatRupiahInput(val) {
    const angka = parseRupiah(val);
    return angka ? angka.toLocaleString('id-ID') : '0';
}

function rupiah(angka) {
    const n = Number(angka || 0);
    return 'Rp ' + n.toLocaleString('id-ID');
}

function tampilkanDiagnosis() {
    const select = document.getElementById('service_request_id');
    const option = select.options[select.selectedIndex];

    if (!option.value) {
        document.getElementById('perangkat').value = '';
        document.getElementById('diagnosis').value = '';
        document.getElementById('diagnosis_id').value = '';
        return;
    }

    document.getElementById('perangkat').value = option.dataset.perangkat || '';
    document.getElementById('diagnosis').value = option.dataset.diagnosis || '';
    document.getElementById('diagnosis_id').value = option.dataset.diagnosisId || '';
}

function hitungTotal() {
    let totalItem = 0;

    document.querySelectorAll('#tabelRincian tbody tr').forEach(row => {
        const jumlah = Number(row.querySelector('.jumlah').value) || 0;
        const harga = parseRupiah(row.querySelector('.harga').value);
        const subtotal = jumlah * harga;

        row.querySelector('.subtotal').textContent = rupiah(subtotal);
        totalItem += subtotal;
    });

    const jasa = parseRupiah(document.getElementById('labor_cost').value);
    const lainnya = parseRupiah(document.getElementById('other_cost').value);

    document.getElementById('totalEstimasi').textContent =
        rupiah(totalItem + jasa + lainnya);

    document.querySelectorAll('#tabelRincian tbody tr').forEach((row, i) => {
        row.querySelector('.nomor').textContent = i + 1;
    });
}

function tambahBaris() {
    const tbody = document.querySelector('#tabelRincian tbody');
    const row = document.createElement('tr');

    row.innerHTML = `
        <td class="nomor text-center"></td>
        <td>
            <input type="text" name="item_name[]" class="form-control form-control-sm estimate-input" required>
            <input type="hidden" name="item_notes[]" value="">
        </td>
        <td>
            <select name="item_type[]" class="form-select form-select-sm estimate-input">
                <option value="jasa">Jasa</option>
                <option value="komponen">Komponen</option>
                <option value="lainnya">Lainnya</option>
            </select>
        </td>
        <td>
            <input type="number" name="quantity[]" min="1" value="1"
                   class="form-control form-control-sm jumlah estimate-input" required>
        </td>
        <td>
            <input type="text" inputmode="numeric" name="unit_price[]" value="0"
                   class="form-control form-control-sm harga estimate-input" required>
            <input type="hidden" name="unit_price_raw[]" class="harga-raw">
        </td>
        <td class="subtotal text-end">Rp 0</td>
        <td class="text-center">
            <button type="button" class="btn btn-sm btn-danger btn-delete"
                    onclick="hapusBaris(this)">
                <i class="bi bi-trash"></i>
            </button>
        </td>
    `;

    tbody.appendChild(row);
    hitungTotal();
}

function hapusBaris(button) {
    const tbody = document.querySelector('#tabelRincian tbody');

    if (tbody.rows.length <= 1) {
        Swal.fire({
            title: 'Tidak dapat dihapus',
            text: 'Minimal harus ada satu rincian biaya.',
            icon: 'warning',
            confirmButtonColor: '#198754',
            borderRadius: '20px'
        });
        return;
    }

    button.closest('tr').remove();
    hitungTotal();
}

// Saat user mengetik pada input harga (rincian, labor, other)
document.addEventListener('input', function(e) {
    if (e.target.matches('.harga, #labor_cost, #other_cost')) {
        e.target.value = formatRupiahInput(e.target.value);
    }
    if (e.target.matches('.jumlah, .harga, #labor_cost, #other_cost')) {
        hitungTotal();
    }
});

document.getElementById('service_request_id').addEventListener('change', tampilkanDiagnosis);

document.addEventListener('DOMContentLoaded', function() {
    tampilkanDiagnosis();
    hitungTotal();

    // Saat submit, pastikan semua input harga yang tampil diganti ke angka mentah (tanpa titik)
    const form = document.getElementById('formEstimasi');

    form.addEventListener('submit', function(event) {
        event.preventDefault();

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        if (!document.getElementById('diagnosis_id').value) {
            Swal.fire({
                title: 'Diagnosis Belum Tersedia',
                text: 'Pilih nomor servis yang memiliki hasil diagnosis.',
                icon: 'warning',
                confirmButtonColor: '#198754',
                borderRadius: '20px'
            });
            return;
        }

        // Bersihkan format harga sebelum submit
        document.querySelectorAll('.harga, #labor_cost, #other_cost').forEach(input => {
            input.value = parseRupiah(input.value);
        });

        Swal.fire({
            title: 'Simpan Estimasi Biaya?',
            text: 'Pastikan nomor servis dan seluruh rincian biaya sudah benar.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#07834f',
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

@if(session('status'))
document.addEventListener('DOMContentLoaded', function() {
    Swal.fire({
        title: @json(session('status')['judul']),
        text: @json(session('status')['pesan']),
        icon: @json(session('status')['icon']),
        confirmButtonText: 'Oke, Mengerti',
        confirmButtonColor: '#07834f',
        borderRadius: '20px',
        backdrop: 'rgba(15, 23, 42, 0.35)'
    });
});
@endif
</script>

@endsection