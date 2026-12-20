<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Cdashboardteknisi extends Controller
{
    public function index(Request $request)
    {
        // Memastikan pengguna sudah login sebagai teknisi.
        if (!Auth::check() || Auth::user()->level !== 'teknisi') {
            abort(403, 'Anda tidak memiliki akses ke Dashboard Teknisi.');
        }

        $teknisiId = Auth::id();

        // Query dasar pekerjaan teknisi yang sedang login.
        $queryDasar = DB::table('service_assignments as sa')
            ->join('service_requests as sr', 'sr.id', '=', 'sa.service_request_id')
            ->leftJoin('users as u', 'u.id', '=', 'sr.customer_id')
            ->where('sa.technician_id', $teknisiId);

        // Statistik pekerjaan.
        $menungguPenjemputan = (clone $queryDasar)
            ->where('sr.request_method', 'jemput_perangkat')
            ->whereIn('sr.request_status', [
                'menunggu_penjemputan',
                'menunggu_penerimaan'
            ])
            ->count();

        $servisDiToko = (clone $queryDasar)
            ->where('sr.request_method', 'antar_ke_toko')
            ->whereNotIn('sr.request_status', ['selesai', 'dibatalkan'])
            ->count();

        $sedangDikerjakan = (clone $queryDasar)
            ->whereIn('sa.assignment_status', ['diterima', 'berjalan'])
            ->count();

        $menungguPengembalian = (clone $queryDasar)
            ->whereIn('sr.request_status', ['siap_diambil'])
            ->count();

        $pekerjaanSelesai = (clone $queryDasar)
            ->where('sa.assignment_status', 'selesai')
            ->count();

        // Pencarian pekerjaan.
        $pekerjaanQuery = (clone $queryDasar)
            ->select(
                'sa.id as assignment_id',
                'sa.assignment_status',
                'sa.assigned_at',
                'sa.scheduled_start',
                'sa.scheduled_end',
                'sa.notes as catatan_penugasan',
                'sr.id as service_request_id',
                'sr.request_code',
                'sr.request_method',
                'sr.request_status',
                'sr.submitted_at',
                'sr.device_category',
                'sr.device_brand',
                'sr.device_model',
                'sr.customer_complaint',
                'u.name as nama_pelanggan',
                'u.whatsapp',
                'u.address'
            );

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $pekerjaanQuery->where(function ($q) use ($cari) {
                $q->where('sr.request_code', 'like', "%{$cari}%")
                    ->orWhere('u.name', 'like', "%{$cari}%")
                    ->orWhere('sr.device_brand', 'like', "%{$cari}%")
                    ->orWhere('sr.device_model', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'penjemputan') {
                $pekerjaanQuery->where('sr.request_method', 'jemput_perangkat');
            } elseif ($request->status === 'toko') {
                $pekerjaanQuery->where('sr.request_method', 'antar_ke_toko');
            } elseif ($request->status === 'selesai') {
                $pekerjaanQuery->where('sa.assignment_status', 'selesai');
            } elseif ($request->status === 'berjalan') {
                $pekerjaanQuery->whereIn('sa.assignment_status', ['diterima', 'berjalan']);
            }
        }

        $pekerjaan = $pekerjaanQuery
            ->orderByDesc('sa.assigned_at')
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.teknisi', compact(
            'menungguPenjemputan',
            'servisDiToko',
            'sedangDikerjakan',
            'menungguPengembalian',
            'pekerjaanSelesai',
            'pekerjaan'
        ));
    }
}
