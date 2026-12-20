<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CPembayaranServis extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | S3-1-a: Melihat Rincian Tagihan Servis
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = Invoice::with('serviceRequest.customer')
            ->whereNotIn('invoice_status', ['draft', 'dibatalkan']);

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('invoice_code', 'like', "%{$cari}%")
                    ->orWhereHas('serviceRequest', function ($sr) use ($cari) {
                        $sr->where('request_code', 'like', "%{$cari}%");
                    })
                    ->orWhereHas('serviceRequest.customer', function ($customer) use ($cari) {
                        $customer->where('name', 'like', "%{$cari}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('invoice_status', $request->status);
        }

        $tagihan = $query->latest('issued_at')->paginate(10)->withQueryString();

        return view('pembayaran_servis.index', compact('tagihan'));
    }

    public function show($id)
    {
        $invoice = Invoice::with([
            'serviceRequest.customer',
            'payments'
        ])->findOrFail($id);

        return view('pembayaran_servis.show', compact('invoice'));
    }

    /*
    |--------------------------------------------------------------------------
    | S3-2-a: Mencatat Pembayaran Servis
    |--------------------------------------------------------------------------
    */

    public function create($id)
    {
        $invoice = Invoice::with('serviceRequest.customer')
            ->findOrFail($id);

        if (in_array($invoice->invoice_status, ['lunas', 'dibatalkan'])) {
            return redirect()
                ->route('pembayaran-servis.index')
                ->with('error', 'Tagihan sudah lunas atau dibatalkan.');
        }

        $totalDibayar = $invoice->payments()
            ->where('payment_status', 'terverifikasi')
            ->sum('amount');

        $sisaTagihan = max(0, $invoice->total_amount - $totalDibayar);

        return view('pembayaran_servis.create', compact(
            'invoice',
            'totalDibayar',
            'sisaTagihan'
        ));
    }

    public function store(Request $request, $id)
    {
        $invoice = Invoice::findOrFail($id);

        if (in_array($invoice->invoice_status, ['lunas', 'dibatalkan'])) {
            return back()->with('error', 'Tagihan sudah lunas atau dibatalkan.');
        }

        $request->validate([
            'payment_method' => 'required|in:tunai,transfer_bank,qris_manual,lainnya',
            'amount' => 'required|numeric|min:1',
            'payment_date' => 'required|date',
            'proof' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'notes' => 'nullable|string|max:1000',
        ], [
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'amount.required' => 'Jumlah pembayaran wajib diisi.',
            'amount.min' => 'Jumlah pembayaran harus lebih dari nol.',
            'payment_date.required' => 'Tanggal pembayaran wajib diisi.',
            'proof.image' => 'Bukti pembayaran harus berupa gambar.',
            'proof.max' => 'Ukuran bukti pembayaran maksimal 2 MB.',
        ]);

        $totalDibayar = $invoice->payments()
            ->where('payment_status', 'terverifikasi')
            ->sum('amount');

        $sisaTagihan = max(0, $invoice->total_amount - $totalDibayar);

        if ($request->amount > $sisaTagihan) {
            return back()
                ->withInput()
                ->with('error', 'Jumlah pembayaran melebihi sisa tagihan.');
        }

        DB::beginTransaction();

        try {
            $proofPath = null;

            if ($request->hasFile('proof')) {
                $proofPath = $request->file('proof')
                    ->store('bukti-pembayaran', 'public');
            }

            Payment::create([
                'invoice_id' => $invoice->id,
                'payment_code' => 'PAY-' . strtoupper(Str::random(10)),
                'recorded_by' => Auth::id(),
                'payment_method' => $request->payment_method,
                'amount' => $request->amount,
                'payment_date' => $request->payment_date,
                'payment_status' => 'menunggu_verifikasi',
                'proof_path' => $proofPath,
                'verified_by' => null,
                'verified_at' => null,
                'notes' => $request->notes,
            ]);

            // Pembayaran menunggu verifikasi dana.
            $invoice->update([
                'invoice_status' => 'sebagian',
            ]);

            DB::commit();

            return redirect()
                ->route('pembayaran-servis.index')
                ->with('success', 'Pembayaran berhasil dicatat dan menunggu verifikasi.');
        } catch (\Throwable $e) {
            DB::rollBack();

            if (isset($proofPath) && $proofPath) {
                Storage::disk('public')->delete($proofPath);
            }

            return back()
                ->withInput()
                ->with('error', 'Pembayaran gagal dicatat. ' . $e->getMessage());
        }
    }

    /*
    |--------------------------------------------------------------------------
    | S3-3-a: Memverifikasi Penerimaan Dana
    |--------------------------------------------------------------------------
    */

    public function verifikasi()
    {
        $payments = Payment::with([
            'invoice.serviceRequest.customer'
        ])
            ->where('payment_status', 'menunggu_verifikasi')
            ->latest('payment_date')
            ->paginate(10);

        return view('pembayaran_servis.verifikasi', compact('payments'));
    }

    public function showVerifikasi($id)
    {
        $payment = Payment::with([
            'invoice.serviceRequest.customer'
        ])->findOrFail($id);

        return view('pembayaran_servis.show_verifikasi', compact('payment'));
    }

    public function simpanVerifikasi(Request $request, $id)
    {
        $request->validate([
            'hasil_verifikasi' => 'required|in:terverifikasi,ditolak',
            'notes' => 'nullable|string|max:1000',
        ], [
            'hasil_verifikasi.required' => 'Hasil verifikasi wajib dipilih.',
        ]);

        DB::beginTransaction();

        try {
            $payment = Payment::with('invoice')
                ->lockForUpdate()
                ->findOrFail($id);

            if ($payment->payment_status !== 'menunggu_verifikasi') {
                return back()->with(
                    'error',
                    'Pembayaran ini sudah pernah diverifikasi.'
                );
            }

            $invoice = Invoice::lockForUpdate()
                ->findOrFail($payment->invoice_id);

            if ($request->hasil_verifikasi === 'terverifikasi') {
                $payment->update([
                    'payment_status' => 'terverifikasi',
                    'verified_by' => Auth::id(),
                    'verified_at' => now(),
                    'notes' => $request->notes,
                ]);

                $totalTerverifikasi = $invoice->payments()
                    ->where('payment_status', 'terverifikasi')
                    ->sum('amount');

                $invoiceStatus = $totalTerverifikasi >= $invoice->total_amount
                    ? 'lunas'
                    : 'sebagian';

                $invoice->update([
                    'invoice_status' => $invoiceStatus,
                ]);

                DB::commit();

                return redirect()
                    ->route('pembayaran-servis.verifikasi')
                    ->with('success', 'Pembayaran berhasil diverifikasi. Status tagihan: ' . ucfirst($invoiceStatus) . '.');
            }

            $payment->update([
                'payment_status' => 'ditolak',
                'verified_by' => Auth::id(),
                'verified_at' => now(),
                'notes' => $request->notes,
            ]);

            $totalTerverifikasi = $invoice->payments()
                ->where('payment_status', 'terverifikasi')
                ->sum('amount');

            if ($totalTerverifikasi <= 0) {
                $invoice->update([
                    'invoice_status' => 'belum_dibayar',
                ]);
            } elseif ($totalTerverifikasi < $invoice->total_amount) {
                $invoice->update([
                    'invoice_status' => 'sebagian',
                ]);
            }

            DB::commit();

            return redirect()
                ->route('pembayaran-servis.verifikasi')
                ->with('success', 'Pembayaran ditolak. Status tagihan telah diperbarui.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->with(
                'error',
                'Verifikasi pembayaran gagal. ' . $e->getMessage()
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | S3-4-a: Melihat Riwayat Pembayaran Servis
    |--------------------------------------------------------------------------
    */

    public function riwayat(Request $request)
    {
        $query = Payment::with([
            'invoice.serviceRequest.customer'
        ]);

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('payment_code', 'like', "%{$cari}%")
                    ->orWhereHas('invoice', function ($invoice) use ($cari) {
                        $invoice->where('invoice_code', 'like', "%{$cari}%")
                            ->orWhereHas('serviceRequest', function ($sr) use ($cari) {
                                $sr->where('request_code', 'like', "%{$cari}%");
                            });
                    })
                    ->orWhereHas('invoice.serviceRequest.customer', function ($customer) use ($cari) {
                        $customer->where('name', 'like', "%{$cari}%");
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

        $payments = $query->latest('payment_date')
            ->paginate(10)
            ->withQueryString();

        return view('pembayaran_servis.riwayat', compact('payments'));
    }

    public function detailRiwayat($id)
    {
        $payment = Payment::with([
            'invoice.serviceRequest.customer'
        ])->findOrFail($id);

        return view('pembayaran_servis.detail_riwayat', compact('payment'));
    }
}
