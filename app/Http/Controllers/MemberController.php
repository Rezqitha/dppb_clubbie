<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    // Memastikan divisi berada di organisasi milik mahasiswa login.
    private function checkDivisionOwnership(
        Request $request,
        Division $division
    ): void {
        $owned = $request->user()
            ->organizations()
            ->whereHas('divisions', function ($query) use ($division) {
                $query->where('divisions.id', $division->id);
            })
            ->exists();

        abort_unless($owned, 404, 'Divisi tidak ditemukan.');
    }

    // Menampilkan jabatan mahasiswa sendiri.
    public function index(Request $request, Division $division)
    {
        $this->checkDivisionOwnership($request, $division);

        $members = $division->members()
            ->where('nim', $request->user()->nim)
            ->get();

        return response()->json([
            'data' => $members,
        ]);
    }

    // Menambahkan jabatan mahasiswa sendiri.
    public function store(Request $request, Division $division)
    {
        $this->checkDivisionOwnership($request, $division);

        $validated = $request->validate([
            'role' => 'required|string|max:255',
            'status' => 'sometimes|in:Aktif,Pasif',
        ]);

        $user = $request->user();

        $existing = $division->members()
            ->where('nim', $user->nim)
            ->exists();

        if ($existing) {
            return response()->json([
                'message' => 'Kamu sudah memiliki jabatan pada divisi ini.',
            ], 422);
        }

        $member = $division->members()->create([
            'name' => $user->name,
            'nim' => $user->nim,
            'role' => $validated['role'],
            'status' => $validated['status'] ?? 'Aktif',
        ]);

        return response()->json([
            'message' => 'Jabatan berhasil ditambahkan.',
            'data' => $member,
        ], 201);
    }

    // Menampilkan detail jabatan sendiri.
    public function show(
        Request $request,
        Division $division,
        Member $member
    ) {
        $this->checkDivisionOwnership($request, $division);

        abort_unless(
            $member->division_id === $division->id &&
            $member->nim === $request->user()->nim,
            404,
            'Data jabatan tidak ditemukan.'
        );

        return response()->json([
            'data' => $member,
        ]);
    }

    // Mengubah jabatan sendiri.
    public function update(
        Request $request,
        Division $division,
        Member $member
    ) {
        $this->checkDivisionOwnership($request, $division);

        abort_unless(
            $member->division_id === $division->id &&
            $member->nim === $request->user()->nim,
            404,
            'Data jabatan tidak ditemukan.'
        );

        $validated = $request->validate([
            'role' => 'sometimes|required|string|max:255',
            'status' => 'sometimes|required|in:Aktif,Pasif',
        ]);

        $member->update($validated);

        return response()->json([
            'message' => 'Jabatan berhasil diperbarui.',
            'data' => $member->fresh(),
        ]);
    }

    // Menghapus jabatan sendiri.
    public function destroy(
        Request $request,
        Division $division,
        Member $member
    ) {
        $this->checkDivisionOwnership($request, $division);

        abort_unless(
            $member->division_id === $division->id &&
            $member->nim === $request->user()->nim,
            404,
            'Data jabatan tidak ditemukan.'
        );

        $member->delete();

        return response()->json([
            'message' => 'Jabatan berhasil dihapus.',
        ]);
    }
}