<?php

namespace App\Http\Controllers;

use App\Models\WorkLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class Cpengerjaanservis extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX - Daftar servis yang ditugaskan kepada teknisi
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $teknisiId = Auth::id();

        $data = DB::table('service_assignments as sa')
            ->join(
                'service_requests as sr',
                'sr.id',
                '=',
                'sa.service_request_id'
            )
            ->where('sa.technician_id', $teknisiId)
            ->whereIn('sa.assignment_status', [
                'ditugaskan',
                'diterima',
                'berjalan',
            ])
            ->select(
                'sa.id as assignment_id',
                'sa.service_request_id',
                'sa.technician_id',
                'sa.assignment_status',
                'sr.request_code',
                'sr.device_category',
                'sr.device_brand',
                'sr.device_model',
                'sr.customer_complaint',
                'sr.request_status'
            )
            ->orderByDesc('sa.assigned_at')
            ->get();

        return view(
            'pengerjaan_servis.index',
            compact('data')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL - Informasi servis dan riwayat pengerjaan
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $teknisiId = Auth::id();

        $servis = DB::table('service_assignments as sa')
            ->join(
                'service_requests as sr',
                'sr.id',
                '=',
                'sa.service_request_id'
            )
            ->where('sa.id', $id)
            ->where('sa.technician_id', $teknisiId)
            ->select(
                'sa.id as assignment_id',
                'sa.service_request_id',
                'sa.technician_id',
                'sa.assignment_status',
                'sr.request_code',
                'sr.device_category',
                'sr.device_brand',
                'sr.device_model',
                'sr.customer_complaint',
                'sr.request_status'
            )
            ->first();

        if (!$servis) {
            return redirect()
                ->route('pengerjaan-servis.index')
                ->with('error', 'Data servis tidak ditemukan atau bukan tugas Anda.');
        }

        $riwayat = WorkLog::where(
            'service_request_id',
            $servis->service_request_id
        )
        ->where('technician_id', $teknisiId)
        ->orderByDesc('work_date')
        ->get();

        return view(
            'pengerjaan_servis.show',
            compact('servis', 'riwayat')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | S4-6-a - Simpan tindakan perbaikan dan komponen pengganti
    |--------------------------------------------------------------------------
    */

    public function simpanTindakan(Request $request, $id)
    {
        $servis = $this->cekPenugasan($id);

        if (!$servis) {
            return back()->with(
                'error',
                'Penugasan servis tidak ditemukan.'
            );
        }

        $validator = Validator::make($request->all(), [
            'work_description' => 'required|string',
            'component_used' => 'nullable|string|max:180',
            'quantity' => 'nullable|integer|min:0',
            'notes' => 'nullable|string',
        ], [
            'work_description.required' =>
                'Tindakan perbaikan wajib diisi.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::transaction(function () use ($request, $servis) {
                WorkLog::create([
                    'service_request_id' =>
                        $servis->service_request_id,

                    'technician_id' =>
                        Auth::id(),

                    'work_date' =>
                        now(),

                    'work_description' =>
                        $request->work_description,

                    'component_used' =>
                        $request->component_used,

                    'quantity' =>
                        $request->quantity ?? 0,

                    'work_result' =>
                        null,

                    'work_status' =>
                        'dalam_pengerjaan',

                    'notes' =>
                        $request->notes,
                ]);
            });

            return redirect()
                ->route('pengerjaan-servis.show', $id)
                ->with(
                    'success',
                    'Data tindakan perbaikan berhasil disimpan.'
                );

        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Gagal menyimpan tindakan perbaikan: ' . $e->getMessage()
                );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | S4-6-b - Simpan kendala dan hasil akhir servis
    |--------------------------------------------------------------------------
    */

    public function simpanHasil(Request $request, $id)
    {
        $servis = $this->cekPenugasan($id);

        if (!$servis) {
            return back()->with(
                'error',
                'Penugasan servis tidak ditemukan.'
            );
        }

        $validator = Validator::make($request->all(), [
            'work_result' => 'required|string',
            'notes' => 'nullable|string',
        ], [
            'work_result.required' =>
                'Kendala dan hasil akhir servis wajib diisi.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $log = WorkLog::where(
                'service_request_id',
                $servis->service_request_id
            )
            ->where('technician_id', Auth::id())
            ->latest('work_date')
            ->first();

            if (!$log) {
                return back()->with(
                    'error',
                    'Catat tindakan perbaikan terlebih dahulu.'
                );
            }

            $log->update([
                'work_result' => $request->work_result,
                'notes' => $request->notes,
            ]);

            return redirect()
                ->route('pengerjaan-servis.show', $id)
                ->with(
                    'success',
                    'Kendala dan hasil akhir servis berhasil disimpan.'
                );

        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Gagal menyimpan hasil akhir servis: ' . $e->getMessage()
                );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | S4-7-a - Memperbarui status pengerjaan servis
    |--------------------------------------------------------------------------
    */

    public function perbaruiStatus(Request $request, $id)
    {
        $servis = $this->cekPenugasan($id);

        if (!$servis) {
            return back()->with(
                'error',
                'Penugasan servis tidak ditemukan.'
            );
        }

        $validator = Validator::make($request->all(), [
            'work_status' => 'required|in:menunggu,dalam_pengerjaan,tertunda,selesai',
            'work_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $log = WorkLog::where(
                'service_request_id',
                $servis->service_request_id
            )
            ->where('technician_id', Auth::id())
            ->latest('work_date')
            ->first();

            if (!$log) {
                return back()->with(
                    'error',
                    'Catat tindakan perbaikan terlebih dahulu.'
                );
            }

            $log->update([
                'work_status' => $request->work_status,
                'work_date' => $request->work_date,
                'notes' => $request->notes,
            ]);

            return redirect()
                ->route('pengerjaan-servis.show', $id)
                ->with(
                    'success',
                    'Status pengerjaan servis berhasil diperbarui.'
                );

        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Gagal memperbarui status servis: ' . $e->getMessage()
                );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | S4-7-b - Mencatat alasan perangkat tidak dapat diperbaiki
    |--------------------------------------------------------------------------
    */

    public function simpanAlasan(Request $request, $id)
    {
        $servis = $this->cekPenugasan($id);

        if (!$servis) {
            return back()->with(
                'error',
                'Penugasan servis tidak ditemukan.'
            );
        }

        $validator = Validator::make($request->all(), [
            'alasan_tidak_diperbaiki' => 'required|string',
        ], [
            'alasan_tidak_diperbaiki.required' =>
                'Alasan perangkat tidak dapat diperbaiki wajib diisi.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $log = WorkLog::where(
                'service_request_id',
                $servis->service_request_id
            )
            ->where('technician_id', Auth::id())
            ->latest('work_date')
            ->first();

            if (!$log) {
                return back()->with(
                    'error',
                    'Catat tindakan perbaikan terlebih dahulu.'
                );
            }

            $log->update([
                'work_result' =>
                    'Tidak Dapat Diperbaiki: ' .
                    $request->alasan_tidak_diperbaiki,

                'work_status' =>
                    'selesai',

                'notes' =>
                    $request->alasan_tidak_diperbaiki,
            ]);

            return redirect()
                ->route('pengerjaan-servis.show', $id)
                ->with(
                    'success',
                    'Alasan perangkat tidak dapat diperbaiki berhasil disimpan.'
                );

        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Gagal menyimpan alasan: ' . $e->getMessage()
                );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Pemeriksaan kepemilikan penugasan teknisi
    |--------------------------------------------------------------------------
    */

    private function cekPenugasan($id)
    {
        return DB::table('service_assignments as sa')
            ->join(
                'service_requests as sr',
                'sr.id',
                '=',
                'sa.service_request_id'
            )
            ->where('sa.id', $id)
            ->where('sa.technician_id', Auth::id())
            ->select(
                'sa.id as assignment_id',
                'sa.service_request_id',
                'sa.technician_id',
                'sr.request_code',
                'sr.device_category',
                'sr.device_brand',
                'sr.device_model',
                'sr.customer_complaint',
                'sr.request_status'
            )
            ->first();
    }
}
