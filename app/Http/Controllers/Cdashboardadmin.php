<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class Cdashboardadmin extends Controller
{
    public function index()
    {
        // Memastikan hanya Admin yang dapat membuka dashboard.
        if (!Auth::check() || Auth::user()->level !== 'admin') {
            abort(403, 'Anda tidak memiliki akses ke Dashboard Admin.');
        }

        // ==========================================
        // 1. STATISTIK PERMINTAAN SERVIS
        // ==========================================

        $totalPermintaan = DB::table('service_requests')->count();

        $dalamPengerjaan = DB::table('service_requests')
            ->where('request_status', 'dalam_pengerjaan')
            ->count();

        $menungguPersetujuan = DB::table('service_requests')
            ->where('request_status', 'menunggu_persetujuan')
            ->count();

        $servisSelesai = DB::table('service_requests')
            ->where('request_status', 'selesai')
            ->count();

        $penjemputanHariIni = DB::table('service_requests')
            ->where('request_method', 'jemput_perangkat')
            ->whereDate(
                Schema::hasColumn('service_requests', 'submitted_at')
                    ? 'submitted_at'
                    : 'created_at',
                today()
            )
            ->count();

        // ==========================================
        // 2. PERMINTAAN SERVIS TERBARU
        // ==========================================

        $permintaanTerbaru = DB::table('service_requests')
            ->leftJoin(
                'users',
                'users.id',
                '=',
                'service_requests.customer_id'
            )
            ->select(
                'service_requests.id',
                'service_requests.request_code',
                'service_requests.created_at',
                'service_requests.device_category',
                'service_requests.device_brand',
                'service_requests.device_model',
                'service_requests.customer_complaint',
                'service_requests.request_status',
                'users.name as nama_pelanggan'
            )
            ->orderByDesc('service_requests.id')
            ->limit(5)
            ->get();

        // ==========================================
        // 3. PENGERJAAN SERVIS TERBARU
        // ==========================================

        $pengerjaanTerbaru = DB::table('service_requests')
            ->leftJoin(
                'users',
                'users.id',
                '=',
                'service_requests.customer_id'
            )
            ->whereIn('service_requests.request_status', [
                'dalam_pengerjaan',
                'menunggu_penugasan',
                'menunggu_pembayaran',
                'siap_diambil'
            ])
            ->select(
                'service_requests.id',
                'service_requests.request_code',
                'service_requests.created_at',
                'service_requests.device_category',
                'service_requests.device_brand',
                'service_requests.device_model',
                'service_requests.request_status',
                'users.name as nama_pelanggan'
            )
            ->orderByDesc('service_requests.updated_at')
            ->limit(5)
            ->get();

        // ==========================================
        // 4. PENJEMPUTAN SERVIS HARI INI
        // ==========================================

        $kolomTanggal = Schema::hasColumn(
            'service_requests',
            'submitted_at'
        ) ? 'submitted_at' : 'created_at';

        $penjemputanTerbaru = DB::table('service_requests')
            ->leftJoin(
                'users',
                'users.id',
                '=',
                'service_requests.customer_id'
            )
            ->where('service_requests.request_method', 'jemput_perangkat')
            ->whereDate('service_requests.' . $kolomTanggal, today())
            ->select(
                'service_requests.id',
                'service_requests.request_code',
                'service_requests.device_category',
                'service_requests.device_brand',
                'service_requests.device_model',
                'service_requests.request_status',
                'service_requests.created_at',
                'users.name as nama_pelanggan'
            )
            ->orderByDesc('service_requests.id')
            ->limit(5)
            ->get();

        // ==========================================
        // 5. PEMBAYARAN TERBARU
        // ==========================================

        $pembayaranTerbaru = collect();

        if (Schema::hasTable('payments')) {
            $pembayaranTerbaru = DB::table('payments')
                ->orderByDesc('id')
                ->limit(5)
                ->get();
        }

        // ==========================================
        // 6. KIRIM DATA KE VIEW
        // ==========================================

        return view('dashboard.admin', compact(
            'totalPermintaan',
            'dalamPengerjaan',
            'menungguPersetujuan',
            'servisSelesai',
            'penjemputanHariIni',
            'permintaanTerbaru',
            'pengerjaanTerbaru',
            'penjemputanTerbaru',
            'pembayaranTerbaru'
        ));
    }
}