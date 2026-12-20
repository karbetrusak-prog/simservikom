<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class CPemantauanPelaporanController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Hak Akses Pemilik Toko
    |--------------------------------------------------------------------------
    */

    private function periksaAkses()
    {
        if (!Auth::check() || Auth::user()->level !== 'pemilik_toko') {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Daftar Status Servis
    |--------------------------------------------------------------------------
    */

    private function daftarStatus()
    {
        return [
            'menunggu_pemeriksaan' => 'Menunggu Pemeriksaan',
            'diterima' => 'Diterima',
            'ditolak' => 'Ditolak',
            'menunggu_penjemputan' => 'Menunggu Penjemputan',
            'menunggu_penerimaan' => 'Menunggu Penerimaan',
            'dalam_diagnosis' => 'Dalam Diagnosis',
            'menunggu_estimasi' => 'Menunggu Estimasi',
            'menunggu_persetujuan' => 'Menunggu Persetujuan',
            'menunggu_penugasan' => 'Menunggu Penugasan',
            'dalam_pengerjaan' => 'Dalam Pengerjaan',
            'menunggu_pembayaran' => 'Menunggu Pembayaran',
            'siap_diambil' => 'Siap Diambil',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Normalisasi Filter Tanggal
    |--------------------------------------------------------------------------
    */

    private function filterTanggal(Request $request)
    {
        $tanggalAwal = $request->filled('tanggal_awal')
            ? $request->input('tanggal_awal')
            : Carbon::now()->startOfMonth()->toDateString();

        $tanggalAkhir = $request->filled('tanggal_akhir')
            ? $request->input('tanggal_akhir')
            : Carbon::now()->endOfMonth()->toDateString();

        return [
            'tanggalAwal' => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | S5-1-a
    | Melihat Dashboard Aktivitas Servis
    |--------------------------------------------------------------------------
    */

    public function dashboardAktivitas(Request $request)
    {
        $this->periksaAkses();

        $tanggal = $this->filterTanggal($request);

        $tanggalAwal = $tanggal['tanggalAwal'];
        $tanggalAkhir = $tanggal['tanggalAkhir'];

        $request->validate([
            'tanggal_awal' => ['nullable', 'date'],
            'tanggal_akhir' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_awal',
            ],
        ]);

        $queryTanggal = function ($query) use ($tanggalAwal, $tanggalAkhir) {
            $query->whereDate('submitted_at', '>=', $tanggalAwal)
                ->whereDate('submitted_at', '<=', $tanggalAkhir);
        };

        $totalServis = DB::table('service_requests')
            ->where($queryTanggal)
            ->count();

        $statusProses = [
            'diterima',
            'menunggu_penjemputan',
            'menunggu_penerimaan',
            'dalam_diagnosis',
            'menunggu_estimasi',
            'menunggu_persetujuan',
            'menunggu_penugasan',
            'dalam_pengerjaan',
            'menunggu_pembayaran',
            'siap_diambil',
        ];

        $servisProses = DB::table('service_requests')
            ->where($queryTanggal)
            ->whereIn('request_status', $statusProses)
            ->count();

        $servisSelesai = DB::table('service_requests')
            ->where($queryTanggal)
            ->where('request_status', 'selesai')
            ->count();

        $servisTidakDilanjutkan = DB::table('service_requests')
            ->where($queryTanggal)
            ->whereIn('request_status', [
                'ditolak',
                'dibatalkan',
            ])
            ->count();

        $grafikServis = DB::table('service_requests')
            ->selectRaw('DATE(submitted_at) as tanggal, COUNT(*) as total')
            ->where($queryTanggal)
            ->groupBy(DB::raw('DATE(submitted_at)'))
            ->orderBy('tanggal')
            ->get();

        $statistikStatus = DB::table('service_requests')
            ->select(
                'request_status',
                DB::raw('COUNT(*) as total')
            )
            ->where($queryTanggal)
            ->groupBy('request_status')
            ->orderByDesc('total')
            ->get();

        $statistikPerangkat = DB::table('service_requests')
            ->select(
                'device_category',
                DB::raw('COUNT(*) as total')
            )
            ->where($queryTanggal)
            ->groupBy('device_category')
            ->orderByDesc('total')
            ->get();

        $servisTerbaru = DB::table('service_requests as sr')
            ->leftJoin('users as pelanggan', 'sr.customer_id', '=', 'pelanggan.id')
            ->leftJoin('service_types as st', 'sr.service_type_id', '=', 'st.id')
            ->whereDate('sr.submitted_at', '>=', $tanggalAwal)
            ->whereDate('sr.submitted_at', '<=', $tanggalAkhir)
            ->select(
                'sr.id',
                'sr.request_code',
                'sr.device_category',
                'sr.device_brand',
                'sr.device_model',
                'sr.request_status',
                'sr.submitted_at',
                'pelanggan.name as nama_pelanggan',
                'st.service_name'
            )
            ->orderByDesc('sr.submitted_at')
            ->limit(10)
            ->get();

        return view('pemilik.dashboard_aktivitas', [
            'tanggalAwal' => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
            'totalServis' => $totalServis,
            'servisProses' => $servisProses,
            'servisSelesai' => $servisSelesai,
            'servisTidakDilanjutkan' => $servisTidakDilanjutkan,
            'grafikServis' => $grafikServis,
            'statistikStatus' => $statistikStatus,
            'statistikPerangkat' => $statistikPerangkat,
            'servisTerbaru' => $servisTerbaru,
            'daftarStatus' => $this->daftarStatus(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | S5-2-a
    | Melihat Laporan Operasional Servis
    |--------------------------------------------------------------------------
    */

    public function laporanOperasional(Request $request)
    {
        $this->periksaAkses();

        $tanggal = $this->filterTanggal($request);

        $tanggalAwal = $tanggal['tanggalAwal'];
        $tanggalAkhir = $tanggal['tanggalAkhir'];

        $validated = $request->validate([
            'tanggal_awal' => ['nullable', 'date'],

            'tanggal_akhir' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_awal',
            ],

            'status_servis' => [
                'nullable',
                Rule::in(array_keys($this->daftarStatus())),
            ],

            'jenis_perangkat' => [
                'nullable',
                Rule::in([
                    'komputer_desktop',
                    'laptop',
                    'printer',
                ]),
            ],

            'teknisi' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')
                    ->where('level', 'teknisi'),
            ],
        ]);

        $statusServis = $validated['status_servis'] ?? '';
        $jenisPerangkat = $validated['jenis_perangkat'] ?? '';
        $teknisiId = $validated['teknisi'] ?? '';

        $query = DB::table('service_requests as sr')
            ->leftJoin('users as pelanggan', 'sr.customer_id', '=', 'pelanggan.id')
            ->leftJoin('service_types as st', 'sr.service_type_id', '=', 'st.id')
            ->whereDate('sr.submitted_at', '>=', $tanggalAwal)
            ->whereDate('sr.submitted_at', '<=', $tanggalAkhir);

        if ($statusServis !== '') {
            $query->where('sr.request_status', $statusServis);
        }

        if ($jenisPerangkat !== '') {
            $query->where('sr.device_category', $jenisPerangkat);
        }

        if ($teknisiId !== '') {
            $query->whereExists(function ($subquery) use ($teknisiId) {
                $subquery->selectRaw('1')
                    ->from('service_assignments as sa')
                    ->whereColumn('sa.service_request_id', 'sr.id')
                    ->where('sa.technician_id', $teknisiId)
                    ->where('sa.assignment_status', '!=', 'dibatalkan');
            });
        }

        $dataLaporan = $query
            ->select(
                'sr.id',
                'sr.request_code',
                'sr.device_category',
                'sr.device_brand',
                'sr.device_model',
                'sr.request_status',
                'sr.submitted_at',
                'pelanggan.name as nama_pelanggan',
                'st.service_name'
            )
            ->selectSub(function ($subquery) {
                $subquery->from('service_assignments as sa')
                    ->join('users as teknisi', 'sa.technician_id', '=', 'teknisi.id')
                    ->whereColumn('sa.service_request_id', 'sr.id')
                    ->where('sa.assignment_status', '!=', 'dibatalkan')
                    ->selectRaw(
                        "GROUP_CONCAT(DISTINCT teknisi.name SEPARATOR ', ')"
                    );
            }, 'nama_teknisi')
            ->orderByDesc('sr.submitted_at')
            ->get();

        $jumlahLaporan = $dataLaporan->count();

        $daftarStatus = $this->daftarStatus();

        $rekapStatus = $dataLaporan
            ->groupBy('request_status')
            ->map(function ($items, $status) use ($daftarStatus) {
                return [
                    'status' => $daftarStatus[$status]
                        ?? ucfirst(str_replace('_', ' ', $status)),
                    'jumlah' => $items->count(),
                ];
            })
            ->values();

        $namaPerangkat = [
            'komputer_desktop' => 'Komputer Desktop',
            'laptop' => 'Laptop',
            'printer' => 'Printer',
        ];

        $rekapPerangkat = $dataLaporan
            ->groupBy('device_category')
            ->map(function ($items, $kategori) use ($namaPerangkat) {
                return [
                    'perangkat' => $namaPerangkat[$kategori]
                        ?? ucfirst(str_replace('_', ' ', $kategori)),
                    'jumlah' => $items->count(),
                ];
            })
            ->values();

        $daftarTeknisi = DB::table('users')
            ->where('level', 'teknisi')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get([
                'id',
                'name',
            ]);

        return view('pemilik.laporan_operasional', [
            'dataLaporan' => $dataLaporan,
            'jumlahLaporan' => $jumlahLaporan,
            'rekapStatus' => $rekapStatus,
            'rekapPerangkat' => $rekapPerangkat,
            'daftarTeknisi' => $daftarTeknisi,
            'tanggalAwal' => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
            'statusServis' => $statusServis,
            'jenisPerangkat' => $jenisPerangkat,
            'teknisiId' => $teknisiId,
            'daftarStatus' => $daftarStatus,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | S5-3-a
    | Melihat Laporan Pembayaran dan Pendapatan
    |--------------------------------------------------------------------------
    */

    public function laporanPembayaran(Request $request)
    {
        $this->periksaAkses();

        $tanggal = $this->filterTanggal($request);

        $tanggalAwal = $tanggal['tanggalAwal'];
        $tanggalAkhir = $tanggal['tanggalAkhir'];

        $request->validate([
            'tanggal_awal' => ['nullable', 'date'],
            'tanggal_akhir' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_awal',
            ],
        ]);

        $query = DB::table('payments as p')
            ->join('invoices as i', 'p.invoice_id', '=', 'i.id')
            ->join('service_requests as sr', 'i.service_request_id', '=', 'sr.id')
            ->join('users as pelanggan', 'sr.customer_id', '=', 'pelanggan.id')
            ->whereDate('p.payment_date', '>=', $tanggalAwal)
            ->whereDate('p.payment_date', '<=', $tanggalAkhir);

        $dataPembayaran = (clone $query)
            ->select(
                'p.id',
                'p.payment_code',
                'p.payment_method',
                'p.amount',
                'p.payment_date',
                'p.payment_status',
                'i.invoice_code',
                'sr.request_code',
                'pelanggan.name as nama_pelanggan'
            )
            ->orderByDesc('p.payment_date')
            ->get()
            ->map(function ($item) {
                $item->tanggal_pembayaran = $item->payment_date;
                $item->nominal = $item->amount;
                $item->status_pembayaran = $item->payment_status;

                return $item;
            });

        $jumlahTransaksi = $dataPembayaran->count();

        $totalPendapatan = (clone $query)
            ->where('p.payment_status', 'terverifikasi')
            ->sum('p.amount');

        $pembayaranMenunggu = (clone $query)
            ->where('p.payment_status', 'menunggu_verifikasi')
            ->count();

        return view('pemilik.laporan_pembayaran', compact(
            'dataPembayaran',
            'jumlahTransaksi',
            'totalPendapatan',
            'pembayaranMenunggu',
            'tanggalAwal',
            'tanggalAkhir'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | S5-4-a
    | Memantau Penugasan Teknisi dan Pengembalian Perangkat
    |--------------------------------------------------------------------------
    */

    public function pemantauanPenugasan()
    {
        $this->periksaAkses();

        $dataPenugasan = DB::table('service_assignments as sa')
            ->join('service_requests as sr', 'sa.service_request_id', '=', 'sr.id')
            ->leftJoin('users as pelanggan', 'sr.customer_id', '=', 'pelanggan.id')
            ->leftJoin('users as teknisi', 'sa.technician_id', '=', 'teknisi.id')
            ->select(
                'sa.*',
                'sr.request_code',
                'pelanggan.name as nama_pelanggan',
                'teknisi.name as nama_teknisi'
            )
            ->orderByDesc('sa.assigned_at')
            ->get();

        $dataPengembalian = DB::table('return_records as rr')
            ->join('service_requests as sr', 'rr.service_request_id', '=', 'sr.id')
            ->select(
                'rr.*',
                'sr.request_code'
            )
            ->orderByDesc('rr.created_at')
            ->get();

        $totalPenugasan = $dataPenugasan->count();

        $penugasanBerjalan = $dataPenugasan
            ->whereIn('assignment_status', [
                'ditugaskan',
                'diterima',
                'berjalan',
            ])
            ->count();

        $pengembalianBelumSelesai = $dataPengembalian
            ->whereIn('return_status', [
                'menunggu',
                'siap_dikembalikan',
                'dalam_pengiriman',
            ])
            ->count();

        return view('pemilik.pemantauan_penugasan', compact(
            'dataPenugasan',
            'dataPengembalian',
            'totalPenugasan',
            'penugasanBerjalan',
            'pengembalianBelumSelesai'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | S5-5-a
    | Melihat Rekapitulasi Pekerjaan Teknisi
    |--------------------------------------------------------------------------
    */

    public function rekapTeknisi(Request $request)
    {
        $this->periksaAkses();

        $tanggal = $this->filterTanggal($request);

        $tanggalAwal = $tanggal['tanggalAwal'];
        $tanggalAkhir = $tanggal['tanggalAkhir'];

        $request->validate([
            'tanggal_awal' => ['nullable', 'date'],
            'tanggal_akhir' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_awal',
            ],
        ]);

        $rekapLog = DB::table('work_logs')
            ->whereDate('work_date', '>=', $tanggalAwal)
            ->whereDate('work_date', '<=', $tanggalAkhir)
            ->select(
                'technician_id',
                DB::raw('COUNT(id) as total_pekerjaan'),
                DB::raw("
                    SUM(
                        CASE
                            WHEN work_status = 'selesai' THEN 1
                            ELSE 0
                        END
                    ) as pekerjaan_selesai
                "),
                DB::raw("
                    SUM(
                        CASE
                            WHEN work_status = 'dalam_pengerjaan' THEN 1
                            ELSE 0
                        END
                    ) as pekerjaan_berjalan
                ")
            )
            ->groupBy('technician_id');

        $rekapTeknisi = DB::table('users as teknisi')
            ->leftJoinSub($rekapLog, 'rekap', function ($join) {
                $join->on('teknisi.id', '=', 'rekap.technician_id');
            })
            ->where('teknisi.level', 'teknisi')
            ->select(
                'teknisi.id',
                'teknisi.name as nama_teknisi',
                DB::raw('COALESCE(rekap.total_pekerjaan, 0) as total_pekerjaan'),
                DB::raw('COALESCE(rekap.pekerjaan_selesai, 0) as pekerjaan_selesai'),
                DB::raw('COALESCE(rekap.pekerjaan_berjalan, 0) as pekerjaan_berjalan')
            )
            ->orderBy('teknisi.name')
            ->get()
            ->map(function ($item) {
                $item->keterangan = $item->pekerjaan_berjalan > 0
                    ? 'Masih memiliki pekerjaan berjalan'
                    : 'Tidak ada pekerjaan berjalan';

                return $item;
            });

        $jumlahTeknisi = $rekapTeknisi->count();

        $totalPekerjaan = $rekapTeknisi->sum('total_pekerjaan');

        $pekerjaanSelesai = $rekapTeknisi->sum('pekerjaan_selesai');

        return view('pemilik.rekap_teknisi', compact(
            'rekapTeknisi',
            'jumlahTeknisi',
            'totalPekerjaan',
            'pekerjaanSelesai',
            'tanggalAwal',
            'tanggalAkhir'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | S5-6-a
    | Mencetak dan Mengunduh Laporan Operasional
    |--------------------------------------------------------------------------
    */

    public function cetakLaporan(Request $request)
    {
        $this->periksaAkses();

        $tanggal = $this->filterTanggal($request);

        $tanggalAwal = $tanggal['tanggalAwal'];
        $tanggalAkhir = $tanggal['tanggalAkhir'];

        $request->validate([
            'tanggal_awal' => ['nullable', 'date'],
            'tanggal_akhir' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_awal',
            ],
        ]);

        $dataLaporan = DB::table('service_requests as sr')
            ->leftJoin('users as pelanggan', 'sr.customer_id', '=', 'pelanggan.id')
            ->leftJoin('service_types as st', 'sr.service_type_id', '=', 'st.id')
            ->whereDate('sr.submitted_at', '>=', $tanggalAwal)
            ->whereDate('sr.submitted_at', '<=', $tanggalAkhir)
            ->select(
                'sr.*',
                'pelanggan.name as nama_pelanggan',
                'st.service_name'
            )
            ->selectSub(function ($subquery) {
                $subquery->from('service_assignments as sa')
                    ->join('users as teknisi', 'sa.technician_id', '=', 'teknisi.id')
                    ->whereColumn('sa.service_request_id', 'sr.id')
                    ->where('sa.assignment_status', '!=', 'dibatalkan')
                    ->selectRaw(
                        "GROUP_CONCAT(DISTINCT teknisi.name SEPARATOR ', ')"
                    );
            }, 'nama_teknisi')
            ->orderByDesc('sr.submitted_at')
            ->get();

        return view('pemilik.cetak_laporan', compact(
            'dataLaporan',
            'tanggalAwal',
            'tanggalAkhir'
        ));
    }
}
