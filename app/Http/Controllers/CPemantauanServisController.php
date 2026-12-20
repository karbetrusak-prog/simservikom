<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CPemantauanServisController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HELPER VALIDASI HAK AKSES
    |--------------------------------------------------------------------------
    */

    private function cekLevel(array $levels)
    {
        $user = Auth::user();

        if (!$user) {
            abort(401, 'Silakan login terlebih dahulu.');
        }

        if (!in_array($user->level, $levels)) {
            abort(403, 'Anda tidak memiliki hak akses.');
        }
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS SERVIS PELANGGAN
    |--------------------------------------------------------------------------
    */

    public function indexStatus(Request $request)
    {
        $this->cekLevel(['pelanggan']);

        $query = DB::table('service_requests')
            ->where('customer_id', Auth::id());

        // Pencarian
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {
                $q->where('request_code', 'like', "%{$keyword}%")
                    ->orWhere('device_category', 'like', "%{$keyword}%")
                    ->orWhere('customer_complaint', 'like', "%{$keyword}%");
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('request_status', $request->status);
        }

        // Data daftar wajib paginator
        $servis = $query
            ->orderByDesc('submitted_at')
            ->paginate(10)
            ->withQueryString();

        return view(
            'pemantauan.pelanggan.detail-status',
            compact('servis')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL STATUS SERVIS PELANGGAN
    |--------------------------------------------------------------------------
    */

    public function detailStatus($id)
    {
        $this->cekLevel(['pelanggan']);

        $servis = DB::table('service_requests')
            ->where('id', $id)
            ->where('customer_id', Auth::id())
            ->first();

        if (!$servis) {
            abort(404, 'Data servis tidak ditemukan.');
        }

        $diagnosis = DB::table('diagnoses')
            ->where('service_request_id', $id)
            ->orderByDesc('diagnostic_date')
            ->get();

        $assignment = DB::table('service_assignments')
            ->where('service_request_id', $id)
            ->first();

        $workLogs = DB::table('work_logs')
            ->where('service_request_id', $id)
            ->orderBy('work_date')
            ->get();

        $riwayatStatus = DB::table('service_request_status_histories')
            ->where('service_request_id', $id)
            ->orderBy('changed_at')
            ->get();

        $estimasi = DB::table('service_estimates')
            ->where('service_request_id', $id)
            ->orderByDesc('created_at')
            ->first();

        $repairRecommendations = DB::table('repair_recommendations')
            ->where('service_request_id', $id)
            ->orderByDesc('created_at')
            ->get();

        return view(
            'pemantauan.pelanggan.detail-status',
            compact(
                'servis',
                'diagnosis',
                'assignment',
                'workLogs',
                'riwayatStatus',
                'estimasi',
                'repairRecommendations'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RIWAYAT SERVIS PELANGGAN
    |--------------------------------------------------------------------------
    */

    public function indexRiwayat(Request $request)
    {
        $this->cekLevel(['pelanggan']);

        $query = DB::table('service_requests')
            ->where('customer_id', Auth::id());

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {
                $q->where('request_code', 'like', "%{$keyword}%")
                    ->orWhere('device_category', 'like', "%{$keyword}%")
                    ->orWhere('customer_complaint', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('request_status', $request->status);
        }

        if ($request->filled('tanggal_awal')) {
            $query->whereDate(
                'submitted_at',
                '>=',
                $request->tanggal_awal
            );
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate(
                'submitted_at',
                '<=',
                $request->tanggal_akhir
            );
        }

        $servis = $query
            ->orderByDesc('submitted_at')
            ->paginate(10)
            ->withQueryString();

        return view(
            'pemantauan.pelanggan.riwayat',
            compact('servis')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL RIWAYAT SERVIS PELANGGAN
    |--------------------------------------------------------------------------
    */

    public function detailRiwayat($id)
    {
        $this->cekLevel(['pelanggan']);

        $servis = DB::table('service_requests')
            ->where('id', $id)
            ->where('customer_id', Auth::id())
            ->first();

        if (!$servis) {
            abort(404, 'Riwayat servis tidak ditemukan.');
        }

        $diagnosis = DB::table('diagnoses')
            ->where('service_request_id', $id)
            ->orderByDesc('diagnostic_date')
            ->get();

        $workLogs = DB::table('work_logs')
            ->where('service_request_id', $id)
            ->orderBy('work_date')
            ->get();

        $assignment = DB::table('service_assignments')
            ->where('service_request_id', $id)
            ->first();

        $riwayatStatus = DB::table('service_request_status_histories')
            ->where('service_request_id', $id)
            ->orderBy('changed_at')
            ->get();

        $estimasi = DB::table('service_estimates')
            ->where('service_request_id', $id)
            ->orderByDesc('created_at')
            ->first();

        return view(
            'pemantauan.pelanggan.riwayat',
            compact(
                'servis',
                'diagnosis',
                'workLogs',
                'assignment',
                'riwayatStatus',
                'estimasi'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PEMANTAUAN SERVIS ADMIN
    |--------------------------------------------------------------------------
    */

    public function indexAdmin(Request $request)
    {
        $this->cekLevel(['admin']);

        $query = DB::table('service_requests as sr')
            ->leftJoin('users as u', 'sr.customer_id', '=', 'u.id')
            ->select(
                'sr.*',
                'u.name as nama_pelanggan'
            );

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {
                $q->where('sr.request_code', 'like', "%{$keyword}%")
                    ->orWhere('u.name', 'like', "%{$keyword}%")
                    ->orWhere('sr.device_category', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('sr.request_status', $request->status);
        }

        $servis = $query
            ->orderByDesc('sr.submitted_at')
            ->paginate(10)
            ->withQueryString();

        return view(
            'pemantauan.admin.index',
            compact('servis')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL PEMANTAUAN SERVIS ADMIN
    |--------------------------------------------------------------------------
    */

    public function detailAdmin($id)
    {
        $this->cekLevel(['admin']);

        $servis = DB::table('service_requests as sr')
            ->leftJoin('users as u', 'sr.customer_id', '=', 'u.id')
            ->select(
                'sr.*',
                'u.name as nama_pelanggan'
            )
            ->where('sr.id', $id)
            ->first();

        if (!$servis) {
            abort(404, 'Data servis tidak ditemukan.');
        }

        $assignment = DB::table('service_assignments as sa')
            ->leftJoin(
                'users as teknisi',
                'sa.technician_id',
                '=',
                'teknisi.id'
            )
            ->where('sa.service_request_id', $id)
            ->select(
                'sa.*',
                'teknisi.name as nama_teknisi'
            )
            ->first();

        $diagnosis = DB::table('diagnoses')
            ->where('service_request_id', $id)
            ->orderByDesc('diagnostic_date')
            ->get();

        $workLogs = DB::table('work_logs')
            ->where('service_request_id', $id)
            ->orderBy('work_date')
            ->get();

        $riwayatStatus = DB::table('service_request_status_histories')
            ->where('service_request_id', $id)
            ->orderBy('changed_at')
            ->get();

        $estimasi = DB::table('service_estimates')
            ->where('service_request_id', $id)
            ->orderByDesc('created_at')
            ->first();

        $repairRecommendations = DB::table('repair_recommendations')
            ->where('service_request_id', $id)
            ->orderByDesc('created_at')
            ->get();

        return view(
            'pemantauan.admin.detail',
            compact(
                'servis',
                'assignment',
                'diagnosis',
                'workLogs',
                'riwayatStatus',
                'estimasi',
                'repairRecommendations'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RIWAYAT PEKERJAAN TEKNISI
    |--------------------------------------------------------------------------
    */

    public function indexTeknisi(Request $request)
    {
        $this->cekLevel(['teknisi']);

        $query = DB::table('service_assignments as sa')
            ->join(
                'service_requests as sr',
                'sa.service_request_id',
                '=',
                'sr.id'
            )
            ->leftJoin(
                'users as pelanggan',
                'sr.customer_id',
                '=',
                'pelanggan.id'
            )
            ->where('sa.technician_id', Auth::id())
            ->select(
                'sa.*',
                'sr.request_code',
                'sr.device_category',
                'sr.device_brand',
                'sr.device_model',
                'sr.customer_complaint',
                'sr.request_status',
                'sr.submitted_at',
                'pelanggan.name as nama_pelanggan'
            );

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {
                $q->where('sr.request_code', 'like', "%{$keyword}%")
                    ->orWhere('pelanggan.name', 'like', "%{$keyword}%")
                    ->orWhere('sr.device_category', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('sa.assignment_status', $request->status);
        }

        $pekerjaan = $query
            ->orderByDesc('sa.assigned_at')
            ->paginate(10)
            ->withQueryString();

        return view(
            'pemantauan.teknisi.riwayat',
            compact('pekerjaan')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL RIWAYAT PEKERJAAN TEKNISI
    |--------------------------------------------------------------------------
    */

    public function detailTeknisi($id)
    {
        $this->cekLevel(['teknisi']);

        $pekerjaan = DB::table('service_assignments as sa')
            ->join(
                'service_requests as sr',
                'sa.service_request_id',
                '=',
                'sr.id'
            )
            ->leftJoin(
                'users as pelanggan',
                'sr.customer_id',
                '=',
                'pelanggan.id'
            )
            ->where('sa.id', $id)
            ->where('sa.technician_id', Auth::id())
            ->select(
                'sa.*',
                'sr.request_code',
                'sr.device_category',
                'sr.device_brand',
                'sr.device_model',
                'sr.customer_complaint',
                'sr.request_status',
                'pelanggan.name as nama_pelanggan'
            )
            ->first();

        if (!$pekerjaan) {
            abort(404, 'Riwayat pekerjaan tidak ditemukan.');
        }

        $diagnosis = DB::table('diagnoses')
            ->where(
                'service_request_id',
                $pekerjaan->service_request_id
            )
            ->where('technician_id', Auth::id())
            ->orderByDesc('diagnostic_date')
            ->get();

        $workLogs = DB::table('work_logs')
            ->where(
                'service_request_id',
                $pekerjaan->service_request_id
            )
            ->where('technician_id', Auth::id())
            ->orderBy('work_date')
            ->get();

        $repairRecommendations = DB::table('repair_recommendations')
            ->where(
                'service_request_id',
                $pekerjaan->service_request_id
            )
            ->where('created_by', Auth::id())
            ->orderByDesc('created_at')
            ->get();

        return view(
            'pemantauan.teknisi.detail',
            compact(
                'pekerjaan',
                'diagnosis',
                'workLogs',
                'repairRecommendations'
            )
        );
    }
}
