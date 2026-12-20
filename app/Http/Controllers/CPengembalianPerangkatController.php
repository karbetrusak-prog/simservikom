<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class CPengembalianPerangkatController extends Controller
{
    private function pelanggan()
    {
        abort_unless(
            Auth::check() && Auth::user()->level === 'pelanggan',
            403,
            'Khusus pelanggan.'
        );
    }

    private function admin()
    {
        abort_unless(
            Auth::check() && Auth::user()->level === 'admin',
            403,
            'Khusus admin.'
        );
    }

    private function queryServisSelesai()
    {
        return DB::table('service_requests as sr')
            ->join('users as u', 'u.id', '=', 'sr.customer_id')
            ->leftJoin('pickup_return_schedules as prs', function ($join) {
                $join->on('prs.service_request_id', '=', 'sr.id')
                    ->where('prs.schedule_type', '=', 'pengembalian');
            })
            ->select(
                'sr.id as service_request_id',
                'sr.request_code',
                'sr.customer_id',
                'sr.device_category',
                'sr.device_brand',
                'sr.device_model',
                'sr.request_status',
                'u.name as customer_name',
                'u.whatsapp as customer_phone',
                'u.address as customer_address',
                'prs.id as schedule_id',
                'prs.method',
                'prs.recipient_name',
                'prs.contact_number',
                'prs.address as return_address',
                'prs.courier_name',
                'prs.courier_service',
                'prs.courier_fee',
                'prs.schedule_status',
                'prs.customer_approved_fee',
                'prs.notes as schedule_notes',
                'prs.scheduled_at',
                'prs.created_at as schedule_created_at'
            )
            ->whereIn('sr.request_status', ['selesai', 'siap_diambil']);
    }

    // S1-6-a: Pelanggan memilih metode pengembalian
    public function indexPelanggan()
    {
        $this->pelanggan();

        $servis = $this->queryServisSelesai()
            ->where('sr.customer_id', Auth::id())
            ->orderByDesc('sr.updated_at')
            ->get();

        return view(
            'pengembalian_perangkat.pilih_metode',
            compact('servis')
        );
    }

    public function simpanMetode(Request $request, $serviceRequestId)
    {
        $this->pelanggan();

        $data = $request->validate([
            'metode_pengembalian' => [
                'required',
                Rule::in(['di_toko', 'kurir_eksternal'])
            ],
            'alamat_tujuan' => [
                'required_if:metode_pengembalian,kurir_eksternal',
                'nullable',
                'string',
                'max:2000'
            ],
            'nama_penerima' => ['nullable', 'string', 'max:120'],
            'nomor_telepon' => ['nullable', 'string', 'max:25'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ], [
            'metode_pengembalian.required' =>
                'Metode pengembalian belum dipilih.',
            'alamat_tujuan.required_if' =>
                'Alamat tujuan pengiriman belum diisi.',
        ]);

        try {
            $servis = DB::table('service_requests')
                ->where('id', $serviceRequestId)
                ->where('customer_id', Auth::id())
                ->whereIn('request_status', ['selesai', 'siap_diambil'])
                ->first();

            if (!$servis) {
                return back()->with(
                    'error',
                    'Data servis tidak ditemukan atau perangkat belum selesai diservis.'
                );
            }

            DB::transaction(function () use ($data, $servis) {
                $existing = DB::table('pickup_return_schedules')
                    ->where('service_request_id', $servis->id)
                    ->where('schedule_type', 'pengembalian')
                    ->first();

                $payload = [
                    'service_request_id' => $servis->id,
                    'schedule_type' => 'pengembalian',
                    'method' => $data['metode_pengembalian'],
                    'recipient_name' =>
                        $data['nama_penerima'] ?: Auth::user()->name,
                    'contact_number' =>
                        $data['nomor_telepon'] ?: Auth::user()->whatsapp,
                    'address' =>
                        $data['metode_pengembalian'] === 'kurir_eksternal'
                            ? $data['alamat_tujuan']
                            : Auth::user()->address,
                    'courier_name' => null,
                    'courier_service' => null,
                    'courier_fee' => 0,
                    'schedule_status' => 'menunggu',
                    'customer_approved_fee' => null,
                    'notes' => $data['catatan'] ?? null,
                    'created_by' => Auth::id(),
                    'updated_at' => now(),
                ];

                if ($existing) {
                    if (
                        $existing->customer_approved_fee !== null ||
                        $existing->schedule_status === 'dalam_proses'
                    ) {
                        throw new \RuntimeException(
                            'Pilihan metode sudah diproses admin dan tidak dapat diubah.'
                        );
                    }

                    DB::table('pickup_return_schedules')
                        ->where('id', $existing->id)
                        ->update($payload);
                } else {
                    $payload['created_at'] = now();

                    DB::table('pickup_return_schedules')
                        ->insert($payload);
                }
            });

            return redirect()
                ->route('pengembalian.pelanggan')
                ->with(
                    'success',
                    'Metode pengembalian berhasil disimpan.'
                );

        } catch (\Throwable $e) {
            Log::error(
                'Simpan metode pengembalian gagal: ' . $e->getMessage()
            );

            return back()
                ->withInput()
                ->with(
                    'error',
                    $e instanceof \RuntimeException
                        ? $e->getMessage()
                        : 'Gagal menyimpan metode pengembalian. Silakan coba lagi.'
                );
        }
    }

    // S2-5-b: Admin mengelola biaya dan status pengembalian
    public function indexAdmin(Request $request)
    {
        $this->admin();

        $query = DB::table('pickup_return_schedules as prs')
            ->join(
                'service_requests as sr',
                'sr.id',
                '=',
                'prs.service_request_id'
            )
            ->join('users as u', 'u.id', '=', 'sr.customer_id')
            ->where('prs.schedule_type', 'pengembalian')
            ->select(
                'prs.*',
                'sr.request_code',
                'sr.device_category',
                'sr.device_brand',
                'sr.device_model',
                'sr.request_status',
                'u.name as customer_name',
                'u.whatsapp as customer_phone'
            )
            ->orderByDesc('prs.updated_at');

        if ($request->filled('search')) {
            $term = $request->search;

            $query->where(function ($q) use ($term) {
                $q->where('sr.request_code', 'like', "%{$term}%")
                    ->orWhere('u.name', 'like', "%{$term}%")
                    ->orWhere(
                        'prs.recipient_name',
                        'like',
                        "%{$term}%"
                    );
            });
        }

        if ($request->filled('status')) {
            $query->where(
                'prs.schedule_status',
                $request->status
            );
        }

        $pengembalian = $query
            ->paginate(10)
            ->withQueryString();

        return view(
            'pengembalian_perangkat.admin_index',
            compact('pengembalian')
        );
    }

    public function detailAdmin($id)
    {
        $this->admin();

        $data = $this->detailQuery($id)->firstOrFail();

        return view(
            'pengembalian_perangkat.detail',
            compact('data')
        );
    }

    public function simpanPengelolaan(Request $request, $id)
    {
        $this->admin();

        $data = $request->validate([
            'courier_name' => ['nullable', 'string', 'max:100'],
            'courier_service' => ['nullable', 'string', 'max:100'],
            'courier_fee' => [
                'required',
                'numeric',
                'min:0',
                'max:999999999999'
            ],
            'schedule_status' => [
                'required',
                Rule::in([
                    'menunggu',
                    'dikonfirmasi',
                    'dalam_proses',
                    'berhasil',
                    'gagal',
                    'dibatalkan'
                ])
            ],
            'catatan_admin' => ['nullable', 'string', 'max:2000'],
        ]);

        try {
            $schedule = DB::table('pickup_return_schedules')
                ->where('id', $id)
                ->where('schedule_type', 'pengembalian')
                ->first();

            if (!$schedule) {
                return back()->with(
                    'error',
                    'Data pengembalian tidak ditemukan.'
                );
            }

            if ($schedule->method === 'di_toko') {
                $data['courier_fee'] = 0;
                $data['courier_name'] = null;
                $data['courier_service'] = null;
            }

            if (
                $schedule->method === 'kurir_eksternal' &&
                $data['schedule_status'] === 'dikonfirmasi' &&
                $schedule->customer_approved_fee !== 1
            ) {
                $newStatus = 'dikonfirmasi';
            } else {
                $newStatus = $data['schedule_status'];
            }

            DB::transaction(function () use (
                $schedule,
                $data,
                $newStatus
            ) {
                DB::table('pickup_return_schedules')
                    ->where('id', $schedule->id)
                    ->update([
                        'courier_name' =>
                            $data['courier_name'] ?? null,
                        'courier_service' =>
                            $data['courier_service'] ?? null,
                        'courier_fee' => $data['courier_fee'],
                        'schedule_status' => $newStatus,
                        'notes' =>
                            $data['catatan_admin'] ?? $schedule->notes,
                        'assigned_staff_id' => Auth::id(),
                        'updated_at' => now(),
                    ]);

                if ($newStatus === 'berhasil') {
                    DB::table('return_records')->updateOrInsert(
                        [
                            'service_request_id' =>
                                $schedule->service_request_id
                        ],
                        [
                            'return_schedule_id' => $schedule->id,
                            'handled_by' => Auth::id(),
                            'return_method' =>
                                $schedule->method === 'kurir_eksternal'
                                    ? 'kurir_eksternal'
                                    : 'diambil_di_toko',
                            'recipient_name' =>
                                $schedule->recipient_name,
                            'recipient_phone' =>
                                $schedule->contact_number,
                            'return_condition' =>
                                'Pengembalian perangkat diproses oleh admin.',
                            'returned_at' => now(),
                            'return_status' => 'diserahkan',
                            'handover_notes' =>
                                $data['catatan_admin'] ?? null,
                            'updated_at' => now(),
                            'created_at' => now(),
                        ]
                    );
                }
            });

            return redirect()
                ->route('pengembalian.admin.detail', $id)
                ->with(
                    'success',
                    'Biaya dan status pengembalian berhasil diperbarui.'
                );

        } catch (\Throwable $e) {
            Log::error(
                'Pengelolaan pengembalian gagal: ' . $e->getMessage()
            );

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Gagal menyimpan perubahan. Periksa data dan coba kembali.'
                );
        }
    }

    // Pelanggan menyetujui atau menolak biaya kurir
    public function keputusanBiaya(Request $request, $id)
    {
        $this->pelanggan();

        $data = $request->validate([
            'keputusan' => [
                'required',
                Rule::in(['setuju', 'tolak'])
            ],
        ]);

        try {
            $schedule = DB::table('pickup_return_schedules as prs')
                ->join(
                    'service_requests as sr',
                    'sr.id',
                    '=',
                    'prs.service_request_id'
                )
                ->where('prs.id', $id)
                ->where('prs.schedule_type', 'pengembalian')
                ->where('sr.customer_id', Auth::id())
                ->select('prs.*')
                ->first();

            if (!$schedule) {
                return back()->with(
                    'error',
                    'Data pengembalian tidak ditemukan.'
                );
            }

            if ($schedule->schedule_status !== 'dikonfirmasi') {
                return back()->with(
                    'error',
                    'Biaya belum diajukan admin untuk persetujuan.'
                );
            }

            DB::table('pickup_return_schedules')
                ->where('id', $id)
                ->update([
                    'customer_approved_fee' =>
                        $data['keputusan'] === 'setuju' ? 1 : 0,
                    'schedule_status' =>
                        $data['keputusan'] === 'setuju'
                            ? 'dikonfirmasi'
                            : 'dibatalkan',
                    'updated_at' => now(),
                ]);

            return back()->with(
                'success',
                $data['keputusan'] === 'setuju'
                    ? 'Persetujuan biaya berhasil dikirim.'
                    : 'Penolakan biaya berhasil dikirim. Proses pengembalian ditunda.'
            );

        } catch (\Throwable $e) {
            Log::error(
                'Keputusan biaya pengembalian gagal: ' . $e->getMessage()
            );

            return back()->with(
                'error',
                'Keputusan biaya gagal disimpan.'
            );
        }
    }

    public function detailPelanggan($id)
    {
        $this->pelanggan();

        $data = $this->detailQuery($id)
            ->where('sr.customer_id', Auth::id())
            ->firstOrFail();

        return view(
            'pengembalian_perangkat.detail',
            compact('data')
        );
    }

    public function riwayatPelanggan(Request $request)
    {
        $this->pelanggan();

        $query = DB::table('pickup_return_schedules as prs')
            ->join(
                'service_requests as sr',
                'sr.id',
                '=',
                'prs.service_request_id'
            )
            ->join('users as u', 'u.id', '=', 'sr.customer_id')
            ->where('prs.schedule_type', 'pengembalian')
            ->where('sr.customer_id', Auth::id())
            ->select(
                'prs.*',
                'sr.request_code',
                'sr.device_category',
                'sr.device_brand',
                'sr.device_model',
                'u.name as customer_name'
            )
            ->orderByDesc('prs.updated_at');

        if ($request->filled('search')) {
            $term = $request->search;

            $query->where(
                'sr.request_code',
                'like',
                "%{$term}%"
            );
        }

        $pengembalian = $query
            ->paginate(10)
            ->withQueryString();

        return view(
            'pengembalian_perangkat.riwayat',
            compact('pengembalian')
        );
    }

    private function detailQuery($id)
    {
        return DB::table('pickup_return_schedules as prs')
            ->join(
                'service_requests as sr',
                'sr.id',
                '=',
                'prs.service_request_id'
            )
            ->join('users as u', 'u.id', '=', 'sr.customer_id')
            ->where('prs.id', $id)
            ->where('prs.schedule_type', 'pengembalian')
            ->select(
                'prs.*',
                'sr.request_code',
                'sr.device_category',
                'sr.device_brand',
                'sr.device_model',
                'sr.request_status',
                'sr.customer_id',
                'u.name as customer_name',
                'u.whatsapp as customer_phone',
                'u.address as customer_address'
            );
    }
}