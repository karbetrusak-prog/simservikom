<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class Cauth extends Controller
{
    // ==========================================
    // S1-1-a: HALAMAN REGISTRASI PELANGGAN
    // ==========================================

    public function register()
    {
        return view('auth.register');
    }

    // ==========================================
    // PROSES REGISTRASI PELANGGAN
    // ==========================================

    public function storeRegister(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:150|unique:users,email',
            'whatsapp' => 'required|string|max:25',
            'address' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        DB::table('users')->insert([
            'name' => $validated['name'],
            'username' => null,
            'email' => $validated['email'],
            'whatsapp' => $validated['whatsapp'],
            'address' => $validated['address'],
            'password' => Hash::make($validated['password']),
            'level' => 'pelanggan',
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Registrasi berhasil. Silakan login.');
    }

    // ==========================================
    // S1-1-b: HALAMAN LOGIN
    // ==========================================

    public function login()
    {
        return view('auth.login');
    }

    // ==========================================
    // PROSES LOGIN
    // ==========================================

    public function authenticate(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $login = $request->login;

        // Menentukan login menggunakan email atau username
        $field = filter_var($login, FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'username';

        // Mengambil data pengguna
        $user = DB::table('users')
            ->where($field, $login)
            ->first();

        // Memeriksa keberadaan akun dan status aktif
        if (!$user || $user->is_active != 1) {
            return back()
                ->withErrors([
                    'login' => 'Akun tidak ditemukan atau tidak aktif.'
                ])
                ->onlyInput('login');
        }

        // Data autentikasi Laravel
        $credentials = [
            $field => $login,
            'password' => $request->password,
        ];

        // Proses autentikasi
        if (Auth::attempt($credentials)) {

            // Membuat ulang session setelah login
            $request->session()->regenerate();

            // Pengalihan berdasarkan hak akses
            switch (Auth::user()->level) {

                case 'pelanggan':
                    return redirect()->route('dashboard.pelanggan');

                case 'admin':
                    return redirect()->route('dashboard.admin');

                case 'kasir':
                    return redirect('/dashboard-kasir');

                case 'teknisi':
                    return redirect('/dashboard-teknisi');

                case 'pemilik_toko':
                    return redirect()->route('pemilik.dashboard.aktivitas');

                default:

                    Auth::logout();

                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    return redirect()
                        ->route('login')
                        ->withErrors([
                            'login' => 'Hak akses akun tidak dikenali.'
                        ]);
            }
        }

        // Jika password salah
        return back()
            ->withErrors([
                'login' => 'Email/username atau kata sandi salah.'
            ])
            ->onlyInput('login');
    }

    // ==========================================
    // S1-1-c: LOGOUT SISTEM
    // ==========================================

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Anda berhasil keluar dari sistem.');
    }
}
