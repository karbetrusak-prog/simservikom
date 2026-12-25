<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CNotifikasiServisController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HELPER VALIDASI HAK AKSES
    |--------------------------------------------------------------------------
    */

    private function cekLevel(array $levels)
    {
        $user = Auth::user();

        if (!$user) {
            abort(401, 'Silakan login terlebih dahulu.');
        }

        if (!in_array($user->level, $levels)) {
            abort(403, 'Anda tidak memiliki hak akses.');
        }
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER MENGAMBIL STATUS ENUM SERVICE REQUESTS
    |--------------------------------------------------------------------------
    */

    private function daftarStatusServis()
    {
        $kolom = DB::select("SHOW COLUMNS FROM service_requests LIKE 'request_status'");

        if (empty($kolom)) {
            return [];
        }

        preg_match_all(
            "/'((?:\\\\\\\\.|[^'])*)'/",
            $kolom[0]->Type,
            $matches
        );

        return $matches[1] ?? [];
    }

    /*
    |--------------------------------------------------------------------------
    | S2-8-a : DAFTAR PERUBAHAN STATUS SERVIS ADMIN
    |--------------------------------------------------------------------------
    */

    public function indexAdmin(Request $request)
    {
        $this->cekLevel(['admin']);

        $query = DB::table('service_requests as sr')
            ->leftJoin('users as u', 'sr.customer_id', '=', 'u.id')
            ->select(
                'sr.*',
                'u.name as nama_pelanggan'
            );

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {
                $q->where('sr.request_code', 'like', "%{$keyword}%")
                    ->orWhere('u.name', 'like', "%{$keyword}%")
                    ->orWhere('sr.device_category', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('sr.request_status', $request->status);
        }

        $servis = $query
            ->orderByDesc('sr.submitted_at')
            ->paginate(10)
            ->withQueryString();

        return view(
            'notifikasi.admin.index',
            compact('servis')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | S2-8-a : DETAIL FORM PERUBAHAN STATUS SERVIS
    |--------------------------------------------------------------------------
    */

    public function editStatus($id)
    {
        $this->cekLevel(['admin']);

        $servis = DB::table('service_requests as sr')
            ->leftJoin('users as u', 'sr.customer_id', '=', 'u.id')
            ->select(
                'sr.*',
                'u.name as nama_pelanggan'
            )
            ->where('sr.id', $id)
            ->first();

        if (!$servis) {
            abort(404, 'Data servis tidak ditemukan.');
        }

        $daftarStatus = $this->daftarStatusServis();

        return view(
            'notifikasi.admin.edit-status',
            compact('servis', 'daftarStatus')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | S2-8-a DAN S2-8-b : SIMPAN PERUBAHAN STATUS DAN BUAT NOTIFIKASI
    |--------------------------------------------------------------------------
    */

    public function updateStatus(Request $request, $id)
    {
        $this->cekLevel(['admin']);

        $servis = DB::table('service_requests')
            ->where('id', $id)
            ->first();

        if (!$servis) {
            abort(404, 'Data servis tidak ditemukan.');
        }

        $daftarStatus = $this->daftarStatusServis();

        $validator = Validator::make(
            $request->all(),
            [
                'request_status' => [
                    'required',
                    'string',
                    Rule::in($daftarStatus),
                ],
                'description' => [
                    'nullable',
                    'string',
                    'max:2000',
                ],
            ],
            [
                'request_status.required' => 'Status servis baru wajib dipilih.',
                'request_status.in' => 'Status servis yang dipilih tidak valid.',
                'description.max' => 'Keterangan maksimal 2000 karakter.',
            ]
        );

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput()
                ->with('gagal', 'Perubahan status gagal divalidasi.');
        }

        $statusLama = $servis->request_status;
        $statusBaru = $request->request_status;
        $keterangan = $request->description;

        if ($statusLama === $statusBaru) {
            return redirect()
                ->back()
                ->withInput()
                ->with('gagal', 'Status baru sama dengan status saat ini.');
        }

        try {
            DB::transaction(function () use (
                $id,
                $servis,
                $statusLama,
                $statusBaru,
                $keterangan
            ) {
                /*
                |--------------------------------------------------------------
                | 1. UPDATE STATUS PERMINTAAN SERVIS
                |--------------------------------------------------------------
                */

                DB::table('service_requests')
                    ->where('id', $id)
                    ->update([
                        'request_status' => $statusBaru,
                        'updated_at' => now(),
                    ]);

                /*
                |--------------------------------------------------------------
                | 2. SIMPAN RIWAYAT PERUBAHAN STATUS
                |--------------------------------------------------------------
                */

                DB::table('service_request_status_histories')
                    ->insert([
                        'service_request_id' => $id,
                        'old_status' => $statusLama,
                        'new_status' => $statusBaru,
                        'changed_by' => Auth::id(),
                        'description' => $keterangan,
                        'changed_at' => now(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                /*
                |--------------------------------------------------------------
                | 3. BUAT NOTIFIKASI UNTUK PELANGGAN
                |--------------------------------------------------------------
                */

                $judul = 'Perubahan Status Servis';

                $isi = 'Servis ' . $servis->request_code .
                    ' telah berubah status dari ' .
                    str_replace('_', ' ', $statusLama) .
                    ' menjadi ' .
                    str_replace('_', ' ', $statusBaru) . '.';

                if (!empty($keterangan)) {
                    $isi .= ' Keterangan: ' . $keterangan;
                }

                DB::table('notifications')
                    ->insert([
                        'user_id' => $servis->customer_id,
                        'service_request_id' => $id,
                        'title' => $judul,
                        'message' => $isi,
                        'notification_type' => 'status_servis',
                        'target_url' => url('/notifikasi'),
                        'read_at' => null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
            });

            return redirect()
                ->route('notifikasi.admin.index')
                ->with(
                    'berhasil',
                    'Status servis berhasil diperbarui dan notifikasi berhasil dikirim kepada pelanggan.'
                );

        } catch (\Throwable $e) {
            report($e);

            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'gagal',
                    'Terjadi kesalahan. Status servis dan notifikasi tidak berhasil disimpan.'
                );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | S1-9-a : DAFTAR NOTIFIKASI PELANGGAN
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $this->cekLevel(['pelanggan']);

        $query = DB::table('notifications as n')
            ->leftJoin(
                'service_requests as sr',
                'n.service_request_id',
                '=',
                'sr.id'
            )
            ->where('n.user_id', Auth::id())
            ->select(
                'n.*',
                'sr.request_code',
                'sr.device_category',
                'sr.device_brand',
                'sr.device_model',
                'sr.request_status'
            );

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {
                $q->where('n.title', 'like', "%{$keyword}%")
                    ->orWhere('n.message', 'like', "%{$keyword}%")
                    ->orWhere('sr.request_code', 'like', "%{$keyword}%");
            });
        }

        $notifikasi = $query
            ->orderByDesc('n.created_at')
            ->paginate(10)
            ->withQueryString();

        $jumlahBelumDibaca = DB::table('notifications')
            ->where('user_id', Auth::id())
            ->whereNull('read_at')
            ->count();

        return view(
            'notifikasi.pelanggan.index',
            compact('notifikasi', 'jumlahBelumDibaca')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | S1-9-a : DETAIL NOTIFIKASI DAN TANDAI SUDAH DIBACA
    |--------------------------------------------------------------------------
    */

    public function detail($id)
    {
        $item = DB::table('notifications as n')
            ->leftJoin('service_requests as sr', 'n.service_request_id', '=', 'sr.id')
            ->where('n.id', $id)
            ->where('n.user_id', Auth::id())
            ->select(
                'n.*',
                'sr.request_code',
                'sr.request_status'
            )
            ->first();

        if (!$item) {
            return redirect()
                ->route('notifikasi.index')
                ->with('gagal', 'Notifikasi tidak ditemukan.');
        }

        if (!$item->read_at) {
            DB::table('notifications')
                ->where('id', $id)
                ->where('user_id', Auth::id())
                ->update([
                    'read_at' => now(),
                    'updated_at' => now(),
                ]);

            $item->read_at = now();
        }

        return view('notifikasi.pelanggan.detail', compact('item'));
    }

    /*
    |--------------------------------------------------------------------------
    | API JSON UNTUK DROPDOWN LONCENG DI NAVBAR
    |--------------------------------------------------------------------------
    */

    public function dropdown()
    {
        if (!Auth::check()) {
            return response()->json(['unread' => 0, 'items' => []]);
        }

        $userId = Auth::id();

        $items = DB::table('notifications as n')
            ->leftJoin('service_requests as sr', 'n.service_request_id', '=', 'sr.id')
            ->where('n.user_id', $userId)
            ->orderByDesc('n.created_at')
            ->limit(7)
            ->select(
                'n.id',
                'n.title',
                'n.message',
                'n.notification_type',
                'n.read_at',
                'n.created_at',
                'sr.request_code'
            )
            ->get();

        $unread = DB::table('notifications')
            ->where('user_id', $userId)
            ->whereNull('read_at')
            ->count();

        return response()->json([
            'unread' => $unread,
            'items'  => $items->map(function ($n) {
                return [
                    'id'      => $n->id,
                    'title'   => $n->title,
                    'message' => $n->message,
                    'is_read' => !is_null($n->read_at),
                    'time'    => \Carbon\Carbon::parse($n->created_at)->diffForHumans(),
                    'url'     => route('notifikasi.detail', $n->id),
                ];
            }),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS SATU NOTIFIKASI PELANGGAN
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $this->cekLevel(['pelanggan']);

        DB::table('notifications')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->delete();

        return redirect()
            ->route('notifikasi.index')
            ->with('berhasil', 'Notifikasi berhasil dihapus.');
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS SEMUA NOTIFIKASI PELANGGAN
    |--------------------------------------------------------------------------
    */

    public function destroyAll()
    {
        $this->cekLevel(['pelanggan']);

        DB::table('notifications')
            ->where('user_id', Auth::id())
            ->delete();

        return redirect()
            ->route('notifikasi.index')
            ->with('berhasil', 'Semua notifikasi berhasil dihapus.');
    }
}