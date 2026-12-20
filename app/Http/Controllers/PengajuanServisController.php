<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PengajuanServisController extends Controller
{
    /**
     * Memulai pengajuan servis baru.
     */
    public function create()
    {
        session()->forget('pengajuan_servis');

        return redirect()->route('pengajuan.step1');
    }

    /**
     * LANGKAH 1: Menampilkan form data pelanggan.
     */
    public function step1()
    {
        return view('pengajuan.form', [
            'step' => 1,
            'data' => session('pengajuan_servis', []),
        ]);
    }

    /**
     * Menyimpan data pelanggan.
     */
    public function storeStep1(Request $request)
    {
        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:100',
            'nomor_telepon' => 'required|string|max:20',
            'alamat' => 'required|string',
            'keluhan' => 'required|string',
        ], [
            'nama_pelanggan.required' => 'Nama pelanggan wajib diisi.',
            'nomor_telepon.required' => 'Nomor telepon wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
            'keluhan.required' => 'Keluhan wajib diisi.',
        ]);

        session()->put('pengajuan_servis.step1', $validated);

        return redirect()->route('pengajuan.step2');
    }

    /**
     * LANGKAH 2: Menampilkan form data perangkat.
     */
    public function step2()
    {
        if (!session()->has('pengajuan_servis.step1')) {
            return redirect()->route('pengajuan.step1')
                ->with('error', 'Silakan isi data pelanggan terlebih dahulu.');
        }

        return view('pengajuan.form', [
            'step' => 2,
            'data' => session('pengajuan_servis', []),
        ]);
    }

    /**
     * Menyimpan data perangkat.
     *
     * Jenis perangkat wajib dipilih.
     * Merek dan model boleh dikosongkan.
     * Serial Number sudah dihapus.
     */
    public function storeStep2(Request $request)
    {
        $validated = $request->validate([
            'jenis_perangkat' => 'required|in:laptop,komputer_desktop,printer',
            'merek_perangkat' => 'nullable|string|max:100',
            'model_perangkat' => 'nullable|string|max:120',
            'kelengkapan' => 'nullable|array',
            'kelengkapan.*' => 'string|max:100',
            'catatan_perangkat' => 'nullable|string',
        ], [
            'jenis_perangkat.required' => 'Jenis perangkat wajib dipilih.',
            'jenis_perangkat.in' => 'Jenis perangkat tidak valid.',
            'merek_perangkat.max' => 'Merek perangkat maksimal 100 karakter.',
            'model_perangkat.max' => 'Tipe atau model maksimal 120 karakter.',
        ]);

        // Simpan data perangkat ke session.
        session()->put('pengajuan_servis.step2', $validated);

        return redirect()->route('pengajuan.step3');
    }

    /**
     * LANGKAH 3: Menampilkan form metode penyerahan.
     */
    public function step3()
    {
        if (!session()->has('pengajuan_servis.step1')) {
            return redirect()->route('pengajuan.step1')
                ->with('error', 'Silakan isi data pelanggan terlebih dahulu.');
        }

        if (!session()->has('pengajuan_servis.step2')) {
            return redirect()->route('pengajuan.step2')
                ->with('error', 'Silakan isi data perangkat terlebih dahulu.');
        }

        return view('pengajuan.form', [
            'step' => 3,
            'data' => session('pengajuan_servis', []),
        ]);
    }

    /**
     * Menyimpan metode penyerahan perangkat.
     */
    public function storeStep3(Request $request)
    {
        $validated = $request->validate([
            'metode_penyerahan' => 'required|in:antar_ke_toko,jemput_perangkat',

            'alamat_penjemputan' => 'required_if:metode_penyerahan,jemput_perangkat|nullable|string',

            'tanggal_penjemputan' => 'required_if:metode_penyerahan,jemput_perangkat|nullable|date|after_or_equal:today',

            'jam_penjemputan' => 'required_if:metode_penyerahan,jemput_perangkat|nullable|date_format:H:i',

            'catatan_penjemputan' => 'nullable|string',
        ], [
            'metode_penyerahan.required' => 'Metode penyerahan wajib dipilih.',
            'alamat_penjemputan.required_if' => 'Alamat penjemputan wajib diisi.',
            'tanggal_penjemputan.required_if' => 'Tanggal penjemputan wajib diisi.',
            'tanggal_penjemputan.after_or_equal' => 'Tanggal penjemputan tidak boleh sebelum hari ini.',
            'jam_penjemputan.required_if' => 'Jam penjemputan wajib diisi.',
        ]);

        session()->put('pengajuan_servis.step3', $validated);

        return redirect()->route('pengajuan.konfirmasi');
    }

    /**
     * LANGKAH 4: Menampilkan halaman konfirmasi.
     */
    public function konfirmasi()
    {
        $data = session('pengajuan_servis', []);

        if (
            empty($data['step1']) ||
            empty($data['step2']) ||
            empty($data['step3'])
        ) {
            return redirect()->route('pengajuan.step1')
                ->with('error', 'Lengkapi seluruh data pengajuan terlebih dahulu.');
        }

        return view('pengajuan.form', [
            'step' => 4,
            'data' => $data,
        ]);
    }

    /**
     * Menyimpan pengajuan servis ke database.
     */
    public function store()
    {
        $data = session('pengajuan_servis', []);

        if (
            empty($data['step1']) ||
            empty($data['step2']) ||
            empty($data['step3'])
        ) {
            return redirect()->route('pengajuan.step1')
                ->with('error', 'Data pengajuan belum lengkap.');
        }

        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $step1 = $data['step1'];
        $step2 = $data['step2'];
        $step3 = $data['step3'];

        try {
            DB::beginTransaction();

            // Membuat nomor pengajuan servis yang unik.
            do {
                $nomorServis = 'SRV-' . date('Ymd') . '-' . strtoupper(Str::random(5));

                $sudahAda = DB::table('service_requests')
                    ->where('request_code', $nomorServis)
                    ->exists();

            } while ($sudahAda);

            // Menyimpan data utama pengajuan servis.
            $requestId = DB::table('service_requests')->insertGetId([
                'request_code' => $nomorServis,
                'customer_id' => $user->id,

                // Jenis layanan tidak digunakan.
                'service_type_id' => null,

                'device_category' => $step2['jenis_perangkat'],
                'device_brand' => $step2['merek_perangkat'] ?? null,
                'device_model' => $step2['model_perangkat'] ?? null,

                // Serial Number tidak digunakan.
                // Kolom serial_number pada database tetap boleh ada.

                'customer_complaint' => $step1['keluhan'],
                'request_method' => $step3['metode_penyerahan'],
                'request_status' => 'menunggu_pemeriksaan',
                'submitted_at' => now(),

                // Menyimpan informasi tambahan.
                'notes' => json_encode([
                    'nama_pelanggan' => $step1['nama_pelanggan'],
                    'nomor_telepon' => $step1['nomor_telepon'],
                    'alamat' => $step1['alamat'],
                    'kelengkapan' => $step2['kelengkapan'] ?? [],
                    'catatan_perangkat' => $step2['catatan_perangkat'] ?? null,
                    'catatan_penjemputan' => $step3['catatan_penjemputan'] ?? null,
                ], JSON_UNESCAPED_UNICODE),

                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Menyimpan jadwal penjemputan jika dipilih pelanggan.
            if ($step3['metode_penyerahan'] === 'jemput_perangkat') {

                DB::table('pickup_return_schedules')->insert([
                    'service_request_id' => $requestId,
                    'schedule_type' => 'penjemputan',
                    'method' => 'penjemputan_toko',
                    'recipient_name' => $step1['nama_pelanggan'],
                    'contact_number' => $step1['nomor_telepon'],
                    'address' => $step3['alamat_penjemputan'],
                    'scheduled_at' => $step3['tanggal_penjemputan']
                        . ' ' . $step3['jam_penjemputan'] . ':00',
                    'schedule_status' => 'menunggu',
                    'notes' => $step3['catatan_penjemputan'] ?? null,
                    'created_by' => $user->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Mencatat riwayat status awal pengajuan.
            DB::table('service_request_status_histories')->insert([
                'service_request_id' => $requestId,
                'old_status' => null,
                'new_status' => 'menunggu_pemeriksaan',
                'changed_by' => $user->id,
                'description' => 'Pelanggan mengirim pengajuan servis.',
                'changed_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::commit();

            // Menghapus session setelah pengajuan berhasil disimpan.
            session()->forget('pengajuan_servis');

            return redirect()->route('pengajuan.step1')
                ->with(
                    'success',
                    'Pengajuan servis berhasil dikirim. Nomor servis: ' . $nomorServis
                );

        } catch (\Throwable $e) {

            DB::rollBack();

            report($e);

            return redirect()->route('pengajuan.konfirmasi')
                ->with(
                    'error',
                    'Pengajuan servis gagal disimpan. Silakan periksa kembali data dan coba lagi.'
                );
        }
    }
}
