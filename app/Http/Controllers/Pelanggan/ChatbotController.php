<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class ChatbotController extends Controller
{
    /**
     * Menampilkan halaman chatbot.
     */
    public function index()
    {
        $user = Auth::user();

        // Pastikan hanya pelanggan yang dapat mengakses chatbot.
        if ($user->level !== 'pelanggan') {
            abort(403, 'Anda tidak memiliki akses ke halaman chatbot.');
        }

        $conversationId = session('chatbot_conversation_id');

        $conversation = null;

        if ($conversationId) {
            $conversation = DB::table('chatbot_conversations')
                ->where('id', $conversationId)
                ->where('user_id', $user->id)
                ->first();
        }

        // Membuat sesi percakapan baru jika belum ada.
        if (!$conversation) {
            $conversationId = DB::table('chatbot_conversations')
                ->insertGetId([
                    'user_id' => $user->id,
                    'session_key' => (string) Str::uuid(),
                    'started_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

            session(['chatbot_conversation_id' => $conversationId]);

            $conversation = DB::table('chatbot_conversations')
                ->where('id', $conversationId)
                ->first();

            // Salam pembuka chatbot.
            DB::table('chatbot_messages')->insert([
                'conversation_id' => $conversationId,
                'sender' => 'bot',
                'message' => 'Halo! Saya Chatbot SIMSERVIKOM. Ada yang bisa saya bantu? Anda dapat bertanya tentang layanan servis atau kendala penggunaan sistem.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $messages = DB::table('chatbot_messages')
            ->where('conversation_id', $conversation->id)
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        return view('pelanggan.chatbot.index', compact(
            'messages',
            'conversation'
        ));
    }

    /**
     * Memproses pertanyaan pelanggan.
     */
    public function send(Request $request)
    {
     $user = Auth::user();

        if ($user->level !== 'pelanggan') {
            abort(403, 'Anda tidak memiliki akses ke halaman chatbot.');
        }

        $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ], [
            'message.required' => 'Silakan masukkan pertanyaan terlebih dahulu.',
            'message.max' => 'Pertanyaan maksimal 2000 karakter.',
        ]);

        $conversationId = session('chatbot_conversation_id');

        $conversation = DB::table('chatbot_conversations')
            ->where('id', $conversationId)
            ->where('user_id', $user->id)
            ->first();

        // Jika sesi percakapan tidak ditemukan, buat sesi baru.
        if (!$conversation) {
            $conversationId = DB::table('chatbot_conversations')
                ->insertGetId([
                    'user_id' => $user->id,
                    'session_key' => (string) Str::uuid(),
                    'started_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

            session(['chatbot_conversation_id' => $conversationId]);
        }

        $pertanyaan = trim($request->message);

        // Menyimpan pesan pelanggan.
        DB::table('chatbot_messages')->insert([
            'conversation_id' => $conversationId,
            'sender' => 'pelanggan',
            'message' => $pertanyaan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Memproses jawaban chatbot.
        $jawaban = $this->cariJawaban($pertanyaan);

        // Menyimpan balasan chatbot.
        DB::table('chatbot_messages')->insert([
            'conversation_id' => $conversationId,
            'sender' => 'bot',
            'message' => $jawaban,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('pelanggan.chatbot.index')
            ->with('success', 'Pertanyaan berhasil dikirim.');
    }

    /**
     * Mencari jawaban berdasarkan pertanyaan pelanggan.
     */
    private function cariJawaban(string $pertanyaan): string
    {
        $pesan = strtolower($pertanyaan);

        // Informasi pengajuan servis.
        if (
            Str::contains($pesan, ['cara mengajukan', 'cara daftar servis', 'pengajuan servis'])
        ) {
            return 'Anda dapat mengajukan servis melalui menu Pengajuan Servis. Isi data pelanggan, informasi perangkat, keluhan, dan metode penyerahan perangkat. Setelah dikirim, sistem akan menampilkan konfirmasi pengajuan berhasil.';
        }

        // Informasi layanan servis.
        if (
            Str::contains($pesan, ['layanan servis', 'jenis servis', 'layanan apa'])
        ) {
            return 'Sistem SIMSERVIKOM menyediakan layanan servis perangkat komputer, laptop, dan printer. Informasi jenis layanan lebih lanjut dapat dilihat melalui menu layanan servis.';
        }

        // Informasi status servis.
        if (
            Str::contains($pesan, ['status servis', 'status pengajuan', 'cek servis'])
        ) {
            return 'Anda dapat melihat perkembangan pengajuan servis melalui menu Status Servis. Status akan diperbarui sesuai proses pemeriksaan dan pengerjaan oleh petugas.';
        }

        // Kendala login.
        if (
            Str::contains($pesan, ['gagal login', 'tidak bisa login', 'login error', 'masuk akun'])
        ) {
            return 'Bantuan kendala login: 1. Pastikan username atau email sudah benar. 2. Periksa kata sandi. 3. Pastikan koneksi internet stabil. 4. Coba muat ulang halaman. Jika masih gagal, kendala dapat diteruskan kepada petugas.';
        }

        // Kendala lupa kata sandi.
        if (
            Str::contains($pesan, ['lupa password', 'lupa kata sandi'])
        ) {
            return 'Jika Anda lupa kata sandi, silakan gunakan fitur Pemulihan Kata Sandi pada halaman login. Ikuti instruksi yang ditampilkan oleh sistem.';
        }

        // Kendala pengajuan servis.
        if (
            Str::contains($pesan, ['gagal mengajukan', 'pengajuan error', 'tombol kirim', 'pengajuan tidak bisa'])
        ) {
            return 'Bantuan kendala pengajuan servis: 1. Periksa kembali data yang wajib diisi. 2. Pastikan koneksi internet stabil. 3. Muat ulang halaman. 4. Coba kirim kembali pengajuan. Apabila kendala belum teratasi, silakan pilih opsi penerusan kepada petugas.';
        }

        // Kendala status servis.
        if (
            Str::contains($pesan, ['status tidak muncul', 'status belum berubah', 'status error'])
        ) {
            return 'Silakan muat ulang halaman Status Servis dan periksa kembali beberapa saat kemudian. Status servis mengikuti pembaruan dari petugas. Jika status tetap tidak muncul, kendala dapat diteruskan kepada petugas.';
        }

        // Mekanisme cadangan.
        return 'Maaf, Chatbot SIMSERVIKOM belum dapat menemukan jawaban yang sesuai dengan pertanyaan Anda. Silakan jelaskan kendala dengan lebih rinci atau teruskan pertanyaan kepada petugas untuk mendapatkan bantuan lebih lanjut.';
    }
}
