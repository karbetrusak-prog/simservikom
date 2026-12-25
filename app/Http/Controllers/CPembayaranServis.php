<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\MServiceRequest;
use App\Models\Payment;
use App\Models\ServiceEstimate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CPembayaranServis extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | S3-1-a: Melihat Rincian Tagihan Servis (KASIR)
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $cari = $request->cari;
        $status = $request->status;

        // 1) Invoice yang sudah ada
        $invoiceQuery = Invoice::with(['serviceRequest.customer', 'payments'])
            ->whereNotIn('invoice_status', ['draft', 'dibatalkan']);

        if ($cari) {
            $invoiceQuery->where(function ($q) use ($cari) {
                $q->where('invoice_code', 'like', "%{$cari}%")
                    ->orWhereHas('serviceRequest', function ($sr) use ($cari) {
                        $sr->where('request_code', 'like', "%{$cari}%");
                    })
                    ->orWhereHas('serviceRequest.customer', function ($customer) use ($cari) {
                        $customer->where('name', 'like', "%{$cari}%");
                    });
            });
        }

        if ($status) {
            $invoiceQuery->where('invoice_status', $status);
        }

        $tagihan = $invoiceQuery->latest('issued_at')->paginate(10)->withQueryString();

        // 2) Servis selesai/siap_diambil yang belum punya invoice
        $servisBelumDitagih = MServiceRequest::with('customer')
            ->whereIn('request_status', ['selesai', 'siap_diambil'])
            ->whereDoesntHave('invoices')
            ->orderByDesc('updated_at')
            ->get();

        return view('pembayaran_servis.index', compact('tagihan', 'servisBelumDitagih'));
    }

    public function show($id)
    {
        $invoice = Invoice::with([
            'serviceRequest.customer',
            'estimate.items',
            'payments',
        ])->findOrFail($id);

        return view('pembayaran_servis.show', compact('invoice'));
    }

    /*
    |--------------------------------------------------------------------------
    | Buat / Sesuaikan Tagihan berdasarkan Estimasi yang Disetujui
    |--------------------------------------------------------------------------
    */

    public function buatTagihan($serviceRequestId)
    {
        $servis = MServiceRequest::with('customer')->findOrFail($serviceRequestId);

        $estimasi = ServiceEstimate::with('items')
            ->where('service_request_id', $serviceRequestId)
            ->where('estimate_status', 'disetujui')
            ->orderByDesc('revision_no')
            ->first();

        $invoice = Invoice::where('service_request_id', $serviceRequestId)
            ->latest()
            ->first();

        return view('pembayaran_servis.buat_tagihan', compact('servis', 'estimasi', 'invoice'));
    }

    public function simpanTagihan(Request $request, $serviceRequestId)
    {
        $servis = MServiceRequest::findOrFail($serviceRequestId);

        $request->validate([
            'service_amount'  => 'required|numeric|min:0',
            'courier_amount'  => 'nullable|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'notes'           => 'nullable|string|max:1000',
        ]);

        $estimasi = ServiceEstimate::where('service_request_id', $serviceRequestId)
            ->where('estimate_status', 'disetujui')
            ->orderByDesc('revision_no')
            ->first();

        $serviceAmount = (float) $request->service_amount;
        $courierAmount = (float) ($request->courier_amount ?? 0);
        $discountAmount = (float) ($request->discount_amount ?? 0);
        $totalAmount = max(0, $serviceAmount + $courierAmount - $discountAmount);

        $invoice = Invoice::where('service_request_id', $serviceRequestId)->latest()->first();

        $data = [
            'service_request_id' => $serviceRequestId,
            'estimate_id'        => $estimasi?->id,
            'issued_by'          => Auth::id(),
            'service_amount'     => $serviceAmount,
            'courier_amount'     => $courierAmount,
            'discount_amount'    => $discountAmount,
            'total_amount'       => $totalAmount,
            'invoice_status'     => 'belum_dibayar',
            'issued_at'          => $invoice->issued_at ?? now(),
            'notes'              => $request->notes,
        ];

        if ($invoice) {
            $invoice->update($data);
        } else {
            $data['invoice_code'] = 'INV-' . strtoupper(Str::random(10));
            $invoice = Invoice::create($data);
        }

        $this->kirimNotifikasi(
            $servis->customer_id,
            $servis->id,
            'Tagihan Servis Tersedia',
            'Tagihan untuk servis ' . $servis->request_code . ' sebesar Rp ' . number_format($totalAmount, 0, ',', '.') . ' telah tersedia. Silakan lakukan pembayaran.',
            'info'
        );

        return redirect()
            ->route('pembayaran-servis.show', $invoice->id)
            ->with('success', 'Tagihan berhasil disimpan.');
    }

    /*
    |--------------------------------------------------------------------------
    | S3-2-a: Mencatat Pembayaran Servis (KASIR)
    |--------------------------------------------------------------------------
    */

    public function create($id)
    {
        $invoice = Invoice::with('serviceRequest.customer')->findOrFail($id);

        if (in_array($invoice->invoice_status, ['lunas', 'dibatalkan'])) {
            return redirect()
                ->route('pembayaran-servis.index')
                ->with('error', 'Tagihan sudah lunas atau dibatalkan.');
        }

        $totalDibayar = $invoice->payments()
            ->where('payment_status', 'terverifikasi')
            ->sum('amount');

        $sisaTagihan = max(0, $invoice->total_amount - $totalDibayar);

        return view('pembayaran_servis.create', compact('invoice', 'totalDibayar', 'sisaTagihan'));
    }

    public function store(Request $request, $id)
    {
        $invoice = Invoice::findOrFail($id);

        if (in_array($invoice->invoice_status, ['lunas', 'dibatalkan'])) {
            return back()->with('error', 'Tagihan sudah lunas atau dibatalkan.');
        }

        $request->validate([
            'payment_method' => 'required|in:tunai,transfer_bank,qris_manual,lainnya',
            'amount'         => 'required|numeric|min:1',
            'payment_date'   => 'required|date',
            'proof'          => 'required_unless:payment_method,tunai|nullable|image|mimes:jpg,jpeg,png|max:2048',
            'notes'          => 'nullable|string|max:1000',
        ], [
            'proof.required_unless' => 'Bukti pembayaran wajib diunggah untuk metode non-tunai.',
        ]);

        $totalDibayar = $invoice->payments()
            ->where('payment_status', 'terverifikasi')
            ->sum('amount');

        $sisaTagihan = max(0, $invoice->total_amount - $totalDibayar);

        if ($request->amount > $sisaTagihan) {
            return back()->withInput()->with('error', 'Jumlah pembayaran melebihi sisa tagihan.');
        }

        DB::beginTransaction();
        try {
            $proofPath = null;
            if ($request->hasFile('proof')) {
                $proofPath = $request->file('proof')->store('bukti-pembayaran', 'public');
            }

            $status = $request->payment_method === 'tunai' ? 'terverifikasi' : 'menunggu_verifikasi';

            Payment::create([
                'invoice_id'     => $invoice->id,
                'payment_code'   => 'PAY-' . strtoupper(Str::random(10)),
                'recorded_by'    => Auth::id(),
                'payment_method' => $request->payment_method,
                'amount'         => $request->amount,
                'payment_date'   => $request->payment_date,
                'payment_status' => $status,
                'proof_path'     => $proofPath,
                'verified_by'    => $status === 'terverifikasi' ? Auth::id() : null,
                'verified_at'    => $status === 'terverifikasi' ? now() : null,
                'notes'          => $request->notes,
            ]);

            $totalTerverifikasi = $invoice->payments()
                ->where('payment_status', 'terverifikasi')
                ->sum('amount');

            $invoiceStatus = $totalTerverifikasi >= $invoice->total_amount
                ? 'lunas'
                : ($totalTerverifikasi > 0 ? 'sebagian' : 'belum_dibayar');

            $invoice->update(['invoice_status' => $invoiceStatus]);

            DB::commit();

            $msg = $status === 'terverifikasi'
                ? 'Pembayaran tunai berhasil dicatat.'
                : 'Pembayaran berhasil dicatat dan menunggu verifikasi.';

            return redirect()->route('pembayaran-servis.index')->with('success', $msg);
        } catch (\Throwable $e) {
            DB::rollBack();
            if (isset($proofPath) && $proofPath) {
                Storage::disk('public')->delete($proofPath);
            }
            return back()->withInput()->with('error', 'Pembayaran gagal dicatat. ' . $e->getMessage());
        }
    }

    /*
    |--------------------------------------------------------------------------
    | S3-3-a: Memverifikasi Penerimaan Dana (KASIR)
    |--------------------------------------------------------------------------
    */

    public function verifikasi()
    {
        $payments = Payment::with(['invoice.serviceRequest.customer'])
            ->where('payment_status', 'menunggu_verifikasi')
            ->latest('payment_date')
            ->paginate(10);

        return view('pembayaran_servis.verifikasi', compact('payments'));
    }

    public function showVerifikasi($id)
    {
        $payment = Payment::with(['invoice.serviceRequest.customer'])->findOrFail($id);
        return view('pembayaran_servis.show_verifikasi', compact('payment'));
    }

    public function simpanVerifikasi(Request $request, $id)
    {
        $request->validate([
            'hasil_verifikasi' => 'required|in:terverifikasi,ditolak',
            'notes'            => 'nullable|string|max:1000',
        ]);

        DB::beginTransaction();
        try {
            $payment = Payment::with('invoice')->lockForUpdate()->findOrFail($id);

            if ($payment->payment_status !== 'menunggu_verifikasi') {
                return back()->with('error', 'Pembayaran ini sudah pernah diverifikasi.');
            }

            $invoice = Invoice::lockForUpdate()->findOrFail($payment->invoice_id);

            if ($request->hasil_verifikasi === 'terverifikasi') {
                $payment->update([
                    'payment_status' => 'terverifikasi',
                    'verified_by'    => Auth::id(),
                    'verified_at'    => now(),
                    'notes'          => $request->notes,
                ]);

                $totalTerverifikasi = $invoice->payments()
                    ->where('payment_status', 'terverifikasi')
                    ->sum('amount');

                $invoiceStatus = $totalTerverifikasi >= $invoice->total_amount ? 'lunas' : 'sebagian';
                $invoice->update(['invoice_status' => $invoiceStatus]);

                if ($invoiceStatus === 'lunas') {
                    $sr = $invoice->serviceRequest;
                    if ($sr) {
                        $this->kirimNotifikasi(
                            $sr->customer_id,
                            $sr->id,
                            'Tagihan Servis Lunas',
                            'Pembayaran untuk servis ' . $sr->request_code . ' telah terverifikasi dan tagihan dinyatakan LUNAS. Anda dapat memilih metode pengembalian perangkat.',
                            'success'
                        );
                    }
                }

                DB::commit();
                return redirect()->route('pembayaran-servis.verifikasi')
                    ->with('success', 'Pembayaran diverifikasi. Status tagihan: ' . ucfirst($invoiceStatus));
            }

            $payment->update([
                'payment_status' => 'ditolak',
                'verified_by'    => Auth::id(),
                'verified_at'    => now(),
                'notes'          => $request->notes,
            ]);

            $totalTerverifikasi = $invoice->payments()
                ->where('payment_status', 'terverifikasi')
                ->sum('amount');

            if ($totalTerverifikasi <= 0) {
                $invoice->update(['invoice_status' => 'belum_dibayar']);
            } elseif ($totalTerverifikasi < $invoice->total_amount) {
                $invoice->update(['invoice_status' => 'sebagian']);
            }

            DB::commit();
            return redirect()->route('pembayaran-servis.verifikasi')
                ->with('success', 'Pembayaran ditolak. Status tagihan diperbarui.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Verifikasi gagal. ' . $e->getMessage());
        }
    }

    /*
    |--------------------------------------------------------------------------
    | S3-4-a: Riwayat Pembayaran (KASIR)
    |--------------------------------------------------------------------------
    */

    public function riwayat(Request $request)
    {
        $query = Payment::with(['invoice.serviceRequest.customer']);

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('payment_code', 'like', "%{$cari}%")
                    ->orWhereHas('invoice', function ($inv) use ($cari) {
                        $inv->where('invoice_code', 'like', "%{$cari}%")
                            ->orWhereHas('serviceRequest', function ($sr) use ($cari) {
                                $sr->where('request_code', 'like', "%{$cari}%");
                            });
                    })
                    ->orWhereHas('invoice.serviceRequest.customer', function ($c) use ($cari) {
                        $c->where('name', 'like', "%{$cari}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('payment_status', $request->status);
        }
        if ($request->filled('metode')) {
            $query->where('payment_method', $request->metode);
        }
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('payment_date', '>=', $request->tanggal_mulai);
        }
        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('payment_date', '<=', $request->tanggal_akhir);
        }

        $payments = $query->latest('payment_date')->paginate(10)->withQueryString();

        return view('pembayaran_servis.riwayat', compact('payments'));
    }

    public function detailRiwayat($id)
    {
        $payment = Payment::with(['invoice.serviceRequest.customer'])->findOrFail($id);
        return view('pembayaran_servis.detail_riwayat', compact('payment'));
    }

    /*
    |--------------------------------------------------------------------------
    | BAGIAN PELANGGAN — hanya melihat & memilih metode pembayaran
    |--------------------------------------------------------------------------
    */

    public function pelangganIndex()
    {
        abort_unless(Auth::check() && Auth::user()->level === 'pelanggan', 403);

        $tagihan = Invoice::with(['serviceRequest'])
            ->whereHas('serviceRequest', function ($q) {
                $q->where('customer_id', Auth::id());
            })
            ->whereNotIn('invoice_status', ['draft', 'dibatalkan'])
            ->latest('issued_at')
            ->paginate(10);

        return view('pembayaran_servis.pelanggan_index', compact('tagihan'));
    }

    public function pelangganShow($id)
    {
        abort_unless(Auth::check() && Auth::user()->level === 'pelanggan', 403);

        $invoice = Invoice::with(['serviceRequest', 'payments'])
            ->whereHas('serviceRequest', function ($q) {
                $q->where('customer_id', Auth::id());
            })
            ->findOrFail($id);

        return view('pembayaran_servis.pelanggan_show', compact('invoice'));
    }

    public function pelangganPilihMetode(Request $request, $id)
    {
        abort_unless(Auth::check() && Auth::user()->level === 'pelanggan', 403);

        $invoice = Invoice::with('serviceRequest')
            ->whereHas('serviceRequest', function ($q) {
                $q->where('customer_id', Auth::id());
            })
            ->findOrFail($id);

        if ($invoice->invoice_status === 'lunas') {
            return back()->with('error', 'Tagihan ini sudah lunas.');
        }

        $request->validate([
            'customer_payment_choice' => 'required|in:tunai_di_toko,transfer_bank,qris_manual,lainnya',
        ]);

        if ($request->customer_payment_choice === 'tunai_di_toko') {
            $invoice->update([
                'customer_payment_choice' => 'tunai_di_toko',
                'customer_choice_at'      => now(),
            ]);

            $schedule = DB::table('pickup_return_schedules')
                ->where('service_request_id', $invoice->service_request_id)
                ->where('schedule_type', 'pengembalian')
                ->first();

            if ($schedule) {
                DB::table('pickup_return_schedules')
                    ->where('id', $schedule->id)
                    ->update([
                        'method'     => 'di_toko',
                        'updated_at' => now(),
                    ]);
            } else {
                DB::table('pickup_return_schedules')->insert([
                    'service_request_id' => $invoice->service_request_id,
                    'schedule_type'      => 'pengembalian',
                    'method'             => 'di_toko',
                    'recipient_name'     => Auth::user()->name,
                    'contact_number'     => Auth::user()->whatsapp,
                    'address'            => Auth::user()->address,
                    'schedule_status'    => 'menunggu',
                    'created_by'         => Auth::id(),
                    'created_at'         => now(),
                    'updated_at'         => now(),
                ]);
            }

            return redirect()
                ->route('pembayaran-servis.pelanggan.show', $invoice->id)
                ->with('success', 'Anda memilih pembayaran Tunai di Toko. Silakan datang ke toko untuk membayar sambil mengambil perangkat.');
        }

        $invoice->update([
            'customer_payment_choice' => $request->customer_payment_choice,
            'customer_choice_at'      => now(),
        ]);

        return redirect()
            ->route('pembayaran-servis.pelanggan.show', $invoice->id)
            ->with('success', 'Silakan unggah bukti pembayaran pada form di bawah.');
    }

    public function pelangganUnggahBukti(Request $request, $id)
    {
        abort_unless(Auth::check() && Auth::user()->level === 'pelanggan', 403);

        $invoice = Invoice::with('serviceRequest')
            ->whereHas('serviceRequest', function ($q) {
                $q->where('customer_id', Auth::id());
            })
            ->findOrFail($id);

        if ($invoice->invoice_status === 'lunas') {
            return back()->with('error', 'Tagihan sudah lunas.');
        }

        if (!in_array($invoice->customer_payment_choice, ['transfer_bank', 'qris_manual', 'lainnya'])) {
            return back()->with('error', 'Pilihan metode tidak membutuhkan bukti pembayaran atau belum dipilih.');
        }

        $request->validate([
            'proof' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            $path = $request->file('proof')->store('bukti-pembayaran', 'public');

            Payment::create([
                'invoice_id'     => $invoice->id,
                'payment_code'   => 'PAY-' . strtoupper(Str::random(10)),
                'recorded_by'    => Auth::id(),
                'payment_method' => $invoice->customer_payment_choice === 'transfer_bank' ? 'transfer_bank' : 'qris_manual',
                'amount'         => $invoice->total_amount,
                'payment_date'   => now(),
                'payment_status' => 'menunggu_verifikasi',
                'proof_path'     => $path,
                'notes'          => $request->notes,
            ]);

            $invoice->update(['invoice_status' => 'sebagian']);

            return back()->with('success', 'Bukti pembayaran berhasil dikirim dan menunggu verifikasi Kasir.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal mengirim bukti: ' . $e->getMessage());
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Helper Notifikasi
    |--------------------------------------------------------------------------
    */

    private function kirimNotifikasi($userId, $serviceRequestId, $title, $message, $tipe = 'info')
    {
        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('notifications')) {
                return;
            }

            $data = [
                'user_id'            => $userId,
                'service_request_id' => $serviceRequestId,
                'title'              => $title,
                'message'            => $message,
                'notification_type'  => $tipe,
                'target_url'         => url('/pengembalian-perangkat/pelanggan'),
                'read_at'            => null,
                'created_at'         => now(),
                'updated_at'         => now(),
            ];

            $data = array_filter(
                $data,
                fn ($value, $column) => \Illuminate\Support\Facades\Schema::hasColumn('notifications', $column),
                ARRAY_FILTER_USE_BOTH
            );

            DB::table('notifications')->insert($data);
        } catch (\Throwable $e) {
            // Notifikasi gagal tidak boleh menggagalkan proses utama
        }
    }
}