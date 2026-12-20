<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ServiceTypeController extends Controller
{
    public function index()
    {
        $serviceTypes = DB::table('service_types')
            ->orderBy('device_category')
            ->orderBy('service_name')
            ->paginate(10);

        return view('admin.service_types.index', compact('serviceTypes'));
    }

    public function create()
    {
        return view('admin.service_types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:service_types,code',
            'device_category' => [
                'required',
                Rule::in(['komputer_desktop', 'laptop', 'printer']),
            ],
            'service_name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'estimated_duration' => 'nullable|string|max:60',
            'estimated_cost' => 'nullable|numeric|min:0',
            'is_active' => 'required|boolean',
        ]);

        DB::table('service_types')->insert([
            ...$validated,
            'estimated_cost' => $validated['estimated_cost'] ?? 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Jenis layanan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $serviceType = DB::table('service_types')->where('id', $id)->first();

        abort_if(!$serviceType, 404);

        return view('admin.service_types.edit', compact('serviceType'));
    }

    public function update(Request $request, $id)
    {
        $serviceType = DB::table('service_types')->where('id', $id)->first();

        abort_if(!$serviceType, 404);

        $validated = $request->validate([
            'code' => [
                'required', 'string', 'max:20',
                Rule::unique('service_types', 'code')->ignore($id),
            ],
            'device_category' => [
                'required',
                Rule::in(['komputer_desktop', 'laptop', 'printer']),
            ],
            'service_name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'estimated_duration' => 'nullable|string|max:60',
            'estimated_cost' => 'nullable|numeric|min:0',
            'is_active' => 'required|boolean',
        ]);

        DB::table('service_types')->where('id', $id)->update([
            ...$validated,
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Jenis layanan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $serviceType = DB::table('service_types')->where('id', $id)->first();

        abort_if(!$serviceType, 404);

        DB::table('service_types')->where('id', $id)->delete();

        return redirect()->back()->with('success', 'Jenis layanan berhasil dihapus.');
    }
}
