<?php

namespace App\Http\Controllers;

use App\Models\Division;
use Illuminate\Http\Request;

class DivisionController extends Controller
{
    // MENAMPILKAN SEMUA DIVISI MILIK MAHASISWA LOGIN
    public function index(Request $request)
    {
        $divisions = Division::whereHas('organization', function ($query) use ($request) {
            $query->where('user_id', $request->user()->id);
        })
            ->with('organization')
            ->latest()
            ->get();

        return response()->json([
            'data' => $divisions,
        ]);
    }

    // MENAMBAHKAN DIVISI
    public function store(Request $request)
    {
        $validated = $request->validate([
            'organization_id' => 'required|integer|exists:organizations,id',
            'division_name' => 'required|string|max:255',
        ]);

        $organization = $request->user()
            ->organizations()
            ->find($validated['organization_id']);

        if (!$organization) {
            return response()->json([
                'message' => 'Organisasi tidak ditemukan atau bukan milik akun Anda.',
            ], 403);
        }

        $division = $organization->divisions()->create([
            'division_name' => $validated['division_name'],
        ]);

        return response()->json([
            'message' => 'Divisi berhasil ditambahkan.',
            'data' => $division->load('organization'),
        ], 201);
    }

    // MENAMPILKAN DETAIL DIVISI
    public function show(Request $request, $id)
    {
        $division = Division::whereHas('organization', function ($query) use ($request) {
            $query->where('user_id', $request->user()->id);
        })
            ->with('organization')
            ->findOrFail($id);

        return response()->json([
            'data' => $division,
        ]);
    }

    // MEMPERBARUI DIVISI
    public function update(Request $request, $id)
    {
        $division = Division::whereHas('organization', function ($query) use ($request) {
            $query->where('user_id', $request->user()->id);
        })->findOrFail($id);

        $validated = $request->validate([
            'division_name' => 'sometimes|required|string|max:255',
        ]);

        $division->update($validated);

        return response()->json([
            'message' => 'Divisi berhasil diperbarui.',
            'data' => $division->fresh()->load('organization'),
        ]);
    }

    // MENGHAPUS DIVISI
    public function destroy(Request $request, $id)
    {
        $division = Division::whereHas('organization', function ($query) use ($request) {
            $query->where('user_id', $request->user()->id);
        })->findOrFail($id);

        $division->delete();

        return response()->json([
            'message' => 'Divisi berhasil dihapus.',
        ]);
    }
}