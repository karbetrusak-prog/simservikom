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

    Route::get('/dashboard-admin', [Cdashboardadmin::class, 'index'])
        ->name('dashboard.admin');

    Route::get('/dashboard-teknisi', [Cdashboardteknisi::class, 'index'])
        ->name('dashboard.teknisi');

    Route::get('/dashboard-pelanggan', function () {

        if (Auth::user()->level !== 'pelanggan') {
            abort(403, 'Anda tidak memiliki akses.');
        }

        return view('dashboard.pelanggan');

    })->name('dashboard.pelanggan');

    Route::get('/dashboard-kasir', function () {

        if (Auth::user()->level !== 'kasir') {
            abort(403, 'Anda tidak memiliki akses.');
        }

        return view('dashboard.kasir');

    })->name('dashboard.kasir');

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

        Route::get('/buat', 'create')->name('create');
        Route::get('/langkah-1', 'step1')->name('step1');
        Route::post('/langkah-1', 'storeStep1')->name('storeStep1');
        Route::get('/langkah-2', 'step2')->name('step2');
        Route::post('/langkah-2', 'storeStep2')->name('storeStep2');
        Route::get('/langkah-3', 'step3')->name('step3');
        Route::post('/langkah-3', 'storeStep3')->name('storeStep3');
        Route::get('/konfirmasi', 'konfirmasi')->name('konfirmasi');
        Route::post('/kirim', 'store')->name('store');

    });


// ======================================================
// 5. PEMERIKSAAN PERMINTAAN SERVIS - ADMIN
// ======================================================

Route::prefix('pemeriksaan-permintaan')
    ->name('pemeriksaan.')
    ->controller(PemeriksaanPermintaanController::class)
    ->group(function () {

        Route::get('/', 'index')->name('index');
        Route::get('/detail/{id}', 'detail')->name('detail');
        Route::get('/kelengkapan', 'formKelengkapan')->name('kelengkapan');
        Route::post('/kelengkapan', 'storeInspection')->name('simpanKelengkapan');
        Route::get('/perubahan-status', 'formPerubahanStatus')->name('perubahanStatus');
        Route::post('/perubahan-status', 'simpanPerubahanStatus')->name('simpanPerubahanStatus');

    });


// ======================================================
// 6. PENERIMAAN PERANGKAT - ADMIN
// ======================================================

Route::prefix('penerimaan-perangkat')
    ->name('penerimaan-perangkat.')
    ->controller(CPenerimaanPerangkatController::class)
    ->group(function () {

        Route::get('/', 'index')->name('index');
        Route::get('/{id}/identitas', 'identitas')->name('identitas');
        Route::post('/{id}/identitas', 'storeIdentitas')->name('identitas.store');
        Route::get('/{id}/kelengkapan', 'kelengkapan')->name('kelengkapan');
        Route::post('/{id}/kelengkapan', 'storeKelengkapan')->name('kelengkapan.store');
        Route::get('/{id}/status', 'status')->name('status');
        Route::post('/{id}/status', 'storeStatus')->name('status.store');

    });


// ======================================================
// 7. DIAGNOSIS KERUSAKAN - TEKNISI
// ======================================================

Route::prefix('diagnosis')
    ->name('diagnosis.')
    ->controller(CDiagnosisController::class)
    ->group(function () {

        Route::get('/', 'index')->name('index');
        Route::get('/periksa-perangkat', 'periksa')->name('periksa');
        Route::post('/periksa-perangkat', 'simpanPeriksa')->name('periksa.simpan');
        Route::get('/hasil-diagnosis', 'hasilDiagnosis')->name('hasil');
        Route::post('/hasil-diagnosis', 'simpanDiagnosis')->name('hasil.simpan');
        Route::get('/penyebab-tindakan', 'penyebabTindakan')->name('tindakan');
        Route::post('/penyebab-tindakan', 'simpanTindakan')->name('tindakan.simpan');

    });


// ======================================================
// 8. ESTIMASI BIAYA SERVIS
// ======================================================

Route::prefix('estimasi-biaya')
    ->name('estimasi-biaya.')
    ->controller(CEstimasiBiayaController::class)
    ->group(function () {

        Route::get('/', 'index')->name('index');
        Route::get('/buat', 'create')->name('create');
        Route::post('/simpan', 'store')->name('store');
        Route::get('/pemeriksaan', 'review')->name('review');
        Route::get('/pemeriksaan/{id}', 'reviewDetail')->name('review.detail');
        Route::post('/keputusan/{id}', 'decision')->name('decision');
        Route::get('/penyampaian', 'delivery')->name('delivery');
        Route::get('/penyampaian/{id}', 'deliveryForm')->name('delivery.form');
        Route::post('/kirim/{id}', 'send')->name('send');
        Route::get('/kelola', 'manage')->name('kelola');
        Route::get('/riwayat/{serviceRequestId}', 'history')->name('history');

    });


// ======================================================
// 9. PERSETUJUAN ESTIMASI
// ======================================================

Route::prefix('persetujuan-estimasi')
    ->name('persetujuan-estimasi.')
    ->controller(CPersetujuanEstimasiController::class)
    ->group(function () {

        Route::get('/pelanggan', 'indexPelanggan')->name('pelanggan.index');
        Route::get('/pelanggan/{id}', 'detailPelanggan')->name('pelanggan.detail');
        Route::post('/pelanggan/{id}/keputusan', 'keputusanPelanggan')->name('pelanggan.keputusan');
        Route::get('/teknisi', 'indexTeknisi')->name('teknisi.index');
        Route::get('/teknisi/{id}', 'detailTeknisi')->name('teknisi.detail');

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

        Route::get('/data-teknisi', 'dataTeknisi')->name('data.index');
        Route::get('/data-teknisi/{id}', 'detailTeknisi')->name('data.detail');
        Route::get('/penetapan', 'penetapan')->name('penetapan');
        Route::post('/penetapan', 'simpanPenetapan')->name('penetapan.simpan');
        Route::get('/jadwal', 'jadwal')->name('jadwal');
        Route::get('/jadwal/{id}/edit', 'formJadwal')->name('jadwal.form');
        Route::put('/jadwal/{id}', 'simpanJadwal')->name('jadwal.simpan');
        Route::get('/tugas-saya', 'tugasTeknisi')->name('tugas.index');
        Route::get('/tugas-saya/{id}', 'detailTugas')->name('tugas.detail');

    });


// ======================================================
// 11. PENGERJAAN SERVIS - TEKNISI
// ======================================================

Route::prefix('pengerjaan-servis')
    ->name('pengerjaan-servis.')
    ->middleware('auth')
    ->controller(Cpengerjaanservis::class)
    ->group(function () {

        Route::get('/', 'index')->name('index');
        Route::get('/detail/{id}', 'show')->name('show');
        Route::post('/{id}/tindakan', 'simpanTindakan')->name('tindakan');
        Route::post('/{id}/hasil', 'simpanHasil')->name('hasil');
        Route::post('/{id}/status', 'perbaruiStatus')->name('status');
        Route::post('/{id}/alasan', 'simpanAlasan')->name('alasan');

    });


// ======================================================
// 12. PEMBAYARAN SERVIS - KASIR
// ======================================================

Route::prefix('pembayaran-servis')
    ->name('pembayaran-servis.')
    ->middleware('auth')
    ->controller(CPembayaranServis::class)
    ->group(function () {

        Route::get('/', 'index')->name('index');

        // Buat tagihan dari servis selesai
        Route::get('/buat-tagihan/{serviceRequestId}', 'buatTagihan')
            ->name('buat-tagihan');
        Route::post('/buat-tagihan/{serviceRequestId}', 'simpanTagihan')
            ->name('simpan-tagihan');

        Route::get('/tagihan/{id}', 'show')->name('show');
        Route::get('/catat/{id}', 'create')->name('create');
        Route::post('/catat/{id}', 'store')->name('store');
        Route::get('/verifikasi', 'verifikasi')->name('verifikasi');
        Route::get('/verifikasi/{id}', 'showVerifikasi')->name('show-verifikasi');
        Route::post('/verifikasi/{id}', 'simpanVerifikasi')->name('simpan-verifikasi');
        Route::get('/riwayat', 'riwayat')->name('riwayat');
        Route::get('/riwayat/{id}', 'detailRiwayat')->name('detail-riwayat');

    });


// ======================================================
// 12B. PEMBAYARAN SERVIS - PELANGGAN
// ======================================================

Route::middleware('auth')
    ->prefix('pembayaran-servis-saya')
    ->name('pembayaran-servis.pelanggan.')
    ->controller(CPembayaranServis::class)
    ->group(function () {

        Route::get('/', 'pelangganIndex')
            ->name('index');

        Route::get('/tagihan/{id}', 'pelangganShow')
            ->name('show');

        Route::post('/tagihan/{id}/pilih-metode', 'pelangganPilihMetode')
            ->name('pilih-metode');

        Route::post('/tagihan/{id}/unggah-bukti', 'pelangganUnggahBukti')
            ->name('unggah-bukti');

    });


// ======================================================
// 13. PENGEMBALIAN PERANGKAT
// ======================================================

Route::middleware('auth')
    ->prefix('pengembalian-perangkat')
    ->name('pengembalian.')
    ->controller(CPengembalianPerangkatController::class)
    ->group(function () {

        Route::get('/', function () {

            if (Auth::user()->level === 'admin') {
                return redirect()->route('pengembalian.admin.index');
            }

            if (Auth::user()->level === 'pelanggan') {
                return redirect()->route('pengembalian.pelanggan');
            }

            abort(403, 'Anda tidak memiliki akses.');

        })->name('index');

        // =========================
        // PELANGGAN
        // =========================
        Route::get('/pelanggan', 'indexPelanggan')->name('pelanggan');

        // Detail pelanggan berdasarkan service_request_id (sr.id)
        Route::get('/pelanggan/detail/{id}', 'detailPelanggan')->name('pelanggan.detail');

        // Simpan metode pengembalian (di toko / kurir eksternal)
        Route::post('/metode/{serviceRequestId}', 'simpanMetode')->name('metode.simpan');

        // Keputusan biaya kurir oleh pelanggan (setuju / tolak + alasan)
        Route::post('/biaya/{id}/keputusan', 'keputusanBiaya')->name('keputusan-biaya');

        // Pembayaran biaya kurir oleh pelanggan (upload bukti)
        Route::post('/pelanggan/bayar-kurir/{id}', 'pelangganBayarKurir')->name('pelanggan.bayar-kurir');

        // Riwayat pengembalian pelanggan
        Route::get('/riwayat', 'riwayatPelanggan')->name('riwayat');

        // =========================
        // ADMIN
        // =========================
        Route::get('/admin', 'indexAdmin')->name('admin.index');
        Route::get('/admin/detail/{id}', 'detailAdmin')->name('admin.detail');

        // Simpan perubahan admin (biaya, status, catatan) - alias POST
        Route::post('/admin/{id}/simpan', 'simpanPengelolaan')->name('admin.simpan');

        // Update admin (PUT) - dipakai oleh form di detail.blade.php
        Route::put('/admin/update/{id}', 'simpanPengelolaan')->name('admin.update');

        // Verifikasi pembayaran kurir oleh admin (otomatis ubah status ke dalam_proses)
        Route::post('/admin/{id}/verifikasi-kurir', 'verifikasiKurir')->name('admin.verifikasi-kurir');

        // Tolak pembayaran kurir oleh admin (wajib alasan)
        Route::post('/admin/{id}/tolak-pembayaran', 'tolakPembayaranKurir')->name('admin.tolak-pembayaran');

    });

// Route cadangan reverse geocoding (OpenStreetMap Nominatim)
Route::middleware('auth')
    ->get('/api/reverse-geocode', [CPengembalianPerangkatController::class, 'reverseGeocode'])
    ->name('api.reverse-geocode');


// ======================================================
// 14. KELOLA AKUN INTERNAL - ADMIN
// ======================================================

Route::middleware('auth')
    ->prefix('akun-internal')
    ->name('akun-internal.')
    ->controller(CAkunInternal::class)
    ->group(function () {

        Route::get('/', 'index')->name('index');
        Route::get('/tambah', 'create')->name('create');
        Route::post('/simpan', 'store')->name('store');
        Route::get('/{id}/edit', 'edit')->name('edit');
        Route::put('/{id}/update', 'update')->name('update');
        Route::delete('/{id}/hapus', 'destroy')->name('destroy');

    });


// ======================================================
// 15. PEMANTAUAN STATUS DAN RIWAYAT SERVIS
// ======================================================

Route::middleware('auth')
    ->prefix('pemantauan-servis')
    ->name('pemantauan.')
    ->controller(CPemantauanServisController::class)
    ->group(function () {

        Route::get('/status', 'indexStatus')->name('status');
        Route::get('/status/detail/{id}', 'detailStatus')->name('status.detail');
        Route::get('/riwayat', 'indexRiwayat')->name('riwayat');
        Route::get('/riwayat/detail/{id}', 'detailRiwayat')->name('riwayat.detail');
        Route::get('/admin', 'indexAdmin')->name('admin.index');
        Route::get('/admin/detail/{id}', 'detailAdmin')->name('admin.detail');
        Route::get('/teknisi/riwayat', 'indexTeknisi')->name('teknisi.riwayat');
        Route::get('/teknisi/detail/{id}', 'detailTeknisi')->name('teknisi.detail');

    });


// ======================================================
// 16. NOTIFIKASI SERVIS
// ======================================================

Route::middleware('auth')
    ->prefix('notifikasi')
    ->name('notifikasi.')
    ->controller(CNotifikasiServisController::class)
    ->group(function () {

        Route::get('/admin', 'indexAdmin')->name('admin.index');
        Route::get('/admin/edit/{id}', 'editStatus')->name('admin.edit');
        Route::put('/admin/update/{id}', 'updateStatus')->name('admin.update');

        Route::get('/', 'index')->name('index');
        Route::get('/json/dropdown', 'dropdown')->name('dropdown');
        Route::delete('/hapus-semua/all', 'destroyAll')->name('destroy-all');
        Route::get('/detail/{id}', 'detail')->name('detail');
        Route::delete('/{id}', 'destroy')->name('destroy');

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

        Route::resource('service-types', ServiceTypeController::class)
            ->except(['show']);

        Route::resource('service-procedures', ServiceProcedureController::class)
            ->except(['show']);

        Route::resource('technician-skills', TechnicianSkillController::class)
            ->except(['show']);

        Route::resource('technician-availabilities', TechnicianAvailabilityController::class)
            ->except(['show']);

    });


// ======================================================
// 19. PEMANTAUAN DAN PELAPORAN - PEMILIK TOKO
// ======================================================

Route::middleware(['auth'])
    ->prefix('pemilik')
    ->name('pemilik.')
    ->controller(CPemantauanPelaporanController::class)
    ->group(function () {

        Route::get('/dashboard-aktivitas', 'dashboardAktivitas')
            ->name('dashboard.aktivitas');

        Route::get('/laporan-operasional', 'laporanOperasional')
            ->name('laporan.operasional');

        Route::get('/laporan-pembayaran', 'laporanPembayaran')
            ->name('laporan.pembayaran');

        Route::get('/pemantauan-penugasan', 'pemantauanPenugasan')
            ->name('pemantauan.penugasan');

        Route::get('/rekap-teknisi', 'rekapTeknisi')
            ->name('rekap.teknisi');

        Route::get('/cetak-laporan', 'cetakLaporan')
            ->name('laporan.cetak');

    });