<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use RuntimeException;

class PemeriksaanPermintaanController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | QUERY DASAR PENGAJUAN
    |--------------------------------------------------------------------------
    */

    private function queryPengajuan()
    {
        return DB::table('service_requests')
            ->leftJoin(
                'users',
                'users.id',
                '=',
                'service_requests.customer_id'
            )
            ->select(
                'service_requests.*',
                'users.name as nama_pelanggan'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | S2-1-a: DAFTAR PERMINTAAN SERVIS
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = $this->queryPengajuan();

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where(
                    'service_requests.request_code',
                    'like',
                    "%{$cari}%"
                )
                ->orWhere(
                    'users.name',
                    'like',
                    "%{$cari}%"
                )
                ->orWhere(
                    'service_requests.device_brand',
                    'like',
                    "%{$cari}%"
                )
                ->orWhere(
                    'service_requests.device_model',
                    'like',
                    "%{$cari}%"
                );
            });
        }

        if ($request->filled('status')) {
            $query->where(
                'service_requests.request_status',
                $request->status
            );
        }

        if ($request->filled('tanggal')) {
            $query->whereDate(
                'service_requests.submitted_at',
                $request->tanggal
            );
        }

        $pengajuan = $query
            ->orderByDesc('service_requests.created_at')
            ->paginate(10)
            ->withQueryString();

        return view(
            'pemeriksaan.index',
            compact('pengajuan')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL PENGAJUAN SERVIS (dengan peta read-only jika dijemput)
    |--------------------------------------------------------------------------
    */

    public function detail($id)
    {
        $pengajuan = DB::table('service_requests as sr')
            ->leftJoin('users as u', 'u.id', '=', 'sr.customer_id')
            ->leftJoin('service_types as st', 'st.id', '=', 'sr.service_type_id')
            ->select(
                'sr.*',
                'u.name as nama_pelanggan',
                'u.whatsapp as no_telepon_pelanggan',
                'u.address as alamat_pelanggan',
                'st.service_name as nama_layanan'
            )
            ->where('sr.id', $id)
            ->first();

        abort_if(!$pengajuan, 404, 'Pengajuan tidak ditemukan.');

        $catatan = json_decode($pengajuan->notes ?? '{}', true);
        if (!is_array($catatan)) {
            $catatan = [];
        }

        $pemeriksaan = DB::table('service_request_inspections')
            ->where('service_request_id', $id)
            ->first();

        $pickup = DB::table('pickup_return_schedules')
            ->where('service_request_id', $id)
            ->where('schedule_type', 'penjemputan')
            ->first();

        $riwayatStatus = DB::table('service_request_status_histories')
            ->where('service_request_id', $id)
            ->orderByDesc('changed_at')
            ->get();

        return view('pemeriksaan.detail', compact(
            'pengajuan',
            'catatan',
            'pemeriksaan',
            'pickup',
            'riwayatStatus'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | S2-1-b: FORM PEMERIKSAAN KELENGKAPAN
    |--------------------------------------------------------------------------
    */

    public function formKelengkapan(Request $request)
    {
        $pengajuanList = $this->queryPengajuan()
            ->orderByDesc('service_requests.created_at')
            ->get();

        $pengajuan = null;
        $pemeriksaan = null;
        $catatan = [];
        $pickup = null;

        if ($request->filled('pengajuan_id')) {

            $pengajuan = DB::table('service_requests')
                ->leftJoin(
                    'users',
                    'users.id',
                    '=',
                    'service_requests.customer_id'
                )
                ->leftJoin(
                    'service_types',
                    'service_types.id',
                    '=',
                    'service_requests.service_type_id'
                )
                ->select(
                    'service_requests.*',
                    'users.name as nama_pelanggan',
                    'service_types.service_name'
                )
                ->where(
                    'service_requests.id',
                    $request->pengajuan_id
                )
                ->first();

            abort_if(
                !$pengajuan,
                404,
                'Pengajuan tidak ditemukan.'
            );

            $pemeriksaan = DB::table('service_request_inspections')
                ->where(
                    'service_request_id',
                    $pengajuan->id
                )
                ->first();

            $catatan = json_decode(
                $pengajuan->notes ?? '{}',
                true
            );

            if (!is_array($catatan)) {
                $catatan = [];
            }

            $pickup = DB::table('pickup_return_schedules')
                ->where('service_request_id', $pengajuan->id)
                ->where('schedule_type', 'penjemputan')
                ->first();
        }

        return view(
            'pemeriksaan.kelengkapan',
            compact(
                'pengajuanList',
                'pengajuan',
                'pemeriksaan',
                'catatan',
                'pickup'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | S2-1-b: SIMPAN HASIL PEMERIKSAAN
    |--------------------------------------------------------------------------
    */

    public function storeInspection(Request $request)
    {
        $kolomChecklist = [
            'customer_data_complete',
            'device_data_complete',
            'complaint_data_complete',
            'delivery_data_complete',
            'supporting_document_complete',
        ];

        $normalisasi = [];

        foreach ($kolomChecklist as $kolom) {

            $nilai = $request->input($kolom, 0);

            if (in_array($nilai, ['on', 'yes', 'true'], true)) {
                $nilai = 1;
            } elseif (in_array($nilai, ['off', 'no', 'false'], true)) {
                $nilai = 0;
            }

            $normalisasi[$kolom] = $nilai;
        }

        $request->merge($normalisasi);

        $validated = $request->validate([

            'pengajuan_id' => [
                'required',
                'exists:service_requests,id',
            ],

            'customer_data_complete' => [
                'required',
                'boolean',
            ],

            'device_data_complete' => [
                'required',
                'boolean',
            ],

            'complaint_data_complete' => [
                'required',
                'boolean',
            ],

            'delivery_data_complete' => [
                'required',
                'boolean',
            ],

            'supporting_document_complete' => [
                'required',
                'boolean',
            ],

            'inspection_notes' => [
                'nullable',
                'string',
                'max:2000',
            ],

        ]);

        $id = $validated['pengajuan_id'];

        $customerComplete =
            (int) $validated['customer_data_complete'];

        $deviceComplete =
            (int) $validated['device_data_complete'];

        $complaintComplete =
            (int) $validated['complaint_data_complete'];

        $deliveryComplete =
            (int) $validated['delivery_data_complete'];

        $documentComplete =
            (int) $validated['supporting_document_complete'];

        $lengkap =
            $customerComplete === 1 &&
            $deviceComplete === 1 &&
            $complaintComplete === 1 &&
            $deliveryComplete === 1 &&
            $documentComplete === 1;

        $hasilPemeriksaan = $lengkap
            ? 'lengkap'
            : 'belum_lengkap';

        $data = [

            'admin_id' => Auth::id(),

            'customer_data_complete' => $customerComplete,

            'device_data_complete' => $deviceComplete,

            'complaint_data_complete' => $complaintComplete,

            'delivery_data_complete' => $deliveryComplete,

            'supporting_document_complete' => $documentComplete,

            'inspection_result' => $hasilPemeriksaan,

            'inspection_notes' =>
                $validated['inspection_notes'] ?? null,

            'updated_at' => now(),

        ];

        DB::transaction(function () use ($id, $data) {

            $sudahAda = DB::table('service_request_inspections')
                ->where(
                    'service_request_id',
                    $id
                )
                ->lockForUpdate()
                ->exists();

            if ($sudahAda) {

                DB::table('service_request_inspections')
                    ->where(
                        'service_request_id',
                        $id
                    )
                    ->update($data);

            } else {

                $data['service_request_id'] = $id;

                $data['created_at'] = now();

                DB::table('service_request_inspections')
                    ->insert($data);
            }
        });

        return redirect()
            ->route('pemeriksaan.kelengkapan', [
                'pengajuan_id' => $id,
            ])
            ->with(
                'success',
                $lengkap
                    ? 'Hasil pemeriksaan berhasil disimpan. Data pengajuan lengkap.'
                    : 'Hasil pemeriksaan berhasil disimpan. Data pengajuan belum lengkap.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | S2-1-c: FORM PERUBAHAN STATUS
    |--------------------------------------------------------------------------
    */

    public function formPerubahanStatus(Request $request)
    {
        $pengajuanList = $this->queryPengajuan()
            ->orderByDesc('service_requests.created_at')
            ->get();

        $pengajuan = null;
        $pickup = null;

        if ($request->filled('pengajuan_id')) {

            $pengajuan = $this->queryPengajuan()
                ->where(
                    'service_requests.id',
                    $request->pengajuan_id
                )
                ->first();

            abort_if(
                !$pengajuan,
                404,
                'Pengajuan tidak ditemukan.'
            );

            $pickup = DB::table('pickup_return_schedules')
                ->where('service_request_id', $pengajuan->id)
                ->where('schedule_type', 'penjemputan')
                ->first();
        }

        return view(
            'pemeriksaan.status',
            compact(
                'pengajuanList',
                'pengajuan',
                'pickup'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | S2-1-c: SIMPAN PERUBAHAN STATUS + NOTIFIKASI PELANGGAN
    |--------------------------------------------------------------------------
    */

    public function simpanPerubahanStatus(Request $request)
    {
        $validated = $request->validate([

            'pengajuan_id' => [
                'required',
                'exists:service_requests,id',
            ],

            'status_baru' => [
                'required',
                Rule::in([
                    'menunggu_pemeriksaan',
                    'diterima',
                    'ditolak',
                    'menunggu_penjemputan',
                    'menunggu_penerimaan',
                    'dalam_diagnosis',
                    'menunggu_estimasi',
                    'menunggu_persetujuan',
                    'menunggu_penugasan',
                    'dalam_pengerjaan',
                    'menunggu_pembayaran',
                    'siap_diambil',
                    'selesai',
                    'dibatalkan',
                ]),
            ],

            'catatan' => [
                'nullable',
                'string',
                'max:2000',
            ],

        ]);

        $id = $validated['pengajuan_id'];

        try {

            DB::transaction(function () use ($validated, $id) {

                $pengajuan = DB::table('service_requests')
                    ->where('id', $id)
                    ->lockForUpdate()
                    ->first();

                if (!$pengajuan) {
                    throw new RuntimeException(
                        'Pengajuan tidak ditemukan.'
                    );
                }

                $statusLama = $pengajuan->request_status;

                $pemeriksaan = DB::table(
                    'service_request_inspections'
                )
                    ->where(
                        'service_request_id',
                        $id
                    )
                    ->lockForUpdate()
                    ->first();

                if (!$pemeriksaan) {

                    throw new RuntimeException(
                        'Lakukan pemeriksaan kelengkapan terlebih dahulu.'
                    );
                }

                $customerComplete =
                    (int) $pemeriksaan->customer_data_complete === 1;

                $deviceComplete =
                    (int) $pemeriksaan->device_data_complete === 1;

                $complaintComplete =
                    (int) $pemeriksaan->complaint_data_complete === 1;

                $deliveryComplete =
                    (int) $pemeriksaan->delivery_data_complete === 1;

                $documentComplete =
                    (int) $pemeriksaan->supporting_document_complete === 1;

                $lengkap =
                    $customerComplete &&
                    $deviceComplete &&
                    $complaintComplete &&
                    $deliveryComplete &&
                    $documentComplete;

                $hasilPemeriksaan = $lengkap
                    ? 'lengkap'
                    : 'belum_lengkap';

                DB::table('service_request_inspections')
                    ->where(
                        'service_request_id',
                        $id
                    )
                    ->update([

                        'inspection_result' => $hasilPemeriksaan,

                        'updated_at' => now(),

                    ]);

                if (
                    $validated['status_baru'] === 'diterima'
                    && !$lengkap
                ) {

                    throw new RuntimeException(
                        'Pengajuan belum dapat diterima karena data pemeriksaan belum lengkap. Pastikan kelima checklist bernilai 1.'
                    );
                }

                DB::table('service_requests')
                    ->where('id', $id)
                    ->update([

                        'request_status' =>
                            $validated['status_baru'],

                        'updated_at' => now(),

                    ]);

                if (
                    !Schema::hasTable(
                        'service_request_status_histories'
                    )
                ) {

                    throw new RuntimeException(
                        'Tabel riwayat perubahan status tidak ditemukan.'
                    );
                }

                $historyData = [

                    'service_request_id' => $id,

                    'old_status' => $statusLama,

                    'new_status' =>
                        $validated['status_baru'],

                    'changed_by' => Auth::id(),

                    'description' =>
                        $validated['catatan']
                        ?? 'Status diperbarui oleh Admin.',

                    'changed_at' => now(),

                    'created_at' => now(),

                    'updated_at' => now(),

                ];

                $historyData = array_filter(
                    $historyData,
                    function ($value, $column) {

                        return Schema::hasColumn(
                            'service_request_status_histories',
                            $column
                        );

                    },
                    ARRAY_FILTER_USE_BOTH
                );

                DB::table(
                    'service_request_status_histories'
                )->insert($historyData);

                /*
                |--------------------------------------------------------------
                | 4. BUAT NOTIFIKASI UNTUK PELANGGAN
                |--------------------------------------------------------------
                */

                if ($statusLama !== $validated['status_baru']) {

                    $statusLamaLabel = ucwords(
                        str_replace('_', ' ', (string) $statusLama)
                    );

                    $statusBaruLabel = ucwords(
                        str_replace('_', ' ', $validated['status_baru'])
                    );

                    $judul = 'Perubahan Status Servis';

                    $isi = 'Servis ' . $pengajuan->request_code .
                        ' telah berubah status dari ' .
                        $statusLamaLabel .
                        ' menjadi ' .
                        $statusBaruLabel . '.';

                    if (!empty($validated['catatan'])) {
                        $isi .= ' Keterangan: ' . $validated['catatan'];
                    }

                    $notifData = [
                        'user_id' => $pengajuan->customer_id,
                        'service_request_id' => $id,
                        'title' => $judul,
                        'message' => $isi,
                        'notification_type' => 'status_servis',
                        'target_url' => url('/notifikasi'),
                        'read_at' => null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];

                    if (Schema::hasTable('notifications')) {
                        $notifData = array_filter(
                            $notifData,
                            function ($value, $column) {
                                return Schema::hasColumn(
                                    'notifications',
                                    $column
                                );
                            },
                            ARRAY_FILTER_USE_BOTH
                        );

                        DB::table('notifications')->insert($notifData);
                    }
                }

            });

        } catch (RuntimeException $e) {

            return back()
                ->withInput()
                ->with('error', $e->getMessage());

        }

        return redirect()
            ->route('pemeriksaan.perubahanStatus', [
                'pengajuan_id' => $id,
            ])
            ->with(
                'success',
                'Status pengajuan servis berhasil diperbarui.'
            );
    }
}