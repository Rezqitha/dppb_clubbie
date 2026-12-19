<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use Illuminate\Http\Request;

class OrganizationController extends Controller
{
    public function index()
    {
        return response()->json([
            'data' => Organization::with('divisions')->get()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:UKM,Himpunan',
            'description' => 'required|string',
            'logo_url' => 'nullable|url|max:255',
        ]);

        $organization = Organization::create($validated);

        return response()->json([
            'message' => 'Organisasi berhasil dibuat',
            'data' => $organization,
        ], 201);
    }

    public function show(Organization $organization)
    {
        return response()->json([
            'data' => $organization->load('divisions.members')
        ]);
    }

    public function update(Request $request, Organization $organization)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'category' => 'sometimes|required|in:UKM,Himpunan',
            'description' => 'sometimes|required|string',
            'logo_url' => 'nullable|url|max:255',
        ]);

        $organization->update($validated);

        return response()->json([
            'message' => 'Organisasi berhasil diperbarui',
            'data' => $organization,
        ]);
    }

    public function destroy(Organization $organization)
    {
        $organization->delete();

        return response()->json([
            'message' => 'Organisasi berhasil dihapus'
        ]);
    }
}