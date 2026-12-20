
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// ======================================================
// IMPORT CONTROLLER
// ======================================================

use App\Http\Controllers\Cauth;
use App\Http\Controllers\CAkunInternal;
use App\Http\Controllers\CLogoutController;
use App\Http\Controllers\Cdashboardadmin;
use App\Http\Controllers\Cdashboardteknisi;
use App\Http\Controllers\PengajuanServisController;
use App\Http\Controllers\PemeriksaanPermintaanController;
use App\Http\Controllers\CPenerimaanPerangkatController;
use App\Http\Controllers\CDiagnosisController;
use App\Http\Controllers\CEstimasiBiayaController;
use App\Http\Controllers\CPersetujuanEstimasiController;
use App\Http\Controllers\CPenugasanTeknisiController;
use App\Http\Controllers\CPengembalianPerangkatController;
use App\Http\Controllers\CPembayaranServis;
use App\Http\Controllers\Cpengerjaanservis;
use App\Http\Controllers\CPemantauanServisController;
use App\Http\Controllers\CNotifikasiServisController;
use App\Http\Controllers\Pelanggan\ChatbotController;
use App\Http\Controllers\CPemantauanPelaporanController;

// Controller Pengelolaan Data Layanan Operasional Toko
use App\Http\Controllers\ServiceTypeController;
use App\Http\Controllers\ServiceProcedureController;
use App\Http\Controllers\TechnicianSkillController;
use App\Http\Controllers\TechnicianAvailabilityController;


// ======================================================
// 1. HALAMAN PUBLIK
// ======================================================

Route::view('/', 'beranda')->name('beranda');

Route::view('/beranda', 'beranda')
    ->name('beranda.alternatif');


// ======================================================
// 2. AUTENTIKASI
// ======================================================

Route::middleware('guest')->group(function () {

    Route::get('/register', [Cauth::class, 'register'])
        ->name('register');

    Route::post('/register', [Cauth::class, 'storeRegister'])
        ->name('register.store');

    Route::get('/login', [Cauth::class, 'login'])
        ->name('login');

    Route::post('/login', [Cauth::class, 'authenticate'])
        ->name('login.process');

});

Route::post('/logout', [CLogoutController::class, 'logout'])
    ->name('logout');


// ======================================================
// 3. DASHBOARD
// ======================================================

Route::middleware('auth')->group(function () {

    // Dashboard Admin
    Route::get('/dashboard-admin', [Cdashboardadmin::class, 'index'])
        ->name('dashboard.admin');

    // Dashboard Teknisi
    Route::get('/dashboard-teknisi', [Cdashboardteknisi::class, 'index'])
        ->name('dashboard.teknisi');

    // Dashboard Pelanggan
    Route::get('/dashboard-pelanggan', function () {

        if (Auth::user()->level !== 'pelanggan') {
            abort(403, 'Anda tidak memiliki akses.');
        }

        return view('dashboard.pelanggan');

    })->name('dashboard.pelanggan');

    // Dashboard Kasir
    Route::get('/dashboard-kasir', function () {

        if (Auth::user()->level !== 'kasir') {
            abort(403, 'Anda tidak memiliki akses.');
        }

        return view('dashboard.kasir');

    })->name('dashboard.kasir');

    // Dashboard Pemilik Toko
    // Route lama tetap dipertahankan sebagai pengalihan
    Route::get('/dashboard-pemilik', function () {

        if (Auth::user()->level !== 'pemilik_toko') {
            abort(403, 'Anda tidak memiliki akses.');
        }

        return redirect()->route('pemilik.dashboard.aktivitas');

    })->name('dashboard.pemilik');

});


// ======================================================
// 4. PENGAJUAN SERVIS - PELANGGAN
// ======================================================

Route::prefix('pengajuan-servis')
    ->name('pengajuan.')
    ->controller(PengajuanServisController::class)
    ->group(function () {

        Route::get('/buat', 'create')
            ->name('create');

        Route::get('/langkah-1', 'step1')
            ->name('step1');

        Route::post('/langkah-1', 'storeStep1')
            ->name('storeStep1');

        Route::get('/langkah-2', 'step2')
            ->name('step2');

        Route::post('/langkah-2', 'storeStep2')
            ->name('storeStep2');

        Route::get('/langkah-3', 'step3')
            ->name('step3');

        Route::post('/langkah-3', 'storeStep3')
            ->name('storeStep3');

        Route::get('/konfirmasi', 'konfirmasi')
            ->name('konfirmasi');

        Route::post('/kirim', 'store')
            ->name('store');

    });


// ======================================================
// 5. PEMERIKSAAN PERMINTAAN SERVIS - ADMIN
// ======================================================

Route::prefix('pemeriksaan-permintaan')
    ->name('pemeriksaan.')
    ->controller(PemeriksaanPermintaanController::class)
    ->group(function () {

        Route::get('/', 'index')
            ->name('index');

        Route::get('/kelengkapan', 'formKelengkapan')
            ->name('kelengkapan');

        Route::post('/kelengkapan', 'storeInspection')
            ->name('simpanKelengkapan');

        Route::get('/perubahan-status', 'formPerubahanStatus')
            ->name('perubahanStatus');

        Route::post('/perubahan-status', 'simpanPerubahanStatus')
            ->name('simpanPerubahanStatus');

    });


// ======================================================
// 6. PENERIMAAN PERANGKAT - ADMIN
// ======================================================

Route::prefix('penerimaan-perangkat')
    ->name('penerimaan-perangkat.')
    ->controller(CPenerimaanPerangkatController::class)
    ->group(function () {

        Route::get('/', 'index')
            ->name('index');

        Route::get('/{id}/identitas', 'identitas')
            ->name('identitas');

        Route::post('/{id}/identitas', 'storeIdentitas')
            ->name('identitas.store');

        Route::get('/{id}/kelengkapan', 'kelengkapan')
            ->name('kelengkapan');

        Route::post('/{id}/kelengkapan', 'storeKelengkapan')
            ->name('kelengkapan.store');

        Route::get('/{id}/status', 'status')
            ->name('status');

        Route::post('/{id}/status', 'storeStatus')
            ->name('status.store');

    });


// ======================================================
// 7. DIAGNOSIS KERUSAKAN - TEKNISI
// ======================================================

Route::prefix('diagnosis')
    ->name('diagnosis.')
    ->controller(CDiagnosisController::class)
    ->group(function () {

        Route::get('/', 'index')
            ->name('index');

        Route::get('/periksa-perangkat', 'periksa')
            ->name('periksa');

        Route::post('/periksa-perangkat', 'simpanPeriksa')
            ->name('periksa.simpan');

        Route::get('/hasil-diagnosis', 'hasilDiagnosis')
            ->name('hasil');

        Route::post('/hasil-diagnosis', 'simpanDiagnosis')
            ->name('hasil.simpan');

        Route::get('/penyebab-tindakan', 'penyebabTindakan')
            ->name('tindakan');

        Route::post('/penyebab-tindakan', 'simpanTindakan')
            ->name('tindakan.simpan');

    });


// ======================================================
// 8. ESTIMASI BIAYA SERVIS
// ======================================================

Route::prefix('estimasi-biaya')
    ->name('estimasi-biaya.')
    ->controller(CEstimasiBiayaController::class)
    ->group(function () {

        Route::get('/', 'index')
            ->name('index');

        Route::get('/buat', 'create')
            ->name('create');

        Route::post('/simpan', 'store')
            ->name('store');

        Route::get('/pemeriksaan', 'review')
            ->name('review');

        Route::get('/pemeriksaan/{id}', 'reviewDetail')
            ->name('review.detail');

        Route::post('/keputusan/{id}', 'decision')
            ->name('decision');

        Route::get('/penyampaian', 'delivery')
            ->name('delivery');

        Route::get('/penyampaian/{id}', 'deliveryForm')
            ->name('delivery.form');

        Route::post('/kirim/{id}', 'send')
            ->name('send');

        Route::get('/kelola', 'manage')
            ->name('kelola');

        Route::get('/riwayat/{serviceRequestId}', 'history')
            ->name('history');

    });


// ======================================================
// 9. PERSETUJUAN ESTIMASI
// ======================================================

Route::prefix('persetujuan-estimasi')
    ->name('persetujuan-estimasi.')
    ->controller(CPersetujuanEstimasiController::class)
    ->group(function () {

        // Pelanggan
        Route::get('/pelanggan', 'indexPelanggan')
            ->name('pelanggan.index');

        Route::get('/pelanggan/{id}', 'detailPelanggan')
            ->name('pelanggan.detail');

        Route::post('/pelanggan/{id}/keputusan', 'keputusanPelanggan')
            ->name('pelanggan.keputusan');

        // Teknisi
        Route::get('/teknisi', 'indexTeknisi')
            ->name('teknisi.index');

        Route::get('/teknisi/{id}', 'detailTeknisi')
            ->name('teknisi.detail');

    });


// ======================================================
// 10. PENUGASAN TEKNISI
// ======================================================

Route::middleware('auth')
    ->prefix('penugasan-teknisi')
    ->name('penugasan-teknisi.')
    ->controller(CPenugasanTeknisiController::class)
    ->group(function () {

        Route::get('/', function () {

            if (Auth::user()->level !== 'admin') {
                abort(403, 'Anda tidak memiliki akses.');
            }

            return redirect()->route('penugasan-teknisi.data.index');

        })->name('index');

        Route::get('/data-teknisi', 'dataTeknisi')
            ->name('data.index');

        Route::get('/data-teknisi/{id}', 'detailTeknisi')
            ->name('data.detail');

        Route::get('/penetapan', 'penetapan')
            ->name('penetapan');

        Route::post('/penetapan', 'simpanPenetapan')
            ->name('penetapan.simpan');

        Route::get('/jadwal', 'jadwal')
            ->name('jadwal');

        Route::get('/jadwal/{id}/edit', 'formJadwal')
            ->name('jadwal.form');

        Route::put('/jadwal/{id}', 'simpanJadwal')
            ->name('jadwal.simpan');

        Route::get('/tugas-saya', 'tugasTeknisi')
            ->name('tugas.index');

        Route::get('/tugas-saya/{id}', 'detailTugas')
            ->name('tugas.detail');

    });


// ======================================================
// 11. PENGERJAAN SERVIS - TEKNISI
// ======================================================

Route::prefix('pengerjaan-servis')
    ->name('pengerjaan-servis.')
    ->middleware('auth')
    ->controller(Cpengerjaanservis::class)
    ->group(function () {

        Route::get('/', 'index')
            ->name('index');

        Route::get('/detail/{id}', 'show')
            ->name('show');

        Route::post('/{id}/tindakan', 'simpanTindakan')
            ->name('tindakan');

        Route::post('/{id}/hasil', 'simpanHasil')
            ->name('hasil');

        Route::post('/{id}/status', 'perbaruiStatus')
            ->name('status');

        Route::post('/{id}/alasan', 'simpanAlasan')
            ->name('alasan');

    });


// ======================================================
// 12. PEMBAYARAN SERVIS - KASIR
// ======================================================

Route::prefix('pembayaran-servis')
    ->name('pembayaran-servis.')
    ->middleware('auth')
    ->controller(CPembayaranServis::class)
    ->group(function () {

        Route::get('/', 'index')
            ->name('index');

        Route::get('/tagihan/{id}', 'show')
            ->name('show');

        Route::get('/catat/{id}', 'create')
            ->name('create');

        Route::post('/catat/{id}', 'store')
            ->name('store');

        Route::get('/verifikasi', 'verifikasi')
            ->name('verifikasi');

        Route::get('/verifikasi/{id}', 'showVerifikasi')
            ->name('show-verifikasi');

        Route::post('/verifikasi/{id}', 'simpanVerifikasi')
            ->name('simpan-verifikasi');

        Route::get('/riwayat', 'riwayat')
            ->name('riwayat');

        Route::get('/riwayat/{id}', 'detailRiwayat')
            ->name('detail-riwayat');

    });


// ======================================================
// 13. PENGEMBALIAN PERANGKAT
// ======================================================

Route::middleware('auth')
    ->prefix('pengembalian-perangkat')
    ->name('pengembalian.')
    ->controller(CPengembalianPerangkatController::class)
    ->group(function () {

        // Halaman Utama
        Route::get('/', function () {

            if (Auth::user()->level === 'admin') {
                return redirect()->route('pengembalian.admin.index');
            }

            if (Auth::user()->level === 'pelanggan') {
                return redirect()->route('pengembalian.pelanggan');
            }

            abort(403, 'Anda tidak memiliki akses.');

        })->name('index');

        // Pelanggan
        Route::get('/pelanggan', 'indexPelanggan')
            ->name('pelanggan');

        Route::get('/pelanggan/detail/{id}', 'detailPelanggan')
            ->name('pelanggan.detail');

        Route::post('/metode/{serviceRequestId}', 'simpanMetode')
            ->name('metode.simpan');

        Route::post('/biaya/{id}/keputusan', 'keputusanBiaya')
            ->name('keputusan-biaya');

        Route::get('/riwayat', 'riwayatPelanggan')
            ->name('riwayat');

        // Admin
        Route::get('/admin', 'indexAdmin')
            ->name('admin.index');

        Route::get('/admin/detail/{id}', 'detailAdmin')
            ->name('admin.detail');

        Route::post('/admin/{id}/simpan', 'simpanPengelolaan')
            ->name('admin.simpan');

    });


// ======================================================
// 14. KELOLA AKUN INTERNAL - ADMIN
// ======================================================

Route::middleware('auth')
    ->prefix('akun-internal')
    ->name('akun-internal.')
    ->controller(CAkunInternal::class)
    ->group(function () {

        Route::get('/', 'index')
            ->name('index');

        Route::get('/tambah', 'create')
            ->name('create');

        Route::post('/simpan', 'store')
            ->name('store');

        Route::get('/{id}/edit', 'edit')
            ->name('edit');

        Route::put('/{id}/update', 'update')
            ->name('update');

        Route::delete('/{id}/hapus', 'destroy')
            ->name('destroy');

    });


// ======================================================
// 15. PEMANTAUAN STATUS DAN RIWAYAT SERVIS
// ======================================================

Route::middleware('auth')
    ->prefix('pemantauan-servis')
    ->name('pemantauan.')
    ->controller(CPemantauanServisController::class)
    ->group(function () {

        // PELANGGAN: STATUS SERVIS
        Route::get('/status', 'indexStatus')
            ->name('status');

        Route::get('/status/detail/{id}', 'detailStatus')
            ->name('status.detail');

        // PELANGGAN: RIWAYAT SERVIS
        Route::get('/riwayat', 'indexRiwayat')
            ->name('riwayat');

        Route::get('/riwayat/detail/{id}', 'detailRiwayat')
            ->name('riwayat.detail');

        // ADMIN: PEMANTAUAN SERVIS
        Route::get('/admin', 'indexAdmin')
            ->name('admin.index');

        Route::get('/admin/detail/{id}', 'detailAdmin')
            ->name('admin.detail');

        // TEKNISI: RIWAYAT PEKERJAAN
        Route::get('/teknisi/riwayat', 'indexTeknisi')
            ->name('teknisi.riwayat');

        Route::get('/teknisi/detail/{id}', 'detailTeknisi')
            ->name('teknisi.detail');

    });


// ======================================================
// 16. NOTIFIKASI SERVIS
// ======================================================

Route::middleware('auth')
    ->prefix('notifikasi')
    ->name('notifikasi.')
    ->controller(CNotifikasiServisController::class)
    ->group(function () {

        // ADMIN - PERUBAHAN STATUS SERVIS
        Route::get('/admin', 'indexAdmin')
            ->name('admin.index');

        Route::get('/admin/edit/{id}', 'editStatus')
            ->name('admin.edit');

        Route::put('/admin/update/{id}', 'updateStatus')
            ->name('admin.update');

        // PELANGGAN - NOTIFIKASI SERVIS
        Route::get('/', 'index')
            ->name('index');

        Route::get('/detail/{id}', 'detail')
            ->name('detail');

    });


// ======================================================
// 17. CHATBOT - PELANGGAN
// ======================================================

Route::middleware(['auth'])
    ->prefix('pelanggan')
    ->name('pelanggan.')
    ->group(function () {

        Route::get('/chatbot', [ChatbotController::class, 'index'])
            ->name('chatbot.index');

        Route::post('/chatbot/kirim', [ChatbotController::class, 'send'])
            ->name('chatbot.send');

    });


// ======================================================
// 18. PENGELOLAAN DATA LAYANAN OPERASIONAL TOKO
// ======================================================

Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // S2-9-a: Mengelola Jenis Layanan Servis
        Route::resource('service-types', ServiceTypeController::class)
            ->except(['show']);

        // S2-9-a: Mengelola Prosedur Layanan Servis
        Route::resource('service-procedures', ServiceProcedureController::class)
            ->except(['show']);

        // S2-9-b: Mengelola Keahlian Teknisi
        Route::resource('technician-skills', TechnicianSkillController::class)
            ->except(['show']);

        // S2-9-b: Mengelola Ketersediaan Teknisi
        Route::resource('technician-availabilities', TechnicianAvailabilityController::class)
            ->except(['show']);

    });


// ======================================================
// 19. PEMANTAUAN DAN PELAPORAN - PEMILIK TOKO
// ======================================================


// ROUTE PEMILIK TOKO
Route::middleware(['auth'])
    ->prefix('pemilik')
    ->name('pemilik.')
    ->controller(CPemantauanPelaporanController::class)
    ->group(function () {

        // S5-1-a: Dashboard Aktivitas Servis
        Route::get('/dashboard-aktivitas', 'dashboardAktivitas')
            ->name('dashboard.aktivitas');

        // S5-2-a: Laporan Operasional Servis
        Route::get('/laporan-operasional', 'laporanOperasional')
            ->name('laporan.operasional');

        // S5-3-a: Laporan Pembayaran dan Pendapatan
        Route::get('/laporan-pembayaran', 'laporanPembayaran')
            ->name('laporan.pembayaran');

        // S5-4-a: Pemantauan Penugasan dan Pengembalian
        Route::get('/pemantauan-penugasan', 'pemantauanPenugasan')
            ->name('pemantauan.penugasan');

        // S5-5-a: Rekapitulasi Pekerjaan Teknisi
        Route::get('/rekap-teknisi', 'rekapTeknisi')
            ->name('rekap.teknisi');

        // S5-6-a: Cetak dan Unduh Laporan Operasional
        Route::get('/cetak-laporan', 'cetakLaporan')
            ->name('laporan.cetak');

    });

