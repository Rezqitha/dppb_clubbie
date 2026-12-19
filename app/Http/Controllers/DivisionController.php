<?php

namespace App\Http\Controllers;

use App\Models\Division;
use Illuminate\Http\Request;

class DivisionController extends Controller
{
    public function index()
    {
        return response()->json([
            'data' => Division::with('organization', 'members')->get()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'organization_id' => 'required|exists:organizations,id',
            'division_name' => 'required|string|max:255',
            'coordinator_name' => 'required|string|max:255',
        ]);

        $division = Division::create($validated);

        return response()->json([
            'message' => 'Divisi berhasil dibuat',
            'data' => $division,
        ], 201);
    }

    public function show(Division $division)
    {
        return response()->json([
            'data' => $division->load('organization', 'members')
        ]);
    }

    public function update(Request $request, Division $division)
    {
        $validated = $request->validate([
            'organization_id' => 'sometimes|required|exists:organizations,id',
            'division_name' => 'sometimes|required|string|max:255',
            'coordinator_name' => 'sometimes|required|string|max:255',
        ]);

        $division->update($validated);

        return response()->json([
            'message' => 'Divisi berhasil diperbarui',
            'data' => $division,
        ]);
    }

    public function destroy(Division $division)
    {
        $division->delete();

        return response()->json([
            'message' => 'Divisi berhasil dihapus'
        ]);
    }
}