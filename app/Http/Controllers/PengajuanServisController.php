<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PengajuanServisController extends Controller
{
    public function create()
    {
        session()->forget('pengajuan_servis');

        return redirect()->route('pengajuan.step1');
    }

    public function step1()
    {
        return view('pengajuan.form', [
            'step' => 1,
            'data' => session('pengajuan_servis', []),
        ]);
    }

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

        session()->put('pengajuan_servis.step2', $validated);

        return redirect()->route('pengajuan.step3');
    }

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

    public function storeStep3(Request $request)
    {
        $validated = $request->validate([
            'metode_penyerahan' => 'required|in:antar_ke_toko,jemput_perangkat',
            'alamat_penjemputan' => 'required_if:metode_penyerahan,jemput_perangkat|nullable|string',
            'tanggal_penjemputan' => 'required_if:metode_penyerahan,jemput_perangkat|nullable|date|after_or_equal:today',
            'jam_penjemputan' => 'required_if:metode_penyerahan,jemput_perangkat|nullable|date_format:H:i',
            'catatan_penjemputan' => 'nullable|string',

            'latitude' => 'required_if:metode_penyerahan,jemput_perangkat|nullable|numeric|between:-90,90',
            'longitude' => 'required_if:metode_penyerahan,jemput_perangkat|nullable|numeric|between:-180,180',
            'kelurahan' => 'nullable|string|max:100',
            'kecamatan' => 'nullable|string|max:100',
            'kota' => 'nullable|string|max:100',
            'provinsi' => 'nullable|string|max:100',
            'kode_pos' => 'nullable|string|max:10',
            'patokan' => 'nullable|string|max:2000',
        ], [
            'metode_penyerahan.required' => 'Metode penyerahan wajib dipilih.',
            'alamat_penjemputan.required_if' => 'Alamat penjemputan wajib diisi.',
            'tanggal_penjemputan.required_if' => 'Tanggal penjemputan wajib diisi.',
            'tanggal_penjemputan.after_or_equal' => 'Tanggal penjemputan tidak boleh sebelum hari ini.',
            'jam_penjemputan.required_if' => 'Jam penjemputan wajib diisi.',
            'latitude.required_if' => 'Silakan pilih titik lokasi penjemputan pada peta terlebih dahulu.',
            'longitude.required_if' => 'Silakan pilih titik lokasi penjemputan pada peta terlebih dahulu.',
        ]);

        session()->put('pengajuan_servis.step3', $validated);

        return redirect()->route('pengajuan.konfirmasi');
    }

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

            do {
                $nomorServis = 'SRV-' . date('Ymd') . '-' . strtoupper(Str::random(5));

                $sudahAda = DB::table('service_requests')
                    ->where('request_code', $nomorServis)
                    ->exists();

            } while ($sudahAda);

            $requestId = DB::table('service_requests')->insertGetId([
                'request_code' => $nomorServis,
                'customer_id' => $user->id,
                'service_type_id' => null,
                'device_category' => $step2['jenis_perangkat'],
                'device_brand' => $step2['merek_perangkat'] ?? null,
                'device_model' => $step2['model_perangkat'] ?? null,
                'customer_complaint' => $step1['keluhan'],
                'request_method' => $step3['metode_penyerahan'],
                'request_status' => 'menunggu_pemeriksaan',
                'submitted_at' => now(),
                'notes' => json_encode([
                    'nama_pelanggan' => $step1['nama_pelanggan'],
                    'nomor_telepon' => $step1['nomor_telepon'],
                    'alamat' => $step1['alamat'],
                    'kelengkapan' => $step2['kelengkapan'] ?? [],
                    'catatan_perangkat' => $step2['catatan_perangkat'] ?? null,
                    'catatan_penjemputan' => $step3['catatan_penjemputan'] ?? null,
                    'latitude' => $step3['latitude'] ?? null,
                    'longitude' => $step3['longitude'] ?? null,
                    'patokan' => $step3['patokan'] ?? null,
                    'kelurahan' => $step3['kelurahan'] ?? null,
                    'kecamatan' => $step3['kecamatan'] ?? null,
                    'kota' => $step3['kota'] ?? null,
                    'provinsi' => $step3['provinsi'] ?? null,
                    'kode_pos' => $step3['kode_pos'] ?? null,
                ], JSON_UNESCAPED_UNICODE),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($step3['metode_penyerahan'] === 'jemput_perangkat') {
                DB::table('pickup_return_schedules')->insert([
                    'service_request_id' => $requestId,
                    'schedule_type' => 'penjemputan',
                    'method' => 'penjemputan_toko',
                    'recipient_name' => $step1['nama_pelanggan'],
                    'contact_number' => $step1['nomor_telepon'],
                    'address' => $step3['alamat_penjemputan'],
                    'latitude' => $step3['latitude'] ?? null,
                    'longitude' => $step3['longitude'] ?? null,
                    'patokan' => $step3['patokan'] ?? null,
                    'kelurahan' => $step3['kelurahan'] ?? null,
                    'kecamatan' => $step3['kecamatan'] ?? null,
                    'kota' => $step3['kota'] ?? null,
                    'provinsi' => $step3['provinsi'] ?? null,
                    'kode_pos' => $step3['kode_pos'] ?? null,
                    'scheduled_at' => $step3['tanggal_penjemputan']
                        . ' ' . $step3['jam_penjemputan'] . ':00',
                    'schedule_status' => 'menunggu',
                    'notes' => $step3['catatan_penjemputan'] ?? null,
                    'created_by' => $user->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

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