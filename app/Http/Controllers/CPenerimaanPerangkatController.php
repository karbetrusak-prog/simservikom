<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CPenerimaanPerangkatController extends Controller
{
    private array $accessoryNames = [
        'Charger / Adaptor',
        'Kabel Power',
        'Baterai',
        'Mouse',
        'Tas / Case',
        'Lainnya',
    ];

    // =====================================================
    // HALAMAN UTAMA PENERIMAAN PERANGKAT
    // =====================================================

    
public function index()
{
    $pengajuan = DB::table('service_requests')
        ->join(
            'service_request_inspections',
            'service_request_inspections.service_request_id',
            '=',
            'service_requests.id'
        )
        ->leftJoin('users', 'users.id', '=', 'service_requests.customer_id')
        ->leftJoin(
            'device_receipts',
            'device_receipts.service_request_id',
            '=',
            'service_requests.id'
        )
        ->select(
            'service_requests.*',
            'users.name as nama_pelanggan',
            'device_receipts.id as receipt_id',
            'device_receipts.acceptance_status'
        )
        // Hanya pengajuan yang sudah diperiksa dan dinyatakan lengkap.
        ->where('service_request_inspections.inspection_result', 'lengkap')
        // Jangan tampilkan pengajuan yang sudah diterima atau ditolak.
        ->where(function ($query) {
            $query->whereNull('device_receipts.id')
                ->orWhere('device_receipts.acceptance_status', 'menunggu');
        })
        ->orderByDesc('service_requests.submitted_at')
        ->first();

    return view('penerimaan-perangkat.index', compact('pengajuan'));
}


    // =====================================================
    // S2-2-a: FORM IDENTITAS DAN KONDISI AWAL
    // =====================================================

    public function identitas($id)
    {
        $pengajuan = $this->getPengajuan($id);

        $receipt = DB::table('device_receipts')
            ->where('service_request_id', $id)
            ->first();

        return view('penerimaan-perangkat.identitas', compact(
            'pengajuan',
            'receipt'
        ));
    }


    // =====================================================
    // S2-2-a: SIMPAN IDENTITAS DAN KONDISI AWAL
    // =====================================================

    public function storeIdentitas(Request $request, $id)
    {
        $this->getPengajuan($id);

        $validated = $request->validate([
            'physical_condition' => 'required|string|max:2000',
            'initial_condition_notes' => 'nullable|string|max:2000',
        ]);

        $receipt = DB::table('device_receipts')
            ->where('service_request_id', $id)
            ->first();

        $data = [
            'received_by' => Auth::id(),
            'physical_condition' => $validated['physical_condition'],
            'initial_condition_notes' =>
                $validated['initial_condition_notes'] ?? null,
            'updated_at' => now(),
        ];

        if ($receipt) {
            DB::table('device_receipts')
                ->where('id', $receipt->id)
                ->update($data);
        } else {
            $data['service_request_id'] = $id;
            $data['acceptance_status'] = 'menunggu';
            $data['created_at'] = now();

            DB::table('device_receipts')->insert($data);
        }

        return redirect()
            ->route('penerimaan-perangkat.kelengkapan', $id)
            ->with('success', 'Identitas dan kondisi awal berhasil disimpan.');
    }


    // =====================================================
    // S2-2-b: FORM KELENGKAPAN DAN AKSESORI
    // =====================================================

    public function kelengkapan($id)
    {
        $pengajuan = $this->getPengajuan($id);

        $receipt = DB::table('device_receipts')
            ->where('service_request_id', $id)
            ->first();

        if (!$receipt) {
            return redirect()
                ->route('penerimaan-perangkat.identitas', $id)
                ->with('error', 'Isi identitas dan kondisi awal terlebih dahulu.');
        }

        $savedAccessories = DB::table('device_accessories')
            ->where('device_receipt_id', $receipt->id)
            ->get()
            ->keyBy('accessory_name');

        $accessoryNames = $this->accessoryNames;

        return view('penerimaan-perangkat.kelengkapan', compact(
            'pengajuan',
            'receipt',
            'savedAccessories',
            'accessoryNames'
        ));
    }


    // =====================================================
    // S2-2-b: SIMPAN KELENGKAPAN DAN AKSESORI
    // =====================================================

    public function storeKelengkapan(Request $request, $id)
    {
        $this->getPengajuan($id);

        $receipt = DB::table('device_receipts')
            ->where('service_request_id', $id)
            ->first();

        if (!$receipt) {
            return redirect()
                ->route('penerimaan-perangkat.identitas', $id)
                ->with('error', 'Isi identitas perangkat terlebih dahulu.');
        }

        $validated = $request->validate([
            'completeness_notes' => 'nullable|string|max:2000',
            'accessories' => 'required|array',
            'accessories.*.is_received' => 'nullable|boolean',
            'accessories.*.condition_notes' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($validated, $receipt) {

            DB::table('device_receipts')
                ->where('id', $receipt->id)
                ->update([
                    'completeness_notes' =>
                        $validated['completeness_notes'] ?? null,
                    'updated_at' => now(),
                ]);

            // Menghapus checklist lama agar tidak terjadi duplikasi.
            DB::table('device_accessories')
                ->where('device_receipt_id', $receipt->id)
                ->delete();

            foreach ($this->accessoryNames as $index => $name) {
                $item = $validated['accessories'][$index] ?? [];

                DB::table('device_accessories')->insert([
                    'device_receipt_id' => $receipt->id,
                    'accessory_name' => $name,
                    'quantity' => 1,
                    'is_received' => !empty($item['is_received']) ? 1 : 0,
                    'condition_notes' => $item['condition_notes'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return redirect()
            ->route('penerimaan-perangkat.status', $id)
            ->with('success', 'Kelengkapan dan aksesori berhasil disimpan.');
    }


    // =====================================================
    // S2-2-c: FORM STATUS PENERIMAAN
    // =====================================================

    public function status($id)
    {
        $pengajuan = $this->getPengajuan($id);

        $receipt = DB::table('device_receipts')
            ->where('service_request_id', $id)
            ->first();

        if (!$receipt) {
            return redirect()
                ->route('penerimaan-perangkat.identitas', $id)
                ->with('error', 'Isi identitas perangkat terlebih dahulu.');
        }

        $accessories = DB::table('device_accessories')
            ->where('device_receipt_id', $receipt->id)
            ->get();

        return view('penerimaan-perangkat.status', compact(
            'pengajuan',
            'receipt',
            'accessories'
        ));
    }


    // =====================================================
    // S2-2-c: SIMPAN STATUS PENERIMAAN
    // =====================================================

    public function storeStatus(Request $request, $id)
    {
        $pengajuan = $this->getPengajuan($id);

        $receipt = DB::table('device_receipts')
            ->where('service_request_id', $id)
            ->first();

        if (!$receipt) {
            return redirect()
                ->route('penerimaan-perangkat.identitas', $id)
                ->with('error', 'Data identitas perangkat belum tersedia.');
        }

        $validated = $request->validate([
            'acceptance_status' => 'required|in:menunggu,diterima,ditolak',
            'received_at' => 'nullable|date',
            'estimated_completion_at' => 'nullable|date',
            'completeness_notes' => 'nullable|string|max:2000',
        ]);

        if (
            $validated['acceptance_status'] === 'diterima' &&
            empty($validated['received_at'])
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'received_at' => 'Tanggal penerimaan wajib diisi jika perangkat diterima.',
                ]);
        }

        $statusLama = $receipt->acceptance_status;

        DB::transaction(function () use (
            $validated,
            $pengajuan,
            $receipt,
            $id,
            $statusLama
        ) {
            // Simpan status penerimaan sesuai ENUM device_receipts.
            DB::table('device_receipts')
                ->where('id', $receipt->id)
                ->update([
                    'received_at' =>
                        $validated['acceptance_status'] === 'diterima'
                            ? $validated['received_at']
                            : null,

                    'estimated_completion_at' =>
                        $validated['estimated_completion_at'] ?? null,

                    'completeness_notes' =>
                        $validated['completeness_notes'] ?? null,

                    'acceptance_status' => $validated['acceptance_status'],
                    'received_by' => Auth::id(),
                    'updated_at' => now(),
                ]);

            // Kirim notifikasi hanya jika status berubah menjadi diterima/ditolak.
            if (
                $statusLama !== $validated['acceptance_status'] &&
                in_array($validated['acceptance_status'], ['diterima', 'ditolak'])
            ) {
                $this->kirimNotifikasi(
                    $pengajuan->customer_id,
                    $id,
                    $validated['acceptance_status']
                );
            }
        });

        return redirect()
            ->route('penerimaan-perangkat.index')
            ->with('success', 'Status penerimaan perangkat berhasil diperbarui.');
    }


    // =====================================================
    // NOTIFIKASI PELANGGAN
    // =====================================================

    private function kirimNotifikasi($userId, $serviceRequestId, $status)
    {
        if (!Schema::hasTable('notifications')) {
            return;
        }

        $diterima = $status === 'diterima';

        $data = [
            'user_id' => $userId,
            'service_request_id' => $serviceRequestId,
            'title' => $diterima
                ? 'Perangkat Berhasil Diterima'
                : 'Penerimaan Perangkat Ditolak',
            'message' => $diterima
                ? 'Perangkat Anda telah diterima oleh Admin. Proses servis akan dilanjutkan.'
                : 'Perangkat Anda belum dapat diterima. Silakan hubungi Admin untuk informasi lebih lanjut.',
            'notification_type' => $diterima ? 'success' : 'warning',
            'target_url' => null,
            'read_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        // Hanya gunakan kolom yang benar-benar tersedia.
        $data = array_filter(
            $data,
            fn ($value, $column) => Schema::hasColumn('notifications', $column),
            ARRAY_FILTER_USE_BOTH
        );

        DB::table('notifications')->insert($data);
    }


    // =====================================================
    // FUNGSI PENGAMBILAN DATA PENGAJUAN
    // =====================================================

    private function getPengajuan($id)
    {
        $pengajuan = DB::table('service_requests')
            ->leftJoin('users', 'users.id', '=', 'service_requests.customer_id')
            ->select(
                'service_requests.*',
                'users.name as nama_pelanggan'
            )
            ->where('service_requests.id', $id)
            ->first();

        abort_if(!$pengajuan, 404);

        return $pengajuan;
    }
}
