<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class CPengembalianPerangkatController extends Controller
{
    private function pelanggan()
    {
        abort_unless(Auth::check() && Auth::user()->level === 'pelanggan', 403, 'Khusus pelanggan.');
    }

    private function admin()
    {
        abort_unless(Auth::check() && Auth::user()->level === 'admin', 403, 'Khusus admin.');
    }

    private function queryServisSelesai()
    {
        return DB::table('service_requests as sr')
            ->join('users as u', 'u.id', '=', 'sr.customer_id')
            ->leftJoin('pickup_return_schedules as prs', function ($join) {
                $join->on('prs.service_request_id', '=', 'sr.id')
                    ->where('prs.schedule_type', '=', 'pengembalian');
            })
            ->leftJoin('invoices as inv', 'inv.service_request_id', '=', 'sr.id')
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
                'prs.id as id',
                'prs.method',
                'prs.recipient_name',
                'prs.contact_number',
                'prs.address as return_address',
                'prs.latitude',
                'prs.longitude',
                'prs.patokan',
                'prs.kelurahan',
                'prs.kecamatan',
                'prs.kota',
                'prs.provinsi',
                'prs.kode_pos',
                'prs.courier_name',
                'prs.courier_service',
                'prs.courier_fee',
                'prs.schedule_status',
                'prs.customer_approved_fee',
                'prs.payment_method_kurir',
                'prs.bukti_pembayaran_kurir',
                'prs.paid_at_kurir',
                'prs.admin_verified_kurir',
                'prs.admin_verified_at',
                'prs.notes as schedule_notes',
                'prs.scheduled_at',
                'prs.created_at as schedule_created_at',
                'inv.invoice_status',
                'inv.total_amount as invoice_total'
            )
            ->whereIn('sr.request_status', ['selesai', 'siap_diambil']);
    }

    public function indexPelanggan()
    {
        $this->pelanggan();

        $servis = $this->queryServisSelesai()
            ->where('sr.customer_id', Auth::id())
            ->orderByDesc('sr.updated_at')
            ->get();

        return view('pengembalian_perangkat.pilih_metode', [
            'servis' => $servis,
        ]);
    }

    public function detailPelanggan($id)
    {
        $this->pelanggan();

        // $id = service_request_id (sr.id)
        $data = $this->queryServisSelesai()
            ->where('sr.customer_id', Auth::id())
            ->where('sr.id', $id)
            ->firstOrFail();

        return view('pengembalian_perangkat.detail_pelanggan', compact('data'));
    }

    public function simpanMetode(Request $request, $serviceRequestId)
    {
        $this->pelanggan();

        $data = $request->validate([
            'metode_pengembalian' => ['required', Rule::in(['di_toko', 'kurir_eksternal'])],
            'alamat_tujuan' => ['required_if:metode_pengembalian,kurir_eksternal', 'nullable', 'string', 'max:2000'],
            'latitude' => ['required_if:metode_pengembalian,kurir_eksternal', 'nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['required_if:metode_pengembalian,kurir_eksternal', 'nullable', 'numeric', 'between:-180,180'],
            'patokan' => ['nullable', 'string', 'max:2000'],
            'kelurahan' => ['nullable', 'string', 'max:100'],
            'kecamatan' => ['nullable', 'string', 'max:100'],
            'kota' => ['nullable', 'string', 'max:100'],
            'provinsi' => ['nullable', 'string', 'max:100'],
            'kode_pos' => ['nullable', 'string', 'max:10'],
            'nama_penerima' => ['nullable', 'string', 'max:120'],
            'nomor_telepon' => ['nullable', 'string', 'max:25'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ], [
            'metode_pengembalian.required' => 'Metode pengembalian belum dipilih.',
            'alamat_tujuan.required_if' => 'Alamat tujuan pengiriman belum diisi.',
            'latitude.required_if' => 'Silakan pilih titik lokasi pada peta terlebih dahulu.',
            'longitude.required_if' => 'Silakan pilih titik lokasi pada peta terlebih dahulu.',
        ]);

        try {
            $servis = DB::table('service_requests')
                ->where('id', $serviceRequestId)
                ->where('customer_id', Auth::id())
                ->first();

            if (!$servis) {
                return back()->with('error', 'Data servis tidak ditemukan.');
            }

            if ($data['metode_pengembalian'] === 'kurir_eksternal') {
                $invoice = DB::table('invoices')
                    ->where('service_request_id', $servis->id)
                    ->orderByDesc('id')
                    ->first();

                if (!$invoice || $invoice->invoice_status !== 'lunas') {
                    return back()->withInput()->with(
                        'error',
                        'Tagihan servis belum lunas. Silakan selesaikan pembayaran terlebih dahulu.'
                    );
                }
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
                    'recipient_name' => $data['nama_penerima'] ?: Auth::user()->name,
                    'contact_number' => $data['nomor_telepon'] ?: Auth::user()->whatsapp,
                    'address' => $data['metode_pengembalian'] === 'kurir_eksternal' ? $data['alamat_tujuan'] : Auth::user()->address,
                    'latitude' => $data['metode_pengembalian'] === 'kurir_eksternal' ? ($data['latitude'] ?? null) : null,
                    'longitude' => $data['metode_pengembalian'] === 'kurir_eksternal' ? ($data['longitude'] ?? null) : null,
                    'patokan' => $data['metode_pengembalian'] === 'kurir_eksternal' ? ($data['patokan'] ?? null) : null,
                    'kelurahan' => $data['metode_pengembalian'] === 'kurir_eksternal' ? ($data['kelurahan'] ?? null) : null,
                    'kecamatan' => $data['metode_pengembalian'] === 'kurir_eksternal' ? ($data['kecamatan'] ?? null) : null,
                    'kota' => $data['metode_pengembalian'] === 'kurir_eksternal' ? ($data['kota'] ?? null) : null,
                    'provinsi' => $data['metode_pengembalian'] === 'kurir_eksternal' ? ($data['provinsi'] ?? null) : null,
                    'kode_pos' => $data['metode_pengembalian'] === 'kurir_eksternal' ? ($data['kode_pos'] ?? null) : null,
                    'courier_name' => null,
                    'courier_service' => null,
                    'courier_fee' => 0,
                    'schedule_status' => 'menunggu',
                    'customer_approved_fee' => null,
                    'payment_method_kurir' => null,
                    'bukti_pembayaran_kurir' => null,
                    'paid_at_kurir' => null,
                    'admin_verified_kurir' => 0,
                    'admin_verified_at' => null,
                    'notes' => $data['catatan'] ?? null,
                    'created_by' => Auth::id(),
                    'updated_at' => now(),
                ];

                if ($existing) {
                    $bolehUbah = ($existing->customer_approved_fee === null
                            && in_array($existing->schedule_status, ['menunggu', 'dikonfirmasi']))
                        || in_array($existing->schedule_status, ['dibatalkan', 'gagal'])
                        || (int) $existing->customer_approved_fee === 0;

                    if (!$bolehUbah) {
                        throw new \RuntimeException('Pilihan metode sudah diproses admin dan tidak dapat diubah.');
                    }

                    DB::table('pickup_return_schedules')
                        ->where('id', $existing->id)
                        ->update($payload);
                } else {
                    $payload['created_at'] = now();
                    DB::table('pickup_return_schedules')->insert($payload);
                }
            });

            return redirect()->route('pengembalian.pelanggan.detail', $serviceRequestId)
                ->with('success', 'Metode pengembalian berhasil disimpan.');
        } catch (\Throwable $e) {
            Log::error('Simpan metode pengembalian gagal: ' . $e->getMessage());
            return back()->withInput()->with('error', $e instanceof \RuntimeException ? $e->getMessage() : 'Gagal menyimpan metode pengembalian. Silakan coba lagi.');
        }
    }

    public function indexAdmin(Request $request)
    {
        $this->admin();

        $query = DB::table('pickup_return_schedules as prs')
            ->leftJoin('service_requests as sr', 'sr.id', '=', 'prs.service_request_id')
            ->leftJoin('users as u', 'u.id', '=', 'sr.customer_id')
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
                    ->orWhere('prs.recipient_name', 'like', "%{$term}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('prs.schedule_status', $request->status);
        }

        $pengembalian = $query->paginate(10)->withQueryString();

        return view('pengembalian_perangkat.admin_index', compact('pengembalian'));
    }

    public function detailAdmin($id)
    {
        $this->admin();
        $data = $this->detailQuery($id)->firstOrFail();
        return view('pengembalian_perangkat.detail', compact('data'));
    }

    public function simpanPengelolaan(Request $request, $id)
    {
        $this->admin();

        $data = $request->validate([
            'courier_name' => ['nullable', 'string', 'max:100'],
            'courier_service' => ['nullable', 'string', 'max:100'],
            'courier_fee' => ['required', 'numeric', 'min:0', 'max:999999999999'],
            'schedule_status' => ['required', Rule::in(['menunggu', 'dikonfirmasi', 'dalam_proses', 'berhasil', 'gagal', 'dibatalkan'])],
            'catatan_admin' => ['nullable', 'string', 'max:2000'],
        ]);

        try {
            $schedule = DB::table('pickup_return_schedules')
                ->where('id', $id)
                ->where('schedule_type', 'pengembalian')
                ->first();

            if (!$schedule) {
                return back()->with('error', 'Data pengembalian tidak ditemukan.');
            }

            $fee = (int) $data['courier_fee'];

            if ($schedule->method === 'di_toko') {
                $fee = 0;
                $data['courier_name'] = null;
                $data['courier_service'] = null;
            }

            $resetVerifikasi = false;
            $resetApproval = false;

            if ($schedule->method === 'kurir_eksternal' && (int) $schedule->courier_fee !== $fee) {
                if ((int) $schedule->admin_verified_kurir === 1) {
                    $resetVerifikasi = true;
                }
                if ((int) $schedule->customer_approved_fee === 1) {
                    $resetApproval = true;
                }
            }

            if ($resetVerifikasi) {
                $schedule->admin_verified_kurir = 0;
                $schedule->admin_verified_at = null;
            }
            if ($resetApproval) {
                $schedule->customer_approved_fee = null;
                $schedule->bukti_pembayaran_kurir = null;
                $schedule->payment_method_kurir = null;
                $schedule->paid_at_kurir = null;
            }

            if ($schedule->method === 'kurir_eksternal') {
                if ($schedule->customer_approved_fee === null && $fee > 0) {
                    $newStatus = 'dikonfirmasi';
                } elseif (in_array($data['schedule_status'], ['dalam_proses', 'berhasil'])) {
                    if ((int) $schedule->customer_approved_fee !== 1) {
                        return back()->withInput()->with('error', 'Pelanggan belum menyetujui biaya kurir.');
                    }
                    if (!$schedule->bukti_pembayaran_kurir) {
                        return back()->withInput()->with('error', 'Pelanggan belum mengunggah bukti pembayaran.');
                    }
                    if (!(int) $schedule->admin_verified_kurir) {
                        return back()->withInput()->with('error', 'Pembayaran kurir belum diverifikasi admin.');
                    }
                    $newStatus = $data['schedule_status'];
                } else {
                    $newStatus = $data['schedule_status'];
                }
            } else {
                $newStatus = $data['schedule_status'];
            }

            DB::transaction(function () use ($schedule, $data, $newStatus, $fee, $resetVerifikasi, $resetApproval) {
                $updateData = [
                    'courier_name' => $data['courier_name'] ?? null,
                    'courier_service' => $data['courier_service'] ?? null,
                    'courier_fee' => $fee,
                    'schedule_status' => $newStatus,
                    'notes' => $data['catatan_admin'] ?? $schedule->notes,
                    'assigned_staff_id' => Auth::id(),
                    'updated_at' => now(),
                ];

                if ($resetVerifikasi) {
                    $updateData['admin_verified_kurir'] = 0;
                    $updateData['admin_verified_at'] = null;
                }
                if ($resetApproval) {
                    $updateData['customer_approved_fee'] = null;
                    $updateData['bukti_pembayaran_kurir'] = null;
                    $updateData['payment_method_kurir'] = null;
                    $updateData['paid_at_kurir'] = null;
                }

                DB::table('pickup_return_schedules')
                    ->where('id', $schedule->id)
                    ->update($updateData);

                if ($newStatus === 'berhasil') {
                    DB::table('return_records')->updateOrInsert(
                        ['service_request_id' => $schedule->service_request_id],
                        [
                            'return_schedule_id' => $schedule->id,
                            'handled_by' => Auth::id(),
                            'return_method' => $schedule->method === 'kurir_eksternal' ? 'kurir_eksternal' : 'diambil_di_toko',
                            'recipient_name' => $schedule->recipient_name,
                            'recipient_phone' => $schedule->contact_number,
                            'return_condition' => 'Pengembalian perangkat diproses oleh admin.',
                            'returned_at' => now(),
                            'return_status' => 'diserahkan',
                            'handover_notes' => $data['catatan_admin'] ?? null,
                            'updated_at' => now(),
                            'created_at' => now(),
                        ]
                    );
                }

                $sr = DB::table('service_requests')->where('id', $schedule->service_request_id)->first();
                if ($sr) {
                    if (($schedule->customer_approved_fee === null || $resetApproval) && $fee > 0) {
                        $this->kirimNotifikasi(
                            $sr->customer_id,
                            $schedule->service_request_id,
                            'Biaya Kurir Ditetapkan',
                            'Biaya kurir untuk pengembalian perangkat servis ' . $sr->request_code . ' sebesar Rp ' . number_format($fee, 0, ',', '.') . '. Silakan periksa dan berikan persetujuan Anda.',
                            'info'
                        );
                    } elseif ($newStatus === 'dalam_proses') {
                        $this->kirimNotifikasi(
                            $sr->customer_id,
                            $schedule->service_request_id,
                            'Perangkat Dalam Pengiriman',
                            'Perangkat servis ' . $sr->request_code . ' sedang dalam pengiriman melalui kurir.',
                            'info'
                        );
                    } elseif ($newStatus === 'berhasil') {
                        $this->kirimNotifikasi(
                            $sr->customer_id,
                            $schedule->service_request_id,
                            'Perangkat Terkirim',
                            'Perangkat servis ' . $sr->request_code . ' telah diterima. Terima kasih.',
                            'success'
                        );
                    }
                }
            });

            return redirect()->route('pengembalian.admin.detail', $id)->with('success', 'Biaya dan status pengembalian berhasil diperbarui.');
        } catch (\Throwable $e) {
            Log::error('Pengelolaan pengembalian gagal: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Gagal menyimpan perubahan.');
        }
    }

    public function verifikasiKurir($id)
    {
        $this->admin();

        try {
            $schedule = DB::table('pickup_return_schedules')
                ->where('id', $id)
                ->where('schedule_type', 'pengembalian')
                ->first();

            if (!$schedule) {
                return back()->with('error', 'Data pengembalian tidak ditemukan.');
            }
            if ($schedule->method !== 'kurir_eksternal') {
                return back()->with('error', 'Verifikasi hanya untuk metode kurir eksternal.');
            }
            if ((int) $schedule->customer_approved_fee !== 1) {
                return back()->with('error', 'Pelanggan belum menyetujui biaya kurir.');
            }
            if (!$schedule->bukti_pembayaran_kurir) {
                return back()->with('error', 'Pelanggan belum mengunggah bukti pembayaran.');
            }
            if ((int) $schedule->admin_verified_kurir === 1) {
                return back()->with('error', 'Pembayaran kurir sudah diverifikasi sebelumnya.');
            }

            DB::table('pickup_return_schedules')
                ->where('id', $id)
                ->update([
                    'admin_verified_kurir' => 1,
                    'admin_verified_at' => now(),
                    'schedule_status' => 'dalam_proses',
                    'updated_at' => now(),
                ]);

            $sr = DB::table('service_requests')->where('id', $schedule->service_request_id)->first();
            if ($sr) {
                $this->kirimNotifikasi(
                    $sr->customer_id,
                    $schedule->service_request_id,
                    'Pembayaran Kurir Diverifikasi',
                    'Pembayaran biaya kurir untuk servis ' . $sr->request_code . ' telah diverifikasi. Perangkat sedang dikirim.',
                    'success'
                );
            }

            return back()->with('success', 'Pembayaran kurir terverifikasi. Status otomatis menjadi Sedang Dikirim.');
        } catch (\Throwable $e) {
            Log::error('Verifikasi kurir gagal: ' . $e->getMessage());
            return back()->with('error', 'Gagal memverifikasi pembayaran kurir.');
        }
    }

    public function tolakPembayaranKurir(Request $request, $id)
    {
        $this->admin();

        $data = $request->validate([
            'alasan_penolakan' => ['required', 'string', 'max:1000'],
        ], [
            'alasan_penolakan.required' => 'Alasan penolakan wajib diisi.',
        ]);

        try {
            $schedule = DB::table('pickup_return_schedules')
                ->where('id', $id)
                ->where('schedule_type', 'pengembalian')
                ->first();

            if (!$schedule) {
                return back()->with('error', 'Data pengembalian tidak ditemukan.');
            }

            DB::table('pickup_return_schedules')
                ->where('id', $id)
                ->update([
                    'admin_verified_kurir' => 0,
                    'admin_verified_at' => null,
                    'bukti_pembayaran_kurir' => null,
                    'payment_method_kurir' => null,
                    'paid_at_kurir' => null,
                    'notes' => 'Pembayaran ditolak admin: ' . $data['alasan_penolakan'],
                    'updated_at' => now(),
                ]);

            $sr = DB::table('service_requests')->where('id', $schedule->service_request_id)->first();
            if ($sr) {
                $this->kirimNotifikasi(
                    $sr->customer_id,
                    $schedule->service_request_id,
                    'Pembayaran Kurir Ditolak',
                    'Pembayaran biaya kurir untuk servis ' . $sr->request_code . ' ditolak. Alasan: ' . $data['alasan_penolakan'] . '. Silakan unggah ulang bukti pembayaran.',
                    'warning'
                );
            }

            return back()->with('success', 'Pembayaran kurir ditolak. Pelanggan dapat mengunggah ulang bukti.');
        } catch (\Throwable $e) {
            Log::error('Tolak pembayaran gagal: ' . $e->getMessage());
            return back()->with('error', 'Gagal menolak pembayaran.');
        }
    }

    public function keputusanBiaya(Request $request, $id)
    {
        $this->pelanggan();

        $data = $request->validate([
            'keputusan' => ['required', Rule::in(['setuju', 'tolak'])],
            'alasan_penolakan' => ['nullable', 'required_if:keputusan,tolak', 'string', 'max:1000'],
        ], [
            'alasan_penolakan.required_if' => 'Alasan penolakan wajib diisi.',
        ]);

        try {
            $schedule = DB::table('pickup_return_schedules as prs')
                ->join('service_requests as sr', 'sr.id', '=', 'prs.service_request_id')
                ->where('prs.id', $id)
                ->where('prs.schedule_type', 'pengembalian')
                ->where('sr.customer_id', Auth::id())
                ->select('prs.*', 'sr.customer_id', 'sr.request_code', 'sr.id as service_request_id')
                ->first();

            if (!$schedule) {
                return back()->with('error', 'Data pengembalian tidak ditemukan.');
            }
            if ($schedule->customer_approved_fee !== null) {
                return back()->with('error', 'Keputusan sudah pernah diambil.');
            }
            if ((int) $schedule->courier_fee <= 0) {
                return back()->with('error', 'Biaya kurir belum ditetapkan oleh admin.');
            }

            // Longgarkan: tidak wajib status 'dikonfirmasi' selama biaya > 0 dan belum diputuskan.
            DB::transaction(function () use ($data, $schedule) {
                if ($data['keputusan'] === 'setuju') {
                    DB::table('pickup_return_schedules')
                        ->where('id', $schedule->id)
                        ->update([
                            'customer_approved_fee' => 1,
                            'schedule_status' => 'dikonfirmasi',
                            'updated_at' => now(),
                        ]);

                    $this->kirimNotifikasi(
                        $schedule->customer_id,
                        $schedule->service_request_id,
                        'Biaya Kurir Disetujui',
                        'Anda telah menyetujui biaya kurir untuk servis ' . $schedule->request_code . '. Silakan lakukan pembayaran.',
                        'success'
                    );
                } else {
                    DB::table('pickup_return_schedules')
                        ->where('id', $schedule->id)
                        ->update([
                            'customer_approved_fee' => 0,
                            'schedule_status' => 'dibatalkan',
                            'notes' => 'Alasan penolakan: ' . $data['alasan_penolakan'],
                            'updated_at' => now(),
                        ]);

                    $this->kirimNotifikasi(
                        $schedule->customer_id,
                        $schedule->service_request_id,
                        'Biaya Kurir Ditolak',
                        'Anda menolak biaya kurir untuk servis ' . $schedule->request_code . '. Alasan: ' . $data['alasan_penolakan'],
                        'warning'
                    );
                }
            });

            return redirect()->route('pengembalian.pelanggan.detail', $schedule->service_request_id)
                ->with(
                    'success',
                    $data['keputusan'] === 'setuju'
                        ? 'Persetujuan biaya berhasil dikirim. Silakan lakukan pembayaran.'
                        : 'Penolakan biaya berhasil dikirim. Silakan pilih ulang metode pengembalian.'
                );
        } catch (\Throwable $e) {
            Log::error('Keputusan biaya gagal: ' . $e->getMessage());
            return back()->with('error', 'Keputusan biaya gagal disimpan.');
        }
    }

    public function pelangganBayarKurir(Request $request, $id)
    {
        $this->pelanggan();

        $request->validate([
            'payment_method_kurir' => ['required', Rule::in(['transfer_bank'])],
            'bukti_pembayaran_kurir' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'payment_method_kurir.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method_kurir.in' => 'Metode pembayaran hanya transfer bank.',
            'bukti_pembayaran_kurir.required' => 'Bukti pembayaran wajib diunggah.',
            'bukti_pembayaran_kurir.image' => 'Bukti pembayaran harus berupa gambar.',
        ]);

        try {
            $schedule = DB::table('pickup_return_schedules as prs')
                ->join('service_requests as sr', 'sr.id', '=', 'prs.service_request_id')
                ->where('prs.id', $id)
                ->where('prs.schedule_type', 'pengembalian')
                ->where('sr.customer_id', Auth::id())
                ->select('prs.*', 'sr.customer_id', 'sr.request_code', 'sr.id as service_request_id')
                ->first();

            if (!$schedule) {
                return back()->with('error', 'Data pengembalian tidak ditemukan.');
            }
            if ((int) $schedule->customer_approved_fee !== 1) {
                return back()->with('error', 'Anda belum menyetujui biaya kurir.');
            }
            if ($schedule->schedule_status !== 'dikonfirmasi') {
                return back()->with('error', 'Status pengembalian belum siap untuk pembayaran.');
            }
            if ($schedule->bukti_pembayaran_kurir) {
                return back()->with('error', 'Bukti pembayaran sudah pernah diunggah.');
            }

            $path = $request->file('bukti_pembayaran_kurir')->store('bukti-pembayaran-kurir', 'public');

            DB::table('pickup_return_schedules')
                ->where('id', $schedule->id)
                ->update([
                    'payment_method_kurir' => $request->payment_method_kurir,
                    'bukti_pembayaran_kurir' => $path,
                    'paid_at_kurir' => now(),
                    'updated_at' => now(),
                ]);

            $this->kirimNotifikasi(
                $schedule->customer_id,
                $schedule->service_request_id,
                'Pembayaran Kurir Terkirim',
                'Pembayaran biaya kurir untuk servis ' . $schedule->request_code . ' sudah dikirim. Menunggu verifikasi admin.',
                'info'
            );

            return redirect()->route('pengembalian.pelanggan.detail', $schedule->service_request_id)
                ->with('success', 'Pembayaran kurir berhasil dikirim. Menunggu verifikasi admin.');
        } catch (\Throwable $e) {
            Log::error('Bayar kurir gagal: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengirim pembayaran kurir. Silakan coba lagi.');
        }
    }

    public function riwayatPelanggan(Request $request)
    {
        $this->pelanggan();

        $query = DB::table('pickup_return_schedules as prs')
            ->join('service_requests as sr', 'sr.id', '=', 'prs.service_request_id')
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
            $query->where('sr.request_code', 'like', "%{$term}%");
        }

        $pengembalian = $query->paginate(10)->withQueryString();

        return view('pengembalian_perangkat.riwayat', compact('pengembalian'));
    }

    public function reverseGeocode(Request $request)
    {
        $lat = $request->query('lat');
        $lon = $request->query('lon');

        if (!$lat || !$lon) {
            return response()->json(['error' => 'Parameter lat dan lon wajib diisi.'], 422);
        }

        try {
            $response = Http::withHeaders([
                'User-Agent' => 'SIMSERVIKOM/1.0 (contact: admin@simservikom.local)',
            ])->get('https://nominatim.openstreetmap.org/reverse', [
                'format' => 'json',
                'lat' => $lat,
                'lon' => $lon,
                'addressdetails' => 1,
            ]);

            if (!$response->successful()) {
                return response()->json(['error' => 'Gagal mengambil data lokasi.'], 500);
            }

            return response()->json($response->json());
        } catch (\Throwable $e) {
            Log::error('Reverse geocode gagal: ' . $e->getMessage());
            return response()->json(['error' => 'Terjadi kesalahan saat mengambil lokasi.'], 500);
        }
    }

    private function detailQuery($id)
    {
        return DB::table('pickup_return_schedules as prs')
            ->join('service_requests as sr', 'sr.id', '=', 'prs.service_request_id')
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

    private function respond(Request $request, $success, $message, $status = 200)
    {
        if ($request->expectsJson()) {
            return response()->json(['success' => $success, 'message' => $message], $status);
        }

        if ($success) {
            return back()->with('success', $message);
        }

        return back()->with('error', $message);
    }

    private function kirimNotifikasi($userId, $serviceRequestId, $title, $message, $tipe = 'info', $targetUrl = null)
    {
        try {
            if (!Schema::hasTable('notifications')) {
                return;
            }

            $data = [
                'user_id'            => $userId,
                'service_request_id' => $serviceRequestId,
                'title'              => $title,
                'message'            => $message,
                'notification_type'  => $tipe,
                'target_url'         => $targetUrl ?? url('/pengembalian-perangkat/pelanggan'),
                'read_at'            => null,
                'created_at'         => now(),
                'updated_at'         => now(),
            ];

            $data = array_filter(
                $data,
                fn ($value, $column) => Schema::hasColumn('notifications', $column),
                ARRAY_FILTER_USE_BOTH
            );

            DB::table('notifications')->insert($data);
        } catch (\Throwable $e) {
            Log::warning('Gagal kirim notifikasi pengembalian: ' . $e->getMessage());
        }
    }
}