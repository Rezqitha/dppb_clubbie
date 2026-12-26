<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrganizationController extends Controller
{
    // MENAMPILKAN ORGANISASI MILIK MAHASISWA LOGIN
    public function index(Request $request)
    {
        $organizations = $request->user()
            ->organizations()
            ->with('divisions')
            ->latest()
            ->get();

        return response()->json([
            'data' => $organizations,
        ]);
    }

    // MENAMBAHKAN ORGANISASI
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:UKM,Himpunan',
            'description' => 'required|string',
            'logo_url' => 'nullable|url|max:255',
        ]);

        $organization = $request->user()
            ->organizations()
            ->create([
                'name' => $validated['name'],
                'category' => $validated['category'],
                'description' => $validated['description'],
                'logo_url' => $validated['logo_url'] ?? null,
            ]);

        return response()->json([
            'message' => 'Organisasi berhasil ditambahkan.',
            'data' => $organization->load('divisions'),
        ], 201);
    }

    // MENAMPILKAN DETAIL ORGANISASI
    public function show(Request $request, $id)
    {
        $organization = $request->user()
            ->organizations()
            ->with('divisions')
            ->findOrFail($id);

        return response()->json([
            'data' => $organization,
        ]);
    }

    // MEMPERBARUI ORGANISASI
    public function update(Request $request, $id)
    {
        $organization = $request->user()
            ->organizations()
            ->findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'category' => 'sometimes|required|in:UKM,Himpunan',
            'description' => 'sometimes|required|string',
            'logo_url' => 'nullable|url|max:255',
        ]);

        $organization->update($validated);

        return response()->json([
            'message' => 'Organisasi berhasil diperbarui.',
            'data' => $organization->fresh()->load('divisions'),
        ]);
    }

    // MENGHAPUS ORGANISASI
    public function destroy(Request $request, $id)
    {
        $organization = $request->user()
            ->organizations()
            ->findOrFail($id);

        $organization->delete();

        return response()->json([
            'message' => 'Organisasi berhasil dihapus.',
        ]);
    }
}