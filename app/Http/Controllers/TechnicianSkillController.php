<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TechnicianSkillController extends Controller
{
    public function index()
    {
        $technicianSkills = DB::table('technician_skills')
            ->join('users', 'technician_skills.technician_id', '=', 'users.id')
            ->select(
                'technician_skills.*',
                'users.name as technician_name'
            )
            ->orderBy('users.name')
            ->paginate(10);

        return view('admin.technician_skills.index', compact('technicianSkills'));
    }

    public function create()
    {
        $technicians = DB::table('users')
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        return view('admin.technician_skills.create', compact('technicians'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'technician_id' => 'required|integer|exists:users,id',
            'skill_name' => 'required|string|max:120',
            'skill_description' => 'nullable|string',
        ]);

        DB::table('technician_skills')->insert([
            ...$validated,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Keahlian teknisi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $technicianSkill = DB::table('technician_skills')
            ->where('id', $id)->first();

        abort_if(!$technicianSkill, 404);

        $technicians = DB::table('users')
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        return view('admin.technician_skills.edit', compact(
            'technicianSkill',
            'technicians'
        ));
    }

    public function update(Request $request, $id)
    {
        $technicianSkill = DB::table('technician_skills')
            ->where('id', $id)->first();

        abort_if(!$technicianSkill, 404);

        $validated = $request->validate([
            'technician_id' => 'required|integer|exists:users,id',
            'skill_name' => 'required|string|max:120',
            'skill_description' => 'nullable|string',
        ]);

        DB::table('technician_skills')->where('id', $id)->update([
            ...$validated,
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Keahlian teknisi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $technicianSkill = DB::table('technician_skills')
            ->where('id', $id)->first();

        abort_if(!$technicianSkill, 404);

        DB::table('technician_skills')->where('id', $id)->delete();

        return redirect()->back()->with('success', 'Keahlian teknisi berhasil dihapus.');
    }
}
