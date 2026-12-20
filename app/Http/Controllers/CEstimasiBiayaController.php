<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class CEstimasiBiayaController extends Controller
{
    // Mengambil ID pengguna yang sedang login.
    // Angka 1 merupakan fallback sementara jika Auth belum terbaca.
    private function penggunaId()
    {
        return Auth::id() ?? 1;
    }

    // ==================================================
    // HALAMAN UTAMA ESTIMASI BIAYA
    // ==================================================

    public function index()
    {
        return view('estimasi-biaya.index');
    }

    // ==================================================
    // S4-4-a MEMBUAT ESTIMASI BIAYA SERVIS
    // ==================================================

    public function create(Request $request)
    {
        // Mengambil permintaan yang sudah memiliki:
        // 1. Hasil diagnosis.
        // 2. Penyebab dan tindakan perbaikan.

        $permintaan = DB::table('service_requests')
            ->join(
                'service_diagnoses',
                'service_diagnoses.service_request_id',
                '=',
                'service_requests.id'
            )
            ->join(
                'repair_recommendations',
                'repair_recommendations.service_request_id',
                '=',
                'service_requests.id'
            )
            ->leftJoin(
                'users',
                'users.id',
                '=',
                'service_requests.customer_id'
            )
            ->select(
                'service_requests.id',
                'service_requests.request_code',
                'service_requests.device_category',
                'service_requests.device_brand',
                'service_requests.device_model',
                'service_diagnoses.id as diagnosis_id',
                'service_diagnoses.diagnosis_result',
                'service_diagnoses.damage_type',
                'repair_recommendations.damage_cause',
                'repair_recommendations.recommended_action',
                'users.name as nama_pelanggan'
            )
            ->orderByDesc('service_requests.id')
            ->get();

        $serviceRequestId = $request->query('service_request_id');

        return view('estimasi-biaya.create', compact(
            'permintaan',
            'serviceRequestId'
        ));
    }

    // ==================================================
    // PROSES SIMPAN ESTIMASI
    // ==================================================

    public function store(Request $request)
    {
        $request->validate([
            'service_request_id' => 'required|exists:service_requests,id',
            'diagnosis_id' => 'required|exists:service_diagnoses,id',
            'labor_cost' => 'required|numeric|min:0',
            'other_cost' => 'required|numeric|min:0',
            'estimated_duration' => 'required|string|max:60',

            'item_name' => 'required|array|min:1',
            'item_name.*' => 'required|string|max:180',

            'item_type' => 'required|array',
            'item_type.*' => 'required|in:jasa,komponen,lainnya',

            'quantity' => 'required|array',
            'quantity.*' => 'required|integer|min:1',

            'unit_price' => 'required|array',
            'unit_price.*' => 'required|numeric|min:0',

            'item_notes' => 'nullable|array',
            'item_notes.*' => 'nullable|string|max:255',

            'notes' => 'nullable|string',
        ], [
            'service_request_id.required' => 'Nomor servis wajib dipilih.',
            'service_request_id.exists' => 'Nomor servis tidak ditemukan.',
            'diagnosis_id.required' => 'Diagnosis wajib dipilih.',
            'diagnosis_id.exists' => 'Data diagnosis tidak ditemukan.',
            'labor_cost.required' => 'Biaya jasa wajib diisi.',
            'other_cost.required' => 'Biaya lainnya wajib diisi.',
            'estimated_duration.required' => 'Estimasi waktu pengerjaan wajib diisi.',
            'item_name.required' => 'Minimal satu rincian estimasi harus diisi.',
            'item_name.*.required' => 'Nama rincian tidak boleh kosong.',
            'item_type.*.in' => 'Jenis rincian tidak valid.',
            'quantity.*.min' => 'Jumlah minimal satu.',
            'unit_price.*.numeric' => 'Harga harus berupa angka.',
        ]);

        // Memastikan diagnosis sesuai dengan nomor servis.
        $diagnosis = DB::table('service_diagnoses')
            ->join(
                'repair_recommendations',
                'repair_recommendations.service_request_id',
                '=',
                'service_diagnoses.service_request_id'
            )
            ->where(
                'service_diagnoses.id',
                $request->diagnosis_id
            )
            ->where(
                'service_diagnoses.service_request_id',
                $request->service_request_id
            )
            ->first();

        if (!$diagnosis) {
            return back()
                ->withInput()
                ->withErrors([
                    'diagnosis_id' => 'Diagnosis atau tindakan perbaikan belum tersedia untuk nomor servis ini.',
                ]);
        }

        // Menghitung total rincian.
        $totalItem = 0;

        foreach ($request->item_name as $i => $nama) {
            $totalItem +=
                (int) $request->quantity[$i] *
                (float) $request->unit_price[$i];
        }

        $total = (float) $request->labor_cost
            + (float) $request->other_cost
            + $totalItem;

        $userId = $this->penggunaId();

        DB::transaction(function () use (
            $request,
            $total,
            $userId
        ) {

            // Menghitung nomor revisi estimasi.
            $versi = DB::table('service_estimates')
                ->where(
                    'service_request_id',
                    $request->service_request_id
                )
                ->lockForUpdate()
                ->max('revision_no');

            $revisionNo = ($versi ?? 0) + 1;

            // Menyimpan estimasi biaya.
            $estimateId = DB::table('service_estimates')
                ->insertGetId([
                    'service_request_id' => $request->service_request_id,
                    'diagnosis_id' => $request->diagnosis_id,
                    'revision_no' => $revisionNo,
                    'created_by' => $userId,
                    'labor_cost' => $request->labor_cost,
                    'other_cost' => $request->other_cost,
                    'total_cost' => $total,
                    'estimated_duration' => $request->estimated_duration,
                    'estimate_status' => 'menunggu_persetujuan',
                    'notes' => $request->notes,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

            // Menyimpan rincian estimasi.
            foreach ($request->item_name as $i => $nama) {

                $jumlah = (int) $request->quantity[$i];
                $harga = (float) $request->unit_price[$i];

                DB::table('estimate_items')->insert([
                    'estimate_id' => $estimateId,
                    'item_name' => $nama,
                    'item_type' => $request->item_type[$i],
                    'quantity' => $jumlah,
                    'unit_price' => $harga,
                    'subtotal' => $jumlah * $harga,
                    'notes' => $request->item_notes[$i] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Mengubah status permintaan servis.
            $oldStatus = DB::table('service_requests')
                ->where('id', $request->service_request_id)
                ->value('request_status');

            DB::table('service_requests')
                ->where('id', $request->service_request_id)
                ->update([
                    'request_status' => 'menunggu_persetujuan',
                    'updated_at' => now(),
                ]);

            // Mencatat riwayat perubahan status.
            DB::table('service_request_status_histories')
                ->insert([
                    'service_request_id' => $request->service_request_id,
                    'old_status' => $oldStatus,
                    'new_status' => 'menunggu_persetujuan',
                    'changed_by' => $userId,
                    'description' => 'Estimasi biaya servis dibuat, menunggu pemeriksaan Admin.',
                    'changed_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
        });

        return redirect()
            ->route('estimasi-biaya.kelola')
            ->with('status', [
                'judul' => 'Berhasil!',
                'pesan' => 'Estimasi biaya berhasil disimpan.',
                'icon' => 'success'
            ]);
    }

    // ==================================================
    // S4-4-b MEMERIKSA RINCIAN ESTIMASI BIAYA
    // ==================================================

    public function review()
    {
        $estimasi = DB::table('service_estimates')
            ->join(
                'service_requests',
                'service_requests.id',
                '=',
                'service_estimates.service_request_id'
            )
            ->leftJoin(
                'users',
                'users.id',
                '=',
                'service_requests.customer_id'
            )
            ->select(
                'service_estimates.*',
                'service_requests.request_code',
                'users.name as nama_pelanggan'
            )
            ->orderByDesc('service_estimates.created_at')
            ->get();

        return view('estimasi-biaya.review', compact('estimasi'));
    }

    public function reviewDetail($id)
    {
        $estimasi = DB::table('service_estimates')
            ->join(
                'service_requests',
                'service_requests.id',
                '=',
                'service_estimates.service_request_id'
            )
            ->leftJoin(
                'users',
                'users.id',
                '=',
                'service_requests.customer_id'
            )
            ->leftJoin(
                'service_diagnoses',
                'service_diagnoses.id',
                '=',
                'service_estimates.diagnosis_id'
            )
            ->select(
                'service_estimates.*',
                'service_requests.request_code',
                'service_requests.device_brand',
                'service_requests.device_model',
                'users.name as nama_pelanggan',
                'service_diagnoses.damage_type',
                'service_diagnoses.diagnosis_result'
            )
            ->where('service_estimates.id', $id)
            ->first();

        abort_if(!$estimasi, 404);

        $detail = DB::table('estimate_items')
            ->where('estimate_id', $id)
            ->get();

        $riwayatKeputusan = DB::table('estimate_reviews')
            ->leftJoin(
                'users',
                'users.id',
                '=',
                'estimate_reviews.admin_id'
            )
            ->where('estimate_id', $id)
            ->select(
                'estimate_reviews.*',
                'users.name as nama_admin'
            )
            ->orderByDesc('estimate_reviews.id')
            ->get();

        return view('estimasi-biaya.review-detail', compact(
            'estimasi',
            'detail',
            'riwayatKeputusan'
        ));
    }

    public function decision(Request $request, $id)
    {
        $request->validate([
            'decision' => 'required|in:disetujui,ditolak',
            'review_notes' => 'nullable|string|max:2000',
        ]);

        if (
            $request->decision === 'ditolak' &&
            trim($request->review_notes ?? '') === ''
        ) {
            return back()->withInput()->withErrors([
                'review_notes' => 'Catatan wajib diisi jika estimasi ditolak.',
            ]);
        }

        $userId = $this->penggunaId();

        DB::transaction(function () use (
            $request,
            $id,
            $userId
        ) {

            $estimasi = DB::table('service_estimates')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            abort_if(!$estimasi, 404);

            if ($estimasi->estimate_status !== 'menunggu_persetujuan') {
                abort(422, 'Estimasi ini tidak sedang menunggu pemeriksaan Admin.');
            }

            DB::table('service_estimates')
                ->where('id', $id)
                ->update([
                    'estimate_status' => $request->decision,
                    'updated_at' => now(),
                ]);

            DB::table('estimate_reviews')->insert([
                'estimate_id' => $id,
                'admin_id' => $userId,
                'decision' => $request->decision,
                'review_notes' => $request->review_notes,
                'decided_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()
            ->route('estimasi-biaya.review')
            ->with('status', [
                'judul' => 'Berhasil!',
                'pesan' => 'Keputusan pemeriksaan estimasi berhasil disimpan.',
                'icon' => 'success'
            ]);
    }

    // ==================================================
    // S2-3-a MENYAMPAIKAN ESTIMASI KEPADA PELANGGAN
    // ==================================================

    public function delivery()
    {
        $estimasi = DB::table('service_estimates')
            ->join(
                'service_requests',
                'service_requests.id',
                '=',
                'service_estimates.service_request_id'
            )
            ->leftJoin(
                'users',
                'users.id',
                '=',
                'service_requests.customer_id'
            )
            ->where(
                'service_estimates.estimate_status',
                'disetujui'
            )
            ->whereNull('service_estimates.sent_at')
            ->select(
                'service_estimates.*',
                'service_requests.request_code',
                'users.name as nama_pelanggan'
            )
            ->orderByDesc('service_estimates.created_at')
            ->get();

        return view('estimasi-biaya.delivery', compact('estimasi'));
    }

    public function deliveryForm($id)
    {
        $estimasi = DB::table('service_estimates')
            ->join(
                'service_requests',
                'service_requests.id',
                '=',
                'service_estimates.service_request_id'
            )
            ->leftJoin(
                'users',
                'users.id',
                '=',
                'service_requests.customer_id'
            )
            ->where('service_estimates.id', $id)
            ->select(
                'service_estimates.*',
                'service_requests.request_code',
                'service_requests.customer_id',
                'users.name as nama_pelanggan',
                'users.email'
            )
            ->first();

        abort_if(!$estimasi, 404);

        if (
            $estimasi->estimate_status !== 'disetujui' ||
            $estimasi->sent_at !== null
        ) {
            return redirect()
                ->route('estimasi-biaya.delivery')
                ->withErrors([
                    'estimasi' => 'Estimasi belum disetujui atau sudah disampaikan.',
                ]);
        }

        $detail = DB::table('estimate_items')
            ->where('estimate_id', $id)
            ->get();

        return view('estimasi-biaya.delivery-form', compact(
            'estimasi',
            'detail'
        ));
    }

    public function send(Request $request, $id)
    {
        $request->validate([
            'delivery_method' => 'required|in:notifikasi,email',
            'additional_message' => 'nullable|string|max:2000',
        ]);

        $estimasi = DB::table('service_estimates')
            ->join(
                'service_requests',
                'service_requests.id',
                '=',
                'service_estimates.service_request_id'
            )
            ->leftJoin(
                'users',
                'users.id',
                '=',
                'service_requests.customer_id'
            )
            ->where('service_estimates.id', $id)
            ->select(
                'service_estimates.*',
                'service_requests.request_code',
                'service_requests.customer_id',
                'users.name as nama_pelanggan',
                'users.email'
            )
            ->first();

        abort_if(!$estimasi, 404);

        if (
            $estimasi->estimate_status !== 'disetujui' ||
            $estimasi->sent_at !== null
        ) {
            return back()->withErrors([
                'estimasi' => 'Estimasi tidak dapat dikirim. Periksa status persetujuannya.',
            ]);
        }

        $pesan = 'Estimasi biaya servis nomor ' .
            $estimasi->request_code .
            ' sebesar Rp ' .
            number_format($estimasi->total_cost, 0, ',', '.') .
            ' telah tersedia. ' .
            ($request->additional_message ?? '');

        if ($request->delivery_method === 'email') {

            if (!$estimasi->email) {
                return back()->withInput()->withErrors([
                    'delivery_method' => 'Pelanggan belum memiliki alamat email.',
                ]);
            }

            try {
                Mail::raw($pesan, function ($message) use ($estimasi) {
                    $message->to($estimasi->email)
                        ->subject(
                            'Estimasi Biaya Servis ' .
                            $estimasi->request_code
                        );
                });
            } catch (\Throwable $e) {
                return back()->withInput()->withErrors([
                    'delivery_method' => 'Email gagal dikirim. Periksa konfigurasi MAIL pada .env.',
                ]);
            }
        }

        $userId = $this->penggunaId();

        DB::transaction(function () use (
            $request,
            $estimasi,
            $pesan,
            $id,
            $userId
        ) {

            if ($request->delivery_method === 'notifikasi') {
                DB::table('notifications')->insert([
                    'user_id' => $estimasi->customer_id,
                    'service_request_id' => $estimasi->service_request_id,
                    'title' => 'Estimasi Biaya Servis',
                    'message' => $pesan,
                    'notification_type' => 'estimasi',
                    'target_url' => '/estimasi-biaya',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('estimate_deliveries')->insert([
                'estimate_id' => $id,
                'customer_id' => $estimasi->customer_id,
                'delivery_method' => $request->delivery_method,
                'delivery_status' => 'berhasil',
                'additional_message' => $request->additional_message,
                'sent_by' => $userId,
                'sent_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('service_estimates')
                ->where('id', $id)
                ->update([
                    'sent_at' => now(),
                    'updated_at' => now(),
                ]);

            // Membuat data persetujuan pelanggan.
            $approvalAda = DB::table('estimate_approvals')
                ->where('estimate_id', $id)
                ->exists();

            if (!$approvalAda) {
                DB::table('estimate_approvals')->insert([
                    'estimate_id' => $id,
                    'customer_id' => $estimasi->customer_id,
                    'approval_status' => 'menunggu',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return redirect()
            ->route('estimasi-biaya.delivery')
            ->with('status', [
                'judul' => 'Berhasil!',
                'pesan' => 'Estimasi biaya berhasil disampaikan kepada pelanggan.',
                'icon' => 'success'
            ]);
    }

    // ==================================================
    // S1-4-a MENGELOLA ESTIMASI DAN RIWAYAT REVISI
    // ==================================================

    public function manage()
    {
        $estimasi = DB::table('service_estimates')
            ->join(
                'service_requests',
                'service_requests.id',
                '=',
                'service_estimates.service_request_id'
            )
            ->leftJoin(
                'users',
                'users.id',
                '=',
                'service_estimates.created_by'
            )
            ->select(
                'service_estimates.*',
                'service_requests.request_code',
                'users.name as nama_pembuat'
            )
            ->orderByDesc('service_estimates.created_at')
            ->get();

        return view('estimasi-biaya.manage', compact('estimasi'));
    }

    public function history($serviceRequestId)
    {
        $permintaan = DB::table('service_requests')
            ->where('id', $serviceRequestId)
            ->first();

        abort_if(!$permintaan, 404);

        $estimasi = DB::table('service_estimates')
            ->leftJoin(
                'users',
                'users.id',
                '=',
                'service_estimates.created_by'
            )
            ->where(
                'service_estimates.service_request_id',
                $serviceRequestId
            )
            ->select(
                'service_estimates.*',
                'users.name as nama_pembuat'
            )
            ->orderByDesc('revision_no')
            ->get();

        return view('estimasi-biaya.history', compact(
            'permintaan',
            'estimasi'
        ));
    }
}
