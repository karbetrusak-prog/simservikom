<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CPersetujuanEstimasiController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Query estimasi terbaru setiap nomor servis
    |--------------------------------------------------------------------------
    */

    private function estimasiTerbaru()
    {
        $latest = DB::table('service_estimates')
            ->selectRaw('MAX(id) as id')
            ->groupBy('service_request_id');

        return DB::table('service_estimates as e')
            ->joinSub($latest, 'latest', function ($join) {
                $join->on('e.id', '=', 'latest.id');
            })
            ->join('service_requests as sr', 'sr.id', '=', 'e.service_request_id')
            ->join('users as u', 'u.id', '=', 'sr.customer_id')
            ->leftJoin('estimate_approvals as ea', 'ea.estimate_id', '=', 'e.id')
            ->select(
                'e.*',
                'sr.request_code',
                'sr.device_category',
                'sr.device_brand',
                'sr.device_model',
                'sr.customer_complaint',
                'sr.customer_id',
                'u.name as nama_pelanggan',
                'ea.approval_status',
                'ea.response_notes',
                'ea.responded_at'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | S1-3-a: Daftar estimasi milik pelanggan
    |--------------------------------------------------------------------------
    */

    public function indexPelanggan()
    {
        $estimasi = $this->estimasiTerbaru()
            ->where('sr.customer_id', Auth::id())
            ->where('e.estimate_status', 'disetujui')
            ->whereNotNull('e.sent_at')
            ->orderByDesc('e.sent_at')
            ->get();

        return view('persetujuan-estimasi.pelanggan.index', compact('estimasi'));
    }

    /*
    |--------------------------------------------------------------------------
    | S1-3-a: Rincian estimasi pelanggan
    |--------------------------------------------------------------------------
    */

    public function detailPelanggan($id)
    {
        $estimasi = $this->estimasiTerbaru()
            ->where('e.id', $id)
            ->where('sr.customer_id', Auth::id())
            ->where('e.estimate_status', 'disetujui')
            ->whereNotNull('e.sent_at')
            ->firstOrFail();

        $detail = DB::table('estimate_items')
            ->where('estimate_id', $estimasi->id)
            ->orderBy('id')
            ->get();

        $approval = DB::table('estimate_approvals')
            ->where('estimate_id', $estimasi->id)
            ->where('customer_id', Auth::id())
            ->first();

        return view(
            'persetujuan-estimasi.pelanggan.detail',
            compact('estimasi', 'detail', 'approval')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | S1-3-b: Menyetujui atau menolak estimasi
    |--------------------------------------------------------------------------
    */

    public function keputusanPelanggan(Request $request, $id)
    {
        $request->validate([
            'keputusan' => 'required|in:disetujui,ditolak',
            'response_notes' => 'nullable|string|max:1000',
        ]);

        DB::beginTransaction();

        try {
            $estimasi = DB::table('service_estimates as e')
                ->join('service_requests as sr', 'sr.id', '=', 'e.service_request_id')
                ->where('e.id', $id)
                ->where('sr.customer_id', Auth::id())
                ->where('e.estimate_status', 'disetujui')
                ->whereNotNull('e.sent_at')
                ->lockForUpdate()
                ->select(
                'e.*',
                'sr.id as request_id',
                'sr.request_code'
            )
            ->first();
                

            if (!$estimasi) {
                abort(404);
            }

            $approval = DB::table('estimate_approvals')
                ->where('estimate_id', $id)
                ->where('customer_id', Auth::id())
                ->lockForUpdate()
                ->first();

            if ($approval && $approval->approval_status !== 'menunggu') {
                DB::rollBack();

                return redirect()
                    ->route('persetujuan-estimasi.pelanggan.detail', $id)
                    ->with('error', 'Keputusan untuk estimasi ini sudah pernah diberikan.');
            }

            $waktu = now();

            $dataApproval = [
                'approval_status' => $request->keputusan,
                'response_notes' => $request->response_notes,
                'responded_at' => $waktu,
                'updated_at' => $waktu,
            ];

            if ($approval) {
                DB::table('estimate_approvals')
                    ->where('id', $approval->id)
                    ->update($dataApproval);
            } else {
                DB::table('estimate_approvals')->insert([
                    'estimate_id' => $id,
                    'customer_id' => Auth::id(),
                    'approval_status' => $request->keputusan,
                    'response_notes' => $request->response_notes,
                    'responded_at' => $waktu,
                    'created_at' => $waktu,
                    'updated_at' => $waktu,
                ]);
            }

            // Kirim notifikasi kepada teknisi/admin yang dituju.
            // Notifikasi ini ditujukan kepada pemilik proses servis
            // melalui akun yang tersedia pada sistem.

            $judul = $request->keputusan === 'disetujui'
                ? 'Estimasi Biaya Disetujui'
                : 'Estimasi Biaya Ditolak';

            $pesan = Auth::user()->name . ' telah ' .
                ($request->keputusan === 'disetujui' ? 'menyetujui' : 'menolak') .
                ' estimasi biaya servis ' . $estimasi->request_code . '.';

            $penerima = DB::table('users')
                ->whereIn('level', ['teknisi', 'admin'])
                ->pluck('id');

            foreach ($penerima as $userId) {
                DB::table('notifications')->insert([
                    'user_id' => $userId,
                    'service_request_id' => $estimasi->request_id,
                    'title' => $judul,
                    'message' => $pesan,
                    'notification_type' => 'persetujuan_estimasi',
                    'target_url' => route('persetujuan-estimasi.teknisi.index'),
                    'read_at' => null,
                    'created_at' => $waktu,
                    'updated_at' => $waktu,
                ]);
            }

            DB::commit();

            return redirect()
                ->route('persetujuan-estimasi.pelanggan.index')
                ->with('success', 'Keputusan estimasi biaya berhasil disimpan.');

        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | S4-5-a: Daftar status persetujuan untuk teknisi
    |--------------------------------------------------------------------------
    */

    public function indexTeknisi(Request $request)
    {
        $query = $this->estimasiTerbaru();

        if ($request->filled('status')) {
            if ($request->status === 'menunggu') {
                $query->where(function ($q) {
                    $q->whereNull('ea.approval_status')
                      ->orWhere('ea.approval_status', 'menunggu');
                });
            } else {
                $query->where('ea.approval_status', $request->status);
            }
        }

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('sr.request_code', 'like', "%{$cari}%")
                  ->orWhere('u.name', 'like', "%{$cari}%");
            });
        }

        $estimasi = $query
            ->where('e.estimate_status', 'disetujui')
            ->whereNotNull('e.sent_at')
            ->orderByDesc('e.sent_at')
            ->get();

        return view('persetujuan-estimasi.teknisi.index', compact('estimasi'));
    }

    /*
    |--------------------------------------------------------------------------
    | S4-5-a: Rincian status persetujuan teknisi
    |--------------------------------------------------------------------------
    */

    public function detailTeknisi($id)
    {
        $estimasi = $this->estimasiTerbaru()
            ->where('e.id', $id)
            ->where('e.estimate_status', 'disetujui')
            ->whereNotNull('e.sent_at')
            ->firstOrFail();

        $detail = DB::table('estimate_items')
            ->where('estimate_id', $estimasi->id)
            ->orderBy('id')
            ->get();

        $approval = DB::table('estimate_approvals')
            ->where('estimate_id', $estimasi->id)
            ->where('customer_id', $estimasi->customer_id)
            ->first();

        return view(
            'persetujuan-estimasi.teknisi.detail',
            compact('estimasi', 'detail', 'approval')
        );
    }
}
