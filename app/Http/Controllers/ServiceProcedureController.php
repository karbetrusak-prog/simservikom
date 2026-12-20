<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ServiceProcedureController extends Controller
{
    public function index()
    {
        $serviceProcedures = DB::table('service_procedures')
            ->orderBy('sequence_no')
            ->paginate(10);

        return view('admin.service_procedures.index', compact('serviceProcedures'));
    }

    public function create()
    {
        return view('admin.service_procedures.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:180',
            'description' => 'required|string',
            'sequence_no' => 'required|integer|min:1',
            'is_active' => 'required|boolean',
        ]);

        DB::table('service_procedures')->insert([
            ...$validated,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Prosedur layanan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $serviceProcedure = DB::table('service_procedures')
            ->where('id', $id)->first();

        abort_if(!$serviceProcedure, 404);

        return view('admin.service_procedures.edit', compact('serviceProcedure'));
    }

    public function update(Request $request, $id)
    {
        $serviceProcedure = DB::table('service_procedures')
            ->where('id', $id)->first();

        abort_if(!$serviceProcedure, 404);

        $validated = $request->validate([
            'title' => 'required|string|max:180',
            'description' => 'required|string',
            'sequence_no' => 'required|integer|min:1',
            'is_active' => 'required|boolean',
        ]);

        DB::table('service_procedures')->where('id', $id)->update([
            ...$validated,
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Prosedur layanan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $serviceProcedure = DB::table('service_procedures')
            ->where('id', $id)->first();

        abort_if(!$serviceProcedure, 404);

        DB::table('service_procedures')->where('id', $id)->delete();

        return redirect()->back()->with('success', 'Prosedur layanan berhasil dihapus.');
    }
}

