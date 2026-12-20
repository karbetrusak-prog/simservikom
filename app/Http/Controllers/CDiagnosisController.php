<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CDiagnosisController extends Controller
{
    // Halaman utama Diagnosis
    public function index()
    {
        return view('diagnosis.index');
    }

    // Mengambil daftar permintaan servis
    private function daftarPermintaan()
    {
        return DB::table('service_requests')
            ->select(
                'id',
                'request_code',
                'device_brand',
                'device_model'
            )
            ->orderByDesc('id')
            ->get();
    }

    // S4-3-a: Form pemeriksaan kondisi perangkat
    public function periksa()
    {
        $permintaan = $this->daftarPermintaan();

        return view('diagnosis.periksa', compact('permintaan'));
    }

    // Simpan pemeriksaan kondisi perangkat
    public function simpanPeriksa(Request $request)
    {
        $validated = $request->validate([
            'service_request_id' => 'required|exists:service_requests,id',
            'condition_description' => 'required|string|min:5',
        ], [
            'service_request_id.required' => 'Nomor permintaan servis wajib dipilih.',
            'service_request_id.exists' => 'Permintaan servis tidak ditemukan.',
            'condition_description.required' => 'Kondisi perangkat wajib diisi.',
            'condition_description.min' => 'Keterangan kondisi minimal 5 karakter.',
        ]);

        DB::table('device_condition_checks')->updateOrInsert(
            [
                'service_request_id' => $validated['service_request_id'],
            ],
            [
               'checked_by' => Auth::id() ?? 1,
                'condition_description' => $validated['condition_description'],
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        return redirect()
            ->route('diagnosis.periksa')
            ->with('status', [
                'judul' => 'Berhasil!',
                'pesan' => 'Pemeriksaan kondisi perangkat berhasil disimpan.',
                'icon' => 'success'
            ]);
    }

    // S4-3-b: Form hasil diagnosis
    public function hasilDiagnosis()
    {
        $permintaan = DB::table('service_requests')
            ->join(
                'device_condition_checks',
                'device_condition_checks.service_request_id',
                '=',
                'service_requests.id'
            )
            ->select(
                'service_requests.id',
                'service_requests.request_code',
                'service_requests.device_brand',
                'service_requests.device_model'
            )
            ->orderByDesc('service_requests.id')
            ->get();

        return view('diagnosis.hasil-diagnosis', compact('permintaan'));
    }

    // Simpan hasil diagnosis
    public function simpanDiagnosis(Request $request)
    {
        $validated = $request->validate([
            'service_request_id' => 'required|exists:service_requests,id',
            'diagnosis_result' => 'required|string|min:5',
            'damage_type' => 'required|string|max:150',
        ], [
            'service_request_id.required' => 'Nomor permintaan servis wajib dipilih.',
            'service_request_id.exists' => 'Permintaan servis tidak ditemukan.',
            'diagnosis_result.required' => 'Hasil diagnosis wajib diisi.',
            'diagnosis_result.min' => 'Hasil diagnosis minimal 5 karakter.',
            'damage_type.required' => 'Jenis kerusakan wajib dipilih.',
        ]);

        $sudahDiperiksa = DB::table('device_condition_checks')
            ->where('service_request_id', $validated['service_request_id'])
            ->exists();

        if (!$sudahDiperiksa) {
            return back()
                ->withInput()
                ->withErrors([
                    'service_request_id' => 'Perangkat harus diperiksa terlebih dahulu.',
                ]);
        }

        DB::table('service_diagnoses')->updateOrInsert(
            [
                'service_request_id' => $validated['service_request_id'],
            ],
            [
                'diagnosed_by' => Auth::id() ?? 1,
                'diagnosis_result' => $validated['diagnosis_result'],
                'damage_type' => $validated['damage_type'],
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        return redirect()
            ->route('diagnosis.hasil')
            ->with('status', [
                'judul' => 'Berhasil!',
                'pesan' => 'Hasil diagnosis berhasil disimpan.',
                'icon' => 'success'
            ]);
    }

    // S4-3-c: Form penyebab dan tindakan
    public function penyebabTindakan()
    {
        $permintaan = DB::table('service_requests')
            ->join(
                'service_diagnoses',
                'service_diagnoses.service_request_id',
                '=',
                'service_requests.id'
            )
            ->select(
                'service_requests.id',
                'service_requests.request_code',
                'service_requests.device_brand',
                'service_requests.device_model'
            )
            ->orderByDesc('service_requests.id')
            ->get();

        return view('diagnosis.penyebab-tindakan', compact('permintaan'));
    }

    // Simpan penyebab dan tindakan perbaikan
    public function simpanTindakan(Request $request)
    {
        $validated = $request->validate([
            'service_request_id' => 'required|exists:service_requests,id',
            'damage_cause' => 'required|string|min:5',
            'recommended_action' => 'required|string|min:5',
        ], [
            'service_request_id.required' => 'Nomor permintaan servis wajib dipilih.',
            'service_request_id.exists' => 'Permintaan servis tidak ditemukan.',
            'damage_cause.required' => 'Penyebab kerusakan wajib diisi.',
            'damage_cause.min' => 'Penyebab kerusakan minimal 5 karakter.',
            'recommended_action.required' => 'Tindakan perbaikan wajib diisi.',
            'recommended_action.min' => 'Tindakan perbaikan minimal 5 karakter.',
        ]);

        $sudahDiagnosis = DB::table('service_diagnoses')
            ->where('service_request_id', $validated['service_request_id'])
            ->exists();

        if (!$sudahDiagnosis) {
            return back()
                ->withInput()
                ->withErrors([
                    'service_request_id' => 'Hasil diagnosis harus dicatat terlebih dahulu.',
                ]);
        }

        DB::table('repair_recommendations')->updateOrInsert(
            [
                'service_request_id' => $validated['service_request_id'],
            ],
            [
                'created_by' => Auth::id() ?? 1,
                'damage_cause' => $validated['damage_cause'],
                'recommended_action' => $validated['recommended_action'],
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        return redirect()
            ->route('diagnosis.tindakan')
            ->with('status', [
                'judul' => 'Berhasil!',
                'pesan' => 'Penyebab dan tindakan perbaikan berhasil disimpan.',
                'icon' => 'success'
            ]);
    }
}
