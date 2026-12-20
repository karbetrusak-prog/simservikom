{{-- resources/views/dashboard/kasir.blade.php --}}
@extends('layouts.app')

@section('content')
@php
    use Illuminate\Support\Facades\DB;

    /*
     * Query dashboard menggunakan kolom yang sudah terlihat pada struktur database:
     * invoices, service_requests, users, payments.
     * Jika layout app.blade.php sudah menyediakan @yield('content'), halaman ini langsung tampil.
     */
    $tagihan = DB::table('invoices')
        ->join('service_requests', 'invoices.service_request_id', '=', 'service_requests.id')
        ->join('users', 'service_requests.customer_id', '=', 'users.id')
        ->select(
            'invoices.id',
            'invoices.invoice_code',
            'invoices.total_amount',
            'invoices.invoice_status',
            'invoices.issued_at',
            'service_requests.request_code',
            'service_requests.device_category',
            'service_requests.device_brand',
            'service_requests.device_model',
            'users.name as customer_name'
        )
        ->whereNotIn('invoices.invoice_status', ['draft', 'dibatalkan'])
        ->orderByDesc('invoices.issued_at')
        ->get();

    $riwayatPembayaran = DB::table('payments')
        ->join('invoices', 'payments.invoice_id', '=', 'invoices.id')
        ->join('service_requests', 'invoices.service_request_id', '=', 'service_requests.id')
        ->join('users', 'service_requests.customer_id', '=', 'users.id')
        ->select(
            'payments.id',
            'payments.payment_code',
            'payments.amount',
            'payments.payment_method',
            'payments.payment_date',
            'payments.payment_status',
            'invoices.invoice_code',
            'service_requests.request_code',
            'users.name as customer_name'
        )
        ->orderByDesc('payments.payment_date')
        ->limit(8)
        ->get();

    $jumlahTagihan = $tagihan->count();
    $jumlahMenunggu = $tagihan->whereIn('invoice_status', ['belum_dibayar', 'sebagian'])->count();
    $jumlahLunas = $tagihan->where('invoice_status', 'lunas')->count();
    $totalPembayaranTerverifikasi = DB::table('payments')
        ->where('payment_status', 'terverifikasi')
        ->sum('amount');

    $formatRupiah = fn ($nominal) => 'Rp ' . number_format((float) $nominal, 0, ',', '.');
@endphp

<style>
    .kasir-dashboard {
        --kasir-green: #198754;
        --kasir-green-dark: #146c43;
        --kasir-ink: #1f2937;
        --kasir-muted: #6b7280;
        --kasir-border: #e5e7eb;
        padding: 24px;
        color: var(--kasir-ink);
        background: #f5f7fb;
        min-height: calc(100vh - 80px);
        font-family: inherit;
    }
    .kasir-dashboard * { box-sizing: border-box; }
    .kasir-heading {
        display:flex; justify-content:space-between; align-items:center; gap:16px;
        flex-wrap:wrap; margin-bottom:22px;
    }
    .kasir-heading h1 { font-size:clamp(1.45rem, 2vw, 2rem); font-weight:800; margin:0; letter-spacing:-.5px; }
    .kasir-heading p { margin:6px 0 0; color:var(--kasir-muted); }
    .kasir-user-chip {
        display:flex; align-items:center; gap:10px; padding:10px 14px;
        background:#fff; border:1px solid var(--kasir-border); border-radius:14px;
        box-shadow:0 3px 12px rgba(15,23,42,.04);
    }
    .kasir-user-chip .avatar {
        width:38px;height:38px;border-radius:12px;display:grid;place-items:center;
        color:#fff;background:linear-gradient(135deg,#0d6efd,#6610f2);
    }
    .kasir-stats { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:16px; margin-bottom:22px; }
    .kasir-stat {
        background:#fff;border:1px solid var(--kasir-border);border-radius:16px;padding:18px;
        display:flex;align-items:center;gap:14px;box-shadow:0 4px 14px rgba(15,23,42,.035);
        transition:transform .22s ease,box-shadow .22s ease;
    }
    .kasir-stat:hover { transform:translateY(-4px);box-shadow:0 12px 24px rgba(15,23,42,.09); }
    .kasir-stat-icon { width:48px;height:48px;border-radius:14px;display:grid;place-items:center;font-size:1.15rem;flex-shrink:0; }
    .kasir-stat-label { font-size:.82rem;color:var(--kasir-muted);margin-bottom:4px; }
    .kasir-stat-value { font-size:1.35rem;font-weight:800;line-height:1.2; }
    .kasir-work-grid { display:grid;grid-template-columns:minmax(0,1.25fr) minmax(320px,.9fr);gap:18px;margin-bottom:20px; }
    .kasir-panel { background:#fff;border:1px solid var(--kasir-border);border-radius:16px;box-shadow:0 4px 14px rgba(15,23,42,.035);overflow:hidden; }
    .kasir-panel-header { display:flex;align-items:center;justify-content:space-between;gap:12px;padding:18px 20px;border-bottom:1px solid #eef0f4;flex-wrap:wrap; }
    .kasir-panel-header h2 { font-size:1.05rem;font-weight:800;margin:0; }
    .kasir-panel-header p { margin:4px 0 0;font-size:.82rem;color:var(--kasir-muted); }
    .kasir-panel-body { padding:18px 20px; }
    .kasir-toolbar { display:flex;gap:10px;margin-bottom:14px;flex-wrap:wrap; }
    .kasir-search { position:relative;flex:1;min-width:180px; }
    .kasir-search i { position:absolute;left:13px;top:50%;transform:translateY(-50%);color:#64748b; }
    .kasir-search input { padding-left:38px; }
    .kasir-dashboard .form-control,.kasir-dashboard .form-select {
        border:1px solid #dce1e8;border-radius:10px;padding:10px 12px;min-height:42px;
        transition:border-color .2s,box-shadow .2s,transform .2s;
    }
    .kasir-dashboard .form-control:hover,.kasir-dashboard .form-select:hover { border-color:#9ca3af;transform:translateY(-1px); }
    .kasir-dashboard .form-control:focus,.kasir-dashboard .form-select:focus { border-color:#198754;box-shadow:0 0 0 .2rem rgba(25,135,84,.12); }
    .kasir-table-wrap { overflow-x:auto;border:1px solid #edf0f4;border-radius:12px; }
    .kasir-table { width:100%;border-collapse:separate;border-spacing:0;min-width:620px;margin:0; }
    .kasir-table thead th { background:#f3f6fa;color:#475569;font-size:.75rem;font-weight:800;text-transform:uppercase;letter-spacing:.35px;padding:12px 13px;white-space:nowrap;border-bottom:1px solid #e5eaf0; }
    .kasir-table tbody td { padding:12px 13px;border-bottom:1px solid #edf0f4;font-size:.84rem;vertical-align:middle; }
    .kasir-table tbody tr:last-child td { border-bottom:0; }
    .kasir-table tbody tr { transition:background .18s,transform .18s; }
    .kasir-table tbody tr:hover { background:#f8fafc; }
    .kasir-table .money { font-weight:800;white-space:nowrap; }
    .kasir-code { font-weight:800;color:#334155; }
    .kasir-device { color:#64748b;font-size:.78rem;margin-top:3px; }
    .kasir-status { display:inline-flex;align-items:center;gap:6px;border-radius:999px;padding:5px 9px;font-size:.72rem;font-weight:800;white-space:nowrap; }
    .kasir-status::before { content:"";width:6px;height:6px;border-radius:50%;background:currentColor; }
    .status-lunas,.status-terverifikasi { color:#15803d;background:#dcfce7; }
    .status-belum,.status-menunggu { color:#b45309;background:#fef3c7; }
    .status-sebagian { color:#1d4ed8;background:#dbeafe; }
    .status-ditolak,.status-batal { color:#b91c1c;background:#fee2e2; }
    .status-other { color:#475569;background:#e2e8f0; }
    .kasir-btn { display:inline-flex;align-items:center;justify-content:center;gap:7px;border:0;border-radius:10px;padding:9px 13px;font-size:.82rem;font-weight:700;text-decoration:none;cursor:pointer;transition:transform .2s,box-shadow .2s,filter .2s; }
    .kasir-btn:hover { transform:translateY(-2px);box-shadow:0 7px 15px rgba(15,23,42,.13);filter:brightness(1.04); }
    .kasir-btn:active { transform:scale(.97); }
    .kasir-btn-primary { color:#fff;background:linear-gradient(135deg,#198754,#20a464); }
    .kasir-btn-blue { color:#fff;background:linear-gradient(135deg,#0d6efd,#3b82f6); }
    .kasir-btn-gray { color:#334155;background:#e9eef5; }
    .kasir-btn-outline { color:#198754;background:#fff;border:1px solid #b7dfc8; }
    .kasir-detail-row { display:flex;justify-content:space-between;gap:12px;padding:10px 0;border-bottom:1px dashed #e5e7eb;font-size:.85rem; }
    .kasir-detail-row:last-child { border-bottom:0; }
    .kasir-detail-row span { color:#64748b; }
    .kasir-detail-row strong { text-align:right;max-width:65%;overflow-wrap:anywhere; }
    .kasir-detail-total { margin-top:14px;padding:15px;border-radius:13px;background:linear-gradient(135deg,#ecfdf5,#f0fdf4);border:1px solid #bbf7d0; }
    .kasir-detail-total small { color:#15803d;font-weight:700; }
    .kasir-detail-total strong { display:block;font-size:1.45rem;color:#166534;margin-top:4px; }
    .kasir-empty { padding:28px 15px;text-align:center;color:#94a3b8; }
    .kasir-empty i { display:block;font-size:2rem;margin-bottom:9px;color:#cbd5e1; }
    .kasir-history { margin-top:20px; }
    .kasir-alert { border-radius:12px;padding:12px 15px;margin-bottom:16px;border:1px solid transparent;animation:kasirFade .35s ease; }
    @keyframes kasirFade { from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:translateY(0)} }
    @media(max-width:1100px) { .kasir-stats{grid-template-columns:repeat(2,minmax(0,1fr));}.kasir-work-grid{grid-template-columns:1fr;} }
    @media(max-width:600px) { .kasir-dashboard{padding:14px;}.kasir-stats{grid-template-columns:1fr;gap:10px;}.kasir-panel-header,.kasir-panel-body{padding:14px;}.kasir-stat-value{font-size:1.2rem;} }
    @media(prefers-reduced-motion:reduce) { .kasir-dashboard *{transition:none!important;animation:none!important;} }
</style>

<div class="kasir-dashboard">
    <div class="kasir-heading">
        <div>
            <h1><i class="fas fa-cash-register text-success me-2"></i>Dashboard Kasir</h1>
            <p>Ringkasan tagihan, pencatatan pembayaran, dan riwayat transaksi servis.</p>
        </div>
        <div class="kasir-user-chip">
            <div class="avatar"><i class="fas fa-user-tie"></i></div>
            <div>
                <div class="fw-bold">{{ auth()->user()->name ?? 'Kasir' }}</div>
                <small class="text-muted">Petugas Pembayaran</small>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="kasir-alert alert alert-success"><i class="fas fa-circle-check me-2"></i>{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="kasir-alert alert alert-danger"><i class="fas fa-circle-exclamation me-2"></i>{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="kasir-alert alert alert-danger">
            <i class="fas fa-triangle-exclamation me-2"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <div class="kasir-stats">
        <div class="kasir-stat">
            <div class="kasir-stat-icon" style="background:#e0f2fe;color:#0284c7"><i class="fas fa-file-invoice-dollar"></i></div>
            <div><div class="kasir-stat-label">Tagihan Aktif</div><div class="kasir-stat-value">{{ number_format($jumlahTagihan) }}</div></div>
        </div>
        <div class="kasir-stat">
            <div class="kasir-stat-icon" style="background:#fef3c7;color:#d97706"><i class="fas fa-hourglass-half"></i></div>
            <div><div class="kasir-stat-label">Menunggu Pembayaran</div><div class="kasir-stat-value">{{ number_format($jumlahMenunggu) }}</div></div>
        </div>
        <div class="kasir-stat">
            <div class="kasir-stat-icon" style="background:#dcfce7;color:#16a34a"><i class="fas fa-circle-check"></i></div>
            <div><div class="kasir-stat-label">Tagihan Lunas</div><div class="kasir-stat-value">{{ number_format($jumlahLunas) }}</div></div>
        </div>
        <div class="kasir-stat">
            <div class="kasir-stat-icon" style="background:#ede9fe;color:#7c3aed"><i class="fas fa-wallet"></i></div>
            <div><div class="kasir-stat-label">Pembayaran Terverifikasi</div><div class="kasir-stat-value" style="font-size:1.12rem">{{ $formatRupiah($totalPembayaranTerverifikasi) }}</div></div>
        </div>
    </div>

    <div class="kasir-work-grid">
        <section class="kasir-panel">
            <div class="kasir-panel-header">
                <div>
                    <h2><i class="fas fa-list-check text-primary me-2"></i>Pilih Tagihan Servis</h2>
                    <p>Pilih tagihan untuk melihat rincian dan melanjutkan pembayaran.</p>
                </div>
            </div>
            <div class="kasir-panel-body">
                <div class="kasir-toolbar">
                    <div class="kasir-search">
                        <i class="fas fa-search"></i>
                        <input type="text" id="kasirSearch" class="form-control" placeholder="Cari kode servis, pelanggan, perangkat...">
                    </div>
                    <select id="kasirStatusFilter" class="form-select" style="max-width:180px">
                        <option value="">Semua Status</option>
                        <option value="belum_dibayar">Belum Dibayar</option>
                        <option value="sebagian">Sebagian</option>
                        <option value="lunas">Lunas</option>
                    </select>
                </div>

                <div class="kasir-table-wrap">
                    <table class="kasir-table" id="kasirInvoiceTable">
                        <thead>
                            <tr><th>No</th><th>No. Servis</th><th>Pelanggan</th><th>Perangkat</th><th>Total Biaya</th><th>Status</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>
                        @forelse($tagihan as $index => $item)
                            @php
                                $statusLabel = [
                                    'belum_dibayar' => 'Belum Dibayar',
                                    'sebagian' => 'Sebagian',
                                    'lunas' => 'Lunas',
                                    'draft' => 'Draft',
                                    'dibatalkan' => 'Dibatalkan',
                                ][$item->invoice_status] ?? ucfirst(str_replace('_', ' ', $item->invoice_status));
                                $deviceLabel = [
                                    'komputer_desktop' => 'Komputer Desktop',
                                    'laptop' => 'Laptop',
                                    'printer' => 'Printer',
                                ][$item->device_category] ?? ucfirst(str_replace('_', ' ', $item->device_category));
                                $searchable = strtolower($item->request_code.' '.$item->customer_name.' '.$deviceLabel.' '.$item->device_brand.' '.$item->device_model.' '.$item->invoice_code);
                                $statusClass = $item->invoice_status === 'lunas' ? 'status-lunas' : ($item->invoice_status === 'sebagian' ? 'status-sebagian' : 'status-belum');
                            @endphp
                            <tr class="kasir-invoice-row" data-search="{{ $searchable }}" data-status="{{ $item->invoice_status }}">
                                <td>{{ $index + 1 }}</td>
                                <td><span class="kasir-code">{{ $item->request_code }}</span><div class="kasir-device">{{ $item->invoice_code }}</div></td>
                                <td>{{ $item->customer_name }}</td>
                                <td>{{ $deviceLabel }}<div class="kasir-device">{{ trim(($item->device_brand ?? '').' '.($item->device_model ?? '')) ?: '-' }}</div></td>
                                <td class="money">{{ $formatRupiah($item->total_amount) }}</td>
                                <td><span class="kasir-status {{ $statusClass }}">{{ $statusLabel }}</span></td>
                                <td>
                                    <a href="{{ route('pembayaran-servis.show', $item->id) }}" class="kasir-btn kasir-btn-blue" title="Lihat detail tagihan">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                    @if($item->invoice_status !== 'lunas')
                                        <a href="{{ route('pembayaran-servis.create', $item->id) }}" class="kasir-btn kasir-btn-primary mt-1" title="Catat pembayaran">
                                            <i class="fas fa-money-bill-wave"></i> Bayar
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7"><div class="kasir-empty"><i class="fas fa-file-circle-xmark"></i>Belum ada tagihan servis.</div></td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                <div id="kasirNoMatch" class="kasir-empty d-none"><i class="fas fa-search"></i>Data tidak ditemukan sesuai pencarian.</div>
            </div>
        </section>

        <section class="kasir-panel">
            <div class="kasir-panel-header">
                <div>
                    <h2><i class="fas fa-receipt text-warning me-2"></i>Detail Pembayaran</h2>
                    <p>Ringkasan tagihan yang dipilih.</p>
                </div>
            </div>
            <div class="kasir-panel-body">
                @if($tagihan->isNotEmpty())
                    @php $pilihan = $tagihan->first(); @endphp
                    <div class="kasir-detail-row"><span>No. Servis</span><strong>{{ $pilihan->request_code }}</strong></div>
                    <div class="kasir-detail-row"><span>No. Invoice</span><strong>{{ $pilihan->invoice_code }}</strong></div>
                    <div class="kasir-detail-row"><span>Pelanggan</span><strong>{{ $pilihan->customer_name }}</strong></div>
                    <div class="kasir-detail-row"><span>Perangkat</span><strong>{{ ucfirst(str_replace('_',' ',$pilihan->device_category)) }} {{ $pilihan->device_brand }} {{ $pilihan->device_model }}</strong></div>
                    <div class="kasir-detail-total">
                        <small><i class="fas fa-coins me-1"></i>Total Tagihan</small>
                        <strong>{{ $formatRupiah($pilihan->total_amount) }}</strong>
                    </div>
                    <div class="mt-3 d-flex flex-wrap gap-2">
                        <a href="{{ route('pembayaran-servis.show', $pilihan->id) }}" class="kasir-btn kasir-btn-blue"><i class="fas fa-file-invoice"></i> Rincian Tagihan</a>
                        @if($pilihan->invoice_status !== 'lunas')
                            <a href="{{ route('pembayaran-servis.create', $pilihan->id) }}" class="kasir-btn kasir-btn-primary"><i class="fas fa-cash-register"></i> Proses Pembayaran</a>
                        @else
                            <span class="kasir-status status-lunas"><i class="fas fa-check"></i> Tagihan Lunas</span>
                        @endif
                    </div>
                    <div class="mt-3 small text-muted">
                        <i class="fas fa-circle-info text-info me-1"></i>
                        Untuk keamanan transaksi, pencatatan dan konfirmasi pembayaran dilakukan melalui formulir modul pembayaran.
                    </div>
                @else
                    <div class="kasir-empty"><i class="fas fa-file-invoice"></i>Tidak ada tagihan yang dapat ditampilkan.</div>
                @endif
            </div>
        </section>
    </div>

    <section class="kasir-panel kasir-history">
        <div class="kasir-panel-header">
            <div>
                <h2><i class="fas fa-clock-rotate-left text-info me-2"></i>Riwayat Pembayaran Terbaru</h2>
                <p>Transaksi pembayaran yang tercatat dalam sistem.</p>
            </div>
            <a href="{{ route('pembayaran-servis.riwayat') }}" class="kasir-btn kasir-btn-outline"><i class="fas fa-arrow-right"></i> Lihat Semua Riwayat</a>
        </div>
        <div class="kasir-panel-body">
            <div class="kasir-table-wrap">
                <table class="kasir-table">
                    <thead>
                        <tr><th>No</th><th>No. Servis</th><th>Pelanggan</th><th>Tanggal Pembayaran</th><th>Total</th><th>Metode</th><th>Status</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                    @forelse($riwayatPembayaran as $index => $payment)
                        @php
                            $paymentStatusLabel = [
                                'menunggu_verifikasi' => 'Menunggu Verifikasi',
                                'terverifikasi' => 'Terverifikasi',
                                'ditolak' => 'Ditolak',
                            ][$payment->payment_status] ?? ucfirst(str_replace('_',' ',$payment->payment_status));
                            $paymentStatusClass = $payment->payment_status === 'terverifikasi' ? 'status-terverifikasi' : ($payment->payment_status === 'ditolak' ? 'status-ditolak' : 'status-menunggu');
                            $methodLabel = [
                                'tunai' => 'Tunai',
                                'transfer_bank' => 'Transfer Bank',
                                'qris_manual' => 'QRIS Manual',
                                'lainnya' => 'Lainnya',
                            ][$payment->payment_method] ?? ucfirst(str_replace('_',' ',$payment->payment_method));
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><span class="kasir-code">{{ $payment->request_code }}</span><div class="kasir-device">{{ $payment->payment_code }}</div></td>
                            <td>{{ $payment->customer_name }}</td>
                            <td>{{ $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->format('d-m-Y H:i') : '-' }}</td>
                            <td class="money">{{ $formatRupiah($payment->amount) }}</td>
                            <td>{{ $methodLabel }}</td>
                            <td><span class="kasir-status {{ $paymentStatusClass }}">{{ $paymentStatusLabel }}</span></td>
                            <td><a href="{{ route('pembayaran-servis.detail-riwayat', $payment->id) }}" class="kasir-btn kasir-btn-gray"><i class="fas fa-arrow-up-right-from-square"></i> Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="8"><div class="kasir-empty"><i class="fas fa-receipt"></i>Belum ada riwayat pembayaran.</div></td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('kasirSearch');
    const statusFilter = document.getElementById('kasirStatusFilter');
    const rows = Array.from(document.querySelectorAll('.kasir-invoice-row'));
    const noMatch = document.getElementById('kasirNoMatch');

    function filterInvoices() {
        const search = (searchInput?.value || '').toLowerCase().trim();
        const status = statusFilter?.value || '';
        let visibleCount = 0;

        rows.forEach(function (row) {
            const matchesSearch = (row.dataset.search || '').includes(search);
            const matchesStatus = !status || row.dataset.status === status;
            const visible = matchesSearch && matchesStatus;
            row.style.display = visible ? '' : 'none';
            if (visible) visibleCount++;
        });

        if (noMatch) noMatch.classList.toggle('d-none', visibleCount > 0 || rows.length === 0);
    }

    searchInput?.addEventListener('input', filterInvoices);
    statusFilter?.addEventListener('change', filterInvoices);
});
</script>
@endsection
