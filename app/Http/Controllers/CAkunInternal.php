<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class CAkunInternal extends Controller
{
    // ROLE AKUN INTERNAL
    private array $roles = [
        'admin',
        'kasir',
        'teknisi',
        'pemilik_toko'
    ];

    // ==========================================
    // S2-7-a: MENAMPILKAN DAFTAR AKUN INTERNAL
    // ==========================================

    public function index()
    {
        $akun = DB::table('users')
            ->whereIn('level', $this->roles)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('akun-internal.index', compact('akun'));
    }

    // ==========================================
    // FORM TAMBAH AKUN
    // ==========================================

    public function create()
    {
        return view('akun-internal.form', [
            'mode' => 'tambah',
            'akun' => null,
            'roles' => $this->roles
        ]);
    }

    // ==========================================
    // PROSES TAMBAH AKUN
    // ==========================================

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'whatsapp' => 'required|string|max:20',

            'level' => [
                'required',
                Rule::in($this->roles)
            ],

            'password' => 'required|string|min:8',

            // Di database kolomnya is_active (tinyint 1/0)
            'is_active' => [
                'required',
                'in:0,1'
            ],
        ], [
            'is_active.required' => 'Status akun wajib dipilih.',
            'is_active.in' => 'Status akun tidak valid.',
        ]);

        DB::table('users')->insert([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'whatsapp' => $validated['whatsapp'],
            'password' => Hash::make($validated['password']),
            'level' => $validated['level'],
            'is_active' => (int) $validated['is_active'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('akun-internal.index')
            ->with('success', 'Akun internal berhasil ditambahkan.');
    }

    // ==========================================
    // FORM EDIT AKUN
    // ==========================================

    public function edit(int $id)
    {
        $akun = DB::table('users')
            ->whereIn('level', $this->roles)
            ->where('id', $id)
            ->first();

        abort_if(!$akun, 404, 'Akun tidak ditemukan.');

        return view('akun-internal.form', [
            'mode' => 'edit',
            'akun' => $akun,
            'roles' => $this->roles
        ]);
    }

    // ==========================================
    // PROSES UPDATE AKUN
    // ==========================================

    public function update(Request $request, int $id)
    {
        $akun = DB::table('users')
            ->whereIn('level', $this->roles)
            ->where('id', $id)
            ->first();

        abort_if(!$akun, 404, 'Akun tidak ditemukan.');

        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('users', 'username')->ignore($id)
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($id)
            ],

            'whatsapp' => 'required|string|max:20',

            'level' => [
                'required',
                Rule::in($this->roles)
            ],

            'is_active' => [
                'required',
                'in:0,1'
            ],

            'password' => 'nullable|string|min:8',
        ], [
            'is_active.required' => 'Status akun wajib dipilih.',
            'is_active.in' => 'Status akun tidak valid.',
        ]);

        $dataUpdate = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'whatsapp' => $validated['whatsapp'],
            'level' => $validated['level'],
            'is_active' => (int) $validated['is_active'],
            'updated_at' => now(),
        ];

        if (!empty($validated['password'])) {
            $dataUpdate['password'] = Hash::make($validated['password']);
        }

        DB::table('users')
            ->where('id', $id)
            ->update($dataUpdate);

        return redirect()
            ->route('akun-internal.index')
            ->with('success', 'Data akun berhasil diperbarui.');
    }

    // ==========================================
    // HAPUS AKUN INTERNAL
    // ==========================================

    public function destroy(int $id)
    {
        $akun = DB::table('users')
            ->whereIn('level', $this->roles)
            ->where('id', $id)
            ->first();

        abort_if(!$akun, 404, 'Akun tidak ditemukan.');

        // Tidak boleh menghapus akun sendiri
        if ((int) $akun->id === (int) Auth::id()) {
            return back()->with(
                'error',
                'Anda tidak dapat menghapus akun sendiri.'
            );
        }

        DB::table('users')
            ->where('id', $id)
            ->delete();

        return redirect()
            ->route('akun-internal.index')
            ->with('success', 'Akun berhasil dihapus.');
    }
}