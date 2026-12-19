<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        return response()->json([
            'data' => Member::with('division.organization')->get()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nim' => 'required|string|max:30|unique:members,nim',
            'division_id' => 'required|exists:divisions,id',
            'role' => 'required|in:Ketua,Anggota',
            'status' => 'required|in:Aktif,Pasif',
        ]);

        $member = Member::create($validated);

        return response()->json([
            'message' => 'Anggota berhasil ditambahkan',
            'data' => $member,
        ], 201);
    }

    public function show(Member $member)
    {
        return response()->json([
            'data' => $member->load('division.organization')
        ]);
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'nim' => 'sometimes|required|string|max:30|unique:members,nim,' . $member->id,
            'division_id' => 'sometimes|required|exists:divisions,id',
            'role' => 'sometimes|required|in:Ketua,Anggota',
            'status' => 'sometimes|required|in:Aktif,Pasif',
        ]);

        $member->update($validated);

        return response()->json([
            'message' => 'Data anggota berhasil diperbarui',
            'data' => $member,
        ]);
    }

    public function destroy(Member $member)
    {
        $member->delete();

        return response()->json([
            'message' => 'Anggota berhasil dihapus'
        ]);
    }
}