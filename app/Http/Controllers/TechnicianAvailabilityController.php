<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TechnicianAvailabilityController extends Controller
{
    /**
     * Menampilkan daftar ketersediaan teknisi.
     */
    public function index()
    {
        $technicianAvailabilities = DB::table('technician_availabilities')
            ->join(
                'users',
                'technician_availabilities.technician_id',
                '=',
                'users.id'
            )
            ->select(
                'technician_availabilities.*',
                'users.name as technician_name'
            )
            ->orderBy('users.name')
            ->paginate(10);

        return view(
            'admin.technician_availabilities.index',
            compact('technicianAvailabilities')
        );
    }

    /**
     * Menampilkan formulir tambah ketersediaan teknisi.
     */
    public function create()
    {
        $technicians = DB::table('users')
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        return view(
            'admin.technician_availabilities.create',
            compact('technicians')
        );
    }

    /**
     * Menyimpan data ketersediaan teknisi.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'technician_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],

            'availability_status' => [
                'required',
                Rule::in([
                    'tersedia',
                    'sedang_bekerja',
                    'tidak_tersedia',
                ]),
            ],

            'notes' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        DB::table('technician_availabilities')->insert([
            'technician_id' => $validated['technician_id'],
            'availability_status' => $validated['availability_status'],
            'notes' => $validated['notes'] ?? null,
            'updated_by' => Auth::id(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->back()
            ->with('success', 'Ketersediaan teknisi berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit ketersediaan teknisi.
     */
    public function edit(int $id)
    {
        $technicianAvailability = DB::table('technician_availabilities')
            ->where('id', $id)
            ->first();

        abort_if(!$technicianAvailability, 404);

        $technicians = DB::table('users')
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        return view(
            'admin.technician_availabilities.edit',
            compact(
                'technicianAvailability',
                'technicians'
            )
        );
    }

    /**
     * Memperbarui data ketersediaan teknisi.
     */
    public function update(Request $request, int $id)
    {
        $technicianAvailability = DB::table('technician_availabilities')
            ->where('id', $id)
            ->first();

        abort_if(!$technicianAvailability, 404);

        $validated = $request->validate([
            'technician_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],

            'availability_status' => [
                'required',
                Rule::in([
                    'tersedia',
                    'sedang_bekerja',
                    'tidak_tersedia',
                ]),
            ],

            'notes' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        DB::table('technician_availabilities')
            ->where('id', $id)
            ->update([
                'technician_id' => $validated['technician_id'],
                'availability_status' => $validated['availability_status'],
                'notes' => $validated['notes'] ?? null,
                'updated_by' => Auth::id(),
                'updated_at' => now(),
            ]);

        return redirect()
            ->back()
            ->with('success', 'Ketersediaan teknisi berhasil diperbarui.');
    }

    /**
     * Menghapus data ketersediaan teknisi.
     */
    public function destroy(int $id)
    {
        $technicianAvailability = DB::table('technician_availabilities')
            ->where('id', $id)
            ->first();

        abort_if(!$technicianAvailability, 404);

        DB::table('technician_availabilities')
            ->where('id', $id)
            ->delete();

        return redirect()
            ->back()
            ->with('success', 'Ketersediaan teknisi berhasil dihapus.');
    }
}
