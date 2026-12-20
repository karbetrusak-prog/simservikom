<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CPenugasanTeknisiController extends Controller
{
    // ==========================================
    // PEMERIKSAAN HAK AKSES
    // ==========================================

    private function cekAdmin()
    {
        if (!Auth::check() || Auth::user()->level !== 'admin') {
            abort(403, 'Akses hanya untuk Admin.');
        }
    }

    private function cekTeknisi()
    {
        if (!Auth::check() || Auth::user()->level !== 'teknisi') {
            abort(403, 'Akses hanya untuk Teknisi.');
        }
    }

    // ==========================================
    // S2-4-a: DATA KEAHLIAN DAN KETERSEDIAAN
    // ==========================================

    public function dataTeknisi(Request $request)
    {
        $this->cekAdmin();

        $query = DB::table('users as u')
            ->leftJoin(
                'technician_skills as ts',
                'ts.technician_id',
                '=',
                'u.id'
            )
            ->leftJoin(
                'technician_availabilities as ta',
                'ta.technician_id',
                '=',
                'u.id'
            )
            ->where('u.level', 'teknisi')
            ->select(
                'u.id',
                'u.name',
                'u.email',
                'ta.availability_status',
                'ta.notes'
            )
            ->selectRaw(
                'GROUP_CONCAT(DISTINCT ts.skill_name SEPARATOR ", ") as keahlian'
            )
            ->selectRaw("
                (
                    SELECT COUNT(*)
                    FROM service_assignments sa
                    WHERE sa.technician_id = u.id
                    AND sa.assignment_status NOT IN ('selesai','dibatalkan')
                ) as jumlah_penugasan
            ")
            ->groupBy(
                'u.id',
                'u.name',
                'u.email',
                'ta.availability_status',
                'ta.notes'
            );

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('u.name', 'like', "%{$cari}%")
                    ->orWhere('ts.skill_name', 'like', "%{$cari}%");
            });
        }

        $teknisi = $query
            ->orderBy('u.name')
            ->get();

        return view(
            'penugasan-teknisi.data-teknisi.index',
            compact('teknisi')
        );
    }

    // ==========================================
    // DETAIL KEAHLIAN TEKNISI
    // ==========================================

    

public function detailTeknisi($id)
{
    $this->cekAdmin();

    // Mengambil data teknisi
    $teknisi = DB::table('users as u')
        ->leftJoin(
            'technician_availabilities as ta',
            'ta.technician_id',
            '=',
            'u.id'
        )
        ->where('u.id', $id)
        ->where('u.level', 'teknisi')
        ->select(
            'u.id',
            'u.name',
            'u.email',
            'u.whatsapp',
            'ta.availability_status',
            'ta.notes as availability_notes'
        )
        ->first();

    if (!$teknisi) {
        abort(404);
    }

    // Mengambil data keahlian teknisi
    $keahlian = DB::table('technician_skills')
        ->where('technician_id', $id)
        ->get();

    // Mengambil riwayat penugasan teknisi
    $penugasan = DB::table('service_assignments as sa')
        ->join(
            'service_requests as sr',
            'sr.id',
            '=',
            'sa.service_request_id'
        )
        ->where('sa.technician_id', $id)
        ->select(
            'sa.*',
            'sr.request_code',
            'sr.device_category',
            'sr.device_brand',
            'sr.device_model'
        )
        ->orderByDesc('sa.assigned_at')
        ->get();

    // Menghitung jumlah penugasan yang masih aktif
    $penugasanAktif = $penugasan
        ->whereNotIn('assignment_status', ['selesai', 'dibatalkan'])
        ->count();

    return view(
        'penugasan-teknisi.data-teknisi.detail',
        compact(
            'teknisi',
            'keahlian',
            'penugasan',
            'penugasanAktif'
        )
    );
}

    // ==========================================
    // S2-4-b: FORM PENETAPAN TEKNISI
    // ==========================================

    public function penetapan()
    {
        $this->cekAdmin();

        $permintaan = DB::table('service_requests as sr')
            ->join('users as u', 'u.id', '=', 'sr.customer_id')
            ->leftJoin('service_assignments as sa', function ($join) {
                $join->on('sa.service_request_id', '=', 'sr.id')
                    ->whereNotIn('sa.assignment_status', [
                        'selesai',
                        'dibatalkan'
                    ]);
            })
            ->where('sr.request_status', 'menunggu_penugasan')
            ->whereNull('sa.id')
            ->select(
                'sr.id',
                'sr.request_code',
                'sr.device_category',
                'sr.device_brand',
                'sr.device_model',
                'sr.customer_complaint',
                'u.name as nama_pelanggan'
            )
            ->orderByDesc('sr.id')
            ->get();

        $teknisi = DB::table('users as u')
            ->leftJoin(
                'technician_skills as ts',
                'ts.technician_id',
                '=',
                'u.id'
            )
            ->leftJoin(
                'technician_availabilities as ta',
                'ta.technician_id',
                '=',
                'u.id'
            )
            ->where('u.level', 'teknisi')
            ->where(function ($q) {
                $q->whereNull('ta.availability_status')
                    ->orWhere('ta.availability_status', 'tersedia');
            })
            ->select(
                'u.id',
                'u.name',
                'ta.availability_status'
            )
            ->selectRaw(
                'GROUP_CONCAT(DISTINCT ts.skill_name SEPARATOR ", ") as keahlian'
            )
            ->groupBy(
                'u.id',
                'u.name',
                'ta.availability_status'
            )
            ->orderBy('u.name')
            ->get();

        return view(
            'penugasan-teknisi.penetapan.index',
            compact('permintaan', 'teknisi')
        );
    }

    // ==========================================
    // SIMPAN PENETAPAN TEKNISI
    // ==========================================

    public function simpanPenetapan(Request $request)
    {
        $this->cekAdmin();

        $request->validate([
            'service_request_id' => 'required|exists:service_requests,id',
            'technician_id' => 'required|exists:users,id',
            'notes' => 'nullable|string|max:1000',
        ]);

        DB::beginTransaction();

        try {
            $permintaan = DB::table('service_requests')
                ->where('id', $request->service_request_id)
                ->where('request_status', 'menunggu_penugasan')
                ->lockForUpdate()
                ->first();

            if (!$permintaan) {
                DB::rollBack();

                return back()->with('status', [
                    'judul' => 'Tidak dapat ditetapkan',
                    'pesan' => 'Permintaan servis tidak tersedia atau sudah ditugaskan.',
                    'icon' => 'warning'
                ]);
            }

            $teknisi = DB::table('users')
                ->where('id', $request->technician_id)
                ->where('level', 'teknisi')
                ->first();

            if (!$teknisi) {
                DB::rollBack();

                return back()->with('status', [
                    'judul' => 'Teknisi tidak valid',
                    'pesan' => 'Akun yang dipilih bukan akun teknisi.',
                    'icon' => 'error'
                ]);
            }

            $ketersediaan = DB::table('technician_availabilities')
                ->where('technician_id', $teknisi->id)
                ->first();

            if (
                $ketersediaan &&
                $ketersediaan->availability_status !== 'tersedia'
            ) {
                DB::rollBack();

                return back()->with('status', [
                    'judul' => 'Teknisi tidak tersedia',
                    'pesan' => 'Silakan pilih teknisi yang tersedia.',
                    'icon' => 'warning'
                ]);
            }

            $sudahDitugaskan = DB::table('service_assignments')
                ->where('service_request_id', $permintaan->id)
                ->whereNotIn('assignment_status', [
                    'selesai',
                    'dibatalkan'
                ])
                ->exists();

            if ($sudahDitugaskan) {
                DB::rollBack();

                return back()->with('status', [
                    'judul' => 'Penugasan sudah ada',
                    'pesan' => 'Permintaan servis ini sudah memiliki teknisi.',
                    'icon' => 'warning'
                ]);
            }

            $waktu = now();

            DB::table('service_assignments')->insert([
                'service_request_id' => $permintaan->id,
                'technician_id' => $teknisi->id,
                'assigned_by' => Auth::id(),
                'assigned_at' => $waktu,
                'assignment_status' => 'ditugaskan',
                'notes' => $request->notes,
                'created_at' => $waktu,
                'updated_at' => $waktu,
            ]);

            DB::table('service_requests')
                ->where('id', $permintaan->id)
                ->update([
                    'request_status' => 'diterima',
                    'updated_at' => $waktu,
                ]);

            // NOTIFIKASI UNTUK TEKNISI

            if (Schema::hasTable('notifications')) {
                DB::table('notifications')->insert([
                    'user_id' => $teknisi->id,
                    'service_request_id' => $permintaan->id,
                    'title' => 'Penugasan Servis Baru',
                    'message' => 'Anda mendapatkan penugasan servis nomor ' .
                        $permintaan->request_code . '.',
                    'notification_type' => 'penugasan_teknisi',
                    'target_url' => route('penugasan-teknisi.tugas.index'),
                    'read_at' => null,
                    'created_at' => $waktu,
                    'updated_at' => $waktu,
                ]);
            }

            DB::commit();

            return redirect()
                ->route('penugasan-teknisi.penetapan')
                ->with('status', [
                    'judul' => 'Berhasil!',
                    'pesan' => 'Teknisi berhasil ditetapkan untuk permintaan servis.',
                    'icon' => 'success'
                ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);

            return back()->with('status', [
                'judul' => 'Gagal!',
                'pesan' => 'Penetapan teknisi gagal. Periksa kembali data dan struktur database.',
                'icon' => 'error'
            ]);
        }
    }

    // ==========================================
    // S2-4-c: DAFTAR JADWAL SERVIS
    // ==========================================

    public function jadwal()
    {
        $this->cekAdmin();

        $jadwal = DB::table('service_assignments as sa')
            ->join(
                'service_requests as sr',
                'sr.id',
                '=',
                'sa.service_request_id'
            )
            ->join('users as u', 'u.id', '=', 'sa.technician_id')
            ->join('users as p', 'p.id', '=', 'sr.customer_id')
            ->select(
                'sa.*',
                'sr.request_code',
                'sr.device_category',
                'sr.device_brand',
                'sr.device_model',
                'sr.customer_complaint',
                'p.name as nama_pelanggan',
                'u.name as nama_teknisi'
            )
            ->whereNotIn('sa.assignment_status', [
                'selesai',
                'dibatalkan'
            ])
            ->orderByDesc('sa.assigned_at')
            ->get();

        return view(
            'penugasan-teknisi.jadwal.index',
            compact('jadwal')
        );
    }

    // ==========================================
    // FORM EDIT JADWAL
    // ==========================================

    public function formJadwal($id)
    {
        $this->cekAdmin();

        $jadwal = DB::table('service_assignments as sa')
            ->join(
                'service_requests as sr',
                'sr.id',
                '=',
                'sa.service_request_id'
            )
            ->join('users as u', 'u.id', '=', 'sa.technician_id')
            ->join('users as p', 'p.id', '=', 'sr.customer_id')
            ->where('sa.id', $id)
            ->select(
                'sa.*',
                'sr.request_code',
                'sr.device_category',
                'sr.device_brand',
                'sr.device_model',
                'sr.customer_complaint',
                'p.name as nama_pelanggan',
                'u.name as nama_teknisi'
            )
            ->first();

        if (!$jadwal) {
            abort(404);
        }

        return view(
            'penugasan-teknisi.jadwal.form',
            compact('jadwal')
        );
    }

    // ==========================================
    // SIMPAN JADWAL PEMERIKSAAN DAN PENGERJAAN
    // ==========================================

    public function simpanJadwal(Request $request, $id)
    {
        $this->cekAdmin();

        $request->validate([
            'scheduled_start' => 'required|date',
            'scheduled_end' => 'required|date|after:scheduled_start',
            'notes' => 'nullable|string|max:1000',
        ]);

        DB::beginTransaction();

        try {
            $penugasan = DB::table('service_assignments')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$penugasan) {
                abort(404);
            }

            if (in_array($penugasan->assignment_status, [
                'selesai',
                'dibatalkan'
            ])) {
                DB::rollBack();

                return back()->with('status', [
                    'judul' => 'Jadwal tidak dapat diubah',
                    'pesan' => 'Penugasan sudah selesai atau dibatalkan.',
                    'icon' => 'warning'
                ]);
            }

            // PEMERIKSAAN BENTROK JADWAL

            $bentrok = DB::table('service_assignments')
                ->where('technician_id', $penugasan->technician_id)
                ->where('id', '!=', $id)
                ->whereNotIn('assignment_status', [
                    'selesai',
                    'dibatalkan'
                ])
                ->whereNotNull('scheduled_start')
                ->whereNotNull('scheduled_end')
                ->where('scheduled_start', '<', $request->scheduled_end)
                ->where('scheduled_end', '>', $request->scheduled_start)
                ->exists();

            if ($bentrok) {
                DB::rollBack();

                return back()->with('status', [
                    'judul' => 'Jadwal berbenturan!',
                    'pesan' => 'Teknisi memiliki jadwal lain pada waktu tersebut.',
                    'icon' => 'warning'
                ]);
            }

            DB::table('service_assignments')
                ->where('id', $id)
                ->update([
                    'scheduled_start' => $request->scheduled_start,
                    'scheduled_end' => $request->scheduled_end,
                    'notes' => $request->notes,
                    'updated_at' => now(),
                ]);

            DB::commit();

            return redirect()
                ->route('penugasan-teknisi.jadwal')
                ->with('status', [
                    'judul' => 'Jadwal berhasil disimpan!',
                    'pesan' => 'Jadwal pemeriksaan dan pengerjaan berhasil diperbarui.',
                    'icon' => 'success'
                ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);

            return back()->with('status', [
                'judul' => 'Gagal menyimpan jadwal!',
                'pesan' => 'Terjadi kesalahan saat menyimpan jadwal.',
                'icon' => 'error'
            ]);
        }
    }

    // ==========================================
    // S4-1-a: DAFTAR TUGAS TEKNISI
    // ==========================================

    public function tugasTeknisi(Request $request)
    {
        $this->cekTeknisi();

        $query = DB::table('service_assignments as sa')
            ->join(
                'service_requests as sr',
                'sr.id',
                '=',
                'sa.service_request_id'
            )
            ->join('users as p', 'p.id', '=', 'sr.customer_id')
            ->where('sa.technician_id', Auth::id())
            ->select(
                'sa.*',
                'sr.request_code',
                'sr.device_category',
                'sr.device_brand',
                'sr.device_model',
                'sr.customer_complaint',
                'sr.request_status',
                'p.name as nama_pelanggan'
            );

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('sr.request_code', 'like', "%{$cari}%")
                    ->orWhere('p.name', 'like', "%{$cari}%")
                    ->orWhere('sr.device_brand', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('sa.assignment_status', $request->status);
        }

        $tugas = $query
            ->orderByDesc('sa.assigned_at')
            ->get();

        return view(
            'penugasan-teknisi.tugas-teknisi.index',
            compact('tugas')
        );
    }

    // ==========================================
    // DETAIL TUGAS TEKNISI
    // ==========================================

    public function detailTugas($id)
    {
        $this->cekTeknisi();

        $tugas = DB::table('service_assignments as sa')
            ->join(
                'service_requests as sr',
                'sr.id',
                '=',
                'sa.service_request_id'
            )
            ->join('users as p', 'p.id', '=', 'sr.customer_id')
            ->where('sa.id', $id)
            ->where('sa.technician_id', Auth::id())
            ->select(
                'sa.*',
                'sr.request_code',
                'sr.device_category',
                'sr.device_brand',
                'sr.device_model',
                'sr.serial_number',
                'sr.customer_complaint',
                'sr.request_method',
                'sr.request_status',
                'p.name as nama_pelanggan',
                'p.whatsapp as whatsapp',
                'p.address as alamat_pelanggan'
            )
            ->first();

        if (!$tugas) {
            abort(404);
        }

        return view(
            'penugasan-teknisi.tugas-teknisi.detail',
            compact('tugas')
        );
    }
}
