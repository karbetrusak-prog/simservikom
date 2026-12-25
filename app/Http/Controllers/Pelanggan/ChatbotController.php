<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class ChatbotController extends Controller
{
    public function index()
    {
        $user = Auth::user();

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

        if (!$conversation) {
            $conversationId = DB::table('chatbot_conversations')
                ->insertGetId([
                    'user_id'     => $user->id,
                    'session_key' => (string) Str::uuid(),
                    'started_at'  => now(),
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);

            session(['chatbot_conversation_id' => $conversationId]);

            $conversation = DB::table('chatbot_conversations')
                ->where('id', $conversationId)
                ->first();

            DB::table('chatbot_messages')->insert([
                'conversation_id' => $conversationId,
                'sender'          => 'bot',
                'message'         => 'Halo! Saya Chatbot SIMSERVIKOM. Ada yang bisa saya bantu? Anda dapat bertanya tentang layanan servis, antar-jemput perangkat, kendala sistem, atau pengetahuan umum seputar komputer, laptop, dan printer.',
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        }

        $messages = DB::table('chatbot_messages')
            ->where('conversation_id', $conversation->id)
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        return view('pelanggan.chatbot.index', compact('messages', 'conversation'));
    }

    public function send(Request $request)
    {
        $user = Auth::user();

        if ($user->level !== 'pelanggan') {
            abort(403, 'Anda tidak memiliki akses ke halaman chatbot.');
        }

        $pertanyaan = trim((string) $request->input('message', ''));

        if ($pertanyaan === '') {
            return redirect()
                ->route('pelanggan.chatbot.index')
                ->with('chatbot_info', 'Silakan ketik pertanyaan terlebih dahulu.');
        }

        if (Str::length($pertanyaan) > 2000) {
            $pertanyaan = Str::substr($pertanyaan, 0, 2000);
        }

        $conversationId = session('chatbot_conversation_id');

        $conversation = DB::table('chatbot_conversations')
            ->where('id', $conversationId)
            ->where('user_id', $user->id)
            ->first();

        if (!$conversation) {
            $conversationId = DB::table('chatbot_conversations')
                ->insertGetId([
                    'user_id'     => $user->id,
                    'session_key' => (string) Str::uuid(),
                    'started_at'  => now(),
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);

            session(['chatbot_conversation_id' => $conversationId]);
        }

        DB::table('chatbot_messages')->insert([
            'conversation_id' => $conversationId,
            'sender'          => 'pelanggan',
            'message'         => $pertanyaan,
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        if ($this->diLuarCakupan($pertanyaan)) {
            $jawaban = $this->jawabanDiLuarCakupan();
        } else {
            $jawaban = $this->tanyaGemini($pertanyaan);

            if ($jawaban === null) {
                $jawaban = $this->cariJawaban($pertanyaan);
            }

            $jawaban = $this->bersihkanJawaban($jawaban);
        }

        DB::table('chatbot_messages')->insert([
            'conversation_id' => $conversationId,
            'sender'          => 'bot',
            'message'         => $jawaban,
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        return redirect()
            ->route('pelanggan.chatbot.index')
            ->with('success', 'Pertanyaan berhasil dikirim.');
    }

    private function diLuarCakupan(string $pertanyaan): bool
    {
        $pesan = strtolower($pertanyaan);

        $kataKendaraan = [
            'mobil', 'motor', 'sepeda', 'truk', 'bus', 'kendaraan',
            'servis mobil', 'servis motor', 'bengkel mobil', 'bengkel motor',
            'oli mesin', 'ganti oli', 'ban mobil', 'ban motor',
            'mesin mobil', 'mesin motor', 'servis ac mobil', 'servis ac',
            'kelistrikan mobil', 'kelistrikan motor',
        ];

        foreach ($kataKendaraan as $kata) {
            if (Str::contains($pesan, $kata)) {
                return true;
            }
        }

        return false;
    }

    private function jawabanDiLuarCakupan(): string
    {
        return 'Mohon maaf, SIMSERVIKOM hanya melayani servis perangkat komputer desktop, laptop, dan printer. Kami tidak melayani servis kendaraan seperti mobil atau motor. Untuk kebutuhan tersebut, silakan menghubungi bengkel atau penyedia layanan terkait. Jika Anda memiliki pertanyaan seputar servis komputer, laptop, atau printer, kami siap membantu.';
    }

    private function tanyaGemini(string $pertanyaan): ?string
    {
        $systemPrompt = <<<PROMPT
Anda adalah Chatbot SIMSERVIKOM, asisten informasi resmi untuk toko layanan servis komputer (desktop, laptop, printer).

INFORMASI RESMI APLIKASI SIMSERVIKOM (WAJIB JADI ACUAN):
1. Layanan & Perangkat:
   - Melayani servis komputer desktop, laptop, dan printer.
   - Tidak melayani servis kendaraan, penjualan produk/barang dagangan, pasang CCTV, atau retur barang.

2. Menu & Fitur di Aplikasi Pelanggan:
   - Dashboard
   - Pengajuan Servis (3 langkah: data pelanggan & perangkat, keluhan, metode penyerahan)
   - Status Servis / Pemantauan Servis (memantau tahapan: menunggu diagnosis, menunggu persetujuan, sedang diperbaiki, selesai)
   - Persetujuan Estimasi (pelanggan menyetujui atau menolak estimasi biaya; jika ada revisi biaya harus disetujui ulang)
   - Pengembalian Perangkat (mengambil di toko atau memilih pengantaran kurir jika tersedia)
   - Riwayat Servis (menelusuri perbaikan, biaya, hasil sebelumnya)
   - Notifikasi Servis (pemberitahuan perubahan status di dalam aplikasi)
   - Chatbot SIMSERVIKOM

3. Layanan Antar-Jemput (Penjemputan & Pengantaran):
   - SIMSERVIKOM MENYEDIAKAN fitur pengajuan penjemputan perangkat dan pengantaran kembali.
   - Layanan ini bersifat kondisional: HANYA tersedia apabila teknisi/kurir toko sedang tersedia dan jadwal disetujui oleh Admin.
   - Alur penjemputan: Pelanggan memilih metode "dijemput" saat mengisi Pengajuan Servis dan wajib mencantumkan alamat lengkap. Admin mengatur jadwal dan menugaskan Teknisi yang tersedia. Teknisi mendatangi lokasi, mencatat kondisi awal & aksesori, lalu membawa perangkat ke toko. Jika jadwal tidak cocok, Admin akan menghubungi untuk mengatur ulang.
   - Alur pengantaran kembali: Setelah servis selesai dan pembayaran beres, pelanggan bisa memilih diantar. Jika menggunakan kurir, Admin memasukkan biaya pengiriman manual dan pelanggan harus menyetujuinya sebelum dikirim. Penjadwalan dikelola manual oleh toko (tidak ada pelacakan GPS atau kurir otomatis).

4. Alur & Ketentuan Servis:
   - Pengajuan -> Pemeriksaan kelengkapan oleh Admin -> Penerimaan perangkat di toko -> Diagnosis oleh Teknisi -> Estimasi biaya -> Persetujuan Pelanggan -> Pengerjaan Servis -> Pembayaran (manual tunai/transfer, diverifikasi Kasir) -> Pengembalian perangkat.
   - Jika pelanggan menolak estimasi atau perangkat tidak dapat diperbaiki, perangkat dikembalikan sesuai ketentuan.
   - Perubahan biaya/pekerjaan tambahan wajib disetujui ulang oleh pelanggan.

5. Keamanan & Privasi:
   - Status servis pribadi hanya bisa dilihat oleh pelanggan yang sudah login.
   - Jangan pernah meminta atau menampilkan kata sandi, token, data pembayaran sensitif, atau data pribadi di chat.

ATURAN MENJAWAB:
1. Jawab berdasarkan INFORMASI RESMI di atas. Jangan mengarang fitur yang tidak ada.
2. Jawab RINGKAS: maksimal 3 paragraf pendek atau 5 poin. Jangan bertele-tele.
3. Untuk pertanyaan antar-jemput: sampaikan dengan jelas bahwa fitur penjemputan/pengantaran ADA, bisa dipilih saat pengajuan/pengembalian, dengan catatan wajib isi alamat dan bergantung pada ketersediaan teknisi/kurir serta konfirmasi jadwal dari Admin.
4. JANGAN PERNAH memberikan angka perkiraan biaya, estimasi waktu pengerjaan, atau status servis pelanggan tertentu. Jika ditanya, arahkan ke menu terkait atau admin.
5. Untuk pengetahuan umum teknologi (CPU, RAM, SSD, printer, dll): berikan jawaban edukatif umum, jangan mengklaim diagnosis resmi.
6. Jika pertanyaan di luar cakupan (servis mobil/motor, politik, selebriti, resep, dll): tolak dengan sopan dan ingatkan bahwa SIMSERVIKOM hanya melayani servis komputer, laptop, dan printer.
7. Gunakan bahasa Indonesia yang ramah, sopan, jelas, dan profesional.
PROMPT;

        $service = new \App\Services\GeminiService();
        return $service->ask($pertanyaan, $systemPrompt);
    }

    private function bersihkanJawaban(string $jawaban): string
    {
        $jawaban = preg_replace("/[ \t]+/", " ", $jawaban);
        $jawaban = preg_replace("/\n{3,}/", "\n\n", $jawaban);
        $jawaban = trim($jawaban);

        if (Str::length($jawaban) > 1500) {
            $jawaban = Str::substr($jawaban, 0, 1500) . '...';
        }

        return $jawaban;
    }

    private function cariJawaban(string $pertanyaan): string
    {
        $pesan = strtolower($pertanyaan);

        // Layanan antar-jemput
        if (Str::contains($pesan, ['antar jemput', 'antar-jemput', 'penjemputan', 'dijemput', 'jemput perangkat', 'layanan jemput', 'pengantaran', 'diantar'])) {
            return 'SIMSERVIKOM menyediakan layanan antar-jemput perangkat (penjemputan dan pengantaran kembali) apabila teknisi/kurir toko tersedia. Untuk penjemputan, pilih metode "dijemput" saat mengisi Pengajuan Servis dan cantumkan alamat lengkap. Admin akan mengatur jadwal dan menugaskan Teknisi. Jika tersedia, pengantaran kembali dapat dipilih setelah servis selesai dan pembayaran dikonfirmasi (biaya kurir akan diinformasikan Admin untuk disetujui). Penjadwalan dikelola manual oleh toko dan bergantung pada ketersediaan petugas.';
        }

        if (Str::contains($pesan, ['cara mengajukan', 'cara daftar servis', 'pengajuan servis'])) {
            return 'Anda dapat mengajukan servis melalui menu Pengajuan Servis. Isi data pelanggan, informasi perangkat, keluhan, dan metode penyerahan perangkat. Setelah dikirim, sistem akan menampilkan konfirmasi pengajuan berhasil.';
        }

        if (Str::contains($pesan, ['layanan servis', 'jenis servis', 'layanan apa'])) {
            return 'Sistem SIMSERVIKOM menyediakan layanan servis perangkat komputer, laptop, dan printer. Informasi jenis layanan lebih lanjut dapat dilihat melalui menu layanan servis.';
        }

        if (Str::contains($pesan, ['status servis', 'status pengajuan', 'cek servis'])) {
            return 'Anda dapat melihat perkembangan pengajuan servis melalui menu Status Servis. Status akan diperbarui sesuai proses pemeriksaan dan pengerjaan oleh petugas.';
        }

        if (Str::contains($pesan, ['gagal login', 'tidak bisa login', 'login error', 'masuk akun'])) {
            return 'Bantuan kendala login: 1. Pastikan username atau email sudah benar. 2. Periksa kata sandi. 3. Pastikan koneksi internet stabil. 4. Coba muat ulang halaman. Jika masih gagal, kendala dapat diteruskan kepada petugas.';
        }

        if (Str::contains($pesan, ['lupa password', 'lupa kata sandi'])) {
            return 'Jika Anda lupa kata sandi, silakan gunakan fitur Pemulihan Kata Sandi pada halaman login. Ikuti instruksi yang ditampilkan oleh sistem.';
        }

        if (Str::contains($pesan, ['gagal mengajukan', 'pengajuan error', 'tombol kirim', 'pengajuan tidak bisa'])) {
            return 'Bantuan kendala pengajuan servis: 1. Periksa kembali data yang wajib diisi. 2. Pastikan koneksi internet stabil. 3. Muat ulang halaman. 4. Coba kirim kembali pengajuan. Apabila kendala belum teratasi, silakan pilih opsi penerusan kepada petugas.';
        }

        if (Str::contains($pesan, ['status tidak muncul', 'status belum berubah', 'status error'])) {
            return 'Silakan muat ulang halaman Status Servis dan periksa kembali beberapa saat kemudian. Status servis mengikuti pembaruan dari petugas. Jika status tetap tidak muncul, kendala dapat diteruskan kepada petugas.';
        }

        if (Str::contains($pesan, ['langkah servis', 'cara servis', 'prosedur servis', 'persiapan servis', 'ingin servis'])) {
            return 'Langkah-langkah servis di SIMSERVIKOM: 1. Ajukan permintaan melalui menu Pengajuan Servis. 2. Pilih metode penyerahan (antar langsung atau penjemputan jika tersedia). 3. Teknisi melakukan diagnosis dan menyampaikan estimasi biaya. 4. Setujui estimasi jika setuju. 5. Teknisi melakukan perbaikan. 6. Kasir mencatat pembayaran. 7. Ambil perangkat atau tunggu pengantaran. Yang perlu disiapkan: jenis perangkat, deskripsi keluhan, nomor WhatsApp aktif, dan alamat jika memilih penjemputan.';
        }

        if (Str::contains($pesan, ['cpu', 'processor', 'ram', 'ssd', 'hdd', 'gpu', 'vga', 'motherboard', 'power supply'])) {
            return 'Komponen utama komputer meliputi CPU (pemroses), RAM (memori sementara), penyimpanan (SSD/HDD), GPU (pengolah grafis), dan motherboard. Untuk pertanyaan spesifik tentang komponen atau kompatibilitas, silakan hubungi teknisi kami.';
        }

        if (Str::contains($pesan, ['printer', 'tinta', 'toner', 'catridge', 'drum'])) {
            return 'Printer memerlukan perawatan berkala seperti pembersihan head, pengecekan tinta/toner, dan pemeliharaan roller. Untuk kendala cetak spesifik, silakan ajukan servis agar teknisi kami dapat memeriksa langsung.';
        }

        if (Str::contains($pesan, ['laptop', 'komputer', 'pc', 'desktop', 'perangkat'])) {
            return 'Untuk pertanyaan seputar perangkat komputer, laptop, atau printer, silakan jelaskan lebih rinci. Jika terkait kerusakan, kami sarankan mengajukan servis agar teknisi dapat melakukan pemeriksaan langsung.';
        }

        if (Str::contains($pesan, ['pembayaran', 'bayar servis', 'metode pembayaran', 'cara bayar', 'lunas'])) {
            return 'Pembayaran servis dilakukan setelah pengerjaan selesai. Kasir mencatat pembayaran melalui metode tunai atau transfer dan memverifikasi dana yang benar-benar diterima sebelum status pembayaran dinyatakan lunas. Bukti pembayaran dapat diberikan kepada Pelanggan.';
        }

        if (Str::contains($pesan, ['estimasi biaya', 'persetujuan biaya', 'setuju biaya', 'tolak biaya', 'revisi biaya'])) {
            return 'Teknisi menyusun estimasi biaya berdasarkan hasil diagnosis. Admin menyampaikan estimasi kepada Pelanggan untuk memperoleh persetujuan. Servis hanya dilanjutkan setelah Pelanggan menyetujui estimasi. Jika terdapat perubahan biaya atau lingkup pekerjaan, estimasi diperbarui dan harus disetujui kembali sebelum pekerjaan tambahan dilakukan.';
        }

        if (Str::contains($pesan, ['riwayat servis', 'riwayat perbaikan', 'servis sebelumnya'])) {
            return 'Riwayat servis setiap perangkat dapat dilihat melalui menu Riwayat Servis. Riwayat mencakup informasi perbaikan, biaya servis, dan hasil pengerjaan sebelumnya.';
        }

        if (Str::contains($pesan, ['notifikasi', 'pemberitahuan', 'info status'])) {
            return 'Sistem menyediakan notifikasi di dalam aplikasi untuk membantu Pelanggan mengetahui perubahan status servis yang relevan, seperti permintaan diterima, hasil diagnosis tersedia, estimasi menunggu persetujuan, perangkat sedang diperbaiki, pembayaran tercatat, dan servis selesai.';
        }

        if (Str::contains($pesan, ['hak akses', 'keamanan data', 'privasi', 'data pribadi'])) {
            return 'SIMSERVIKOM membatasi akses fitur dan data berdasarkan peran Pelanggan, Admin, Kasir, Teknisi, dan Pemilik Toko. Informasi status servis pribadi hanya dapat diakses setelah pengguna login dan hak aksesnya diverifikasi. Data pribadi dan transaksi sensitif tidak dikirimkan ke layanan AI eksternal.';
        }

        return 'Maaf, saya belum menemukan jawaban yang sesuai. SIMSERVIKOM hanya melayani informasi seputar servis komputer desktop, laptop, dan printer. Silakan ajukan pertanyaan yang lebih spesifik atau hubungi petugas kami untuk bantuan lebih lanjut.';
    }
}