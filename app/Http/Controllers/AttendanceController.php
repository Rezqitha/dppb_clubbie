<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        return response()->json(['data' => Attendance::all()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'nullable|integer',
            'member_name' => 'required|string|max:255',
            'attendance_date' => 'required|date',
            'status' => 'nullable|in:Hadir,Izin,Alpa',
        ]);

        $attendance = Attendance::create($validated);

        return response()->json([
            'message' => 'Absensi berhasil ditambahkan',
            'data' => $attendance,
        ], 201);
    }

    public function show(Attendance $attendance)
    {
        return response()->json(['data' => $attendance]);
    }

    public function update(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'event_id' => 'nullable|integer',
            'member_name' => 'sometimes|required|string|max:255',
            'attendance_date' => 'sometimes|required|date',
            'status' => 'nullable|in:Hadir,Izin,Alpa',
        ]);

        $attendance->update($validated);

        return response()->json([
            'message' => 'Absensi berhasil diperbarui',
            'data' => $attendance,
        ]);
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();

        return response()->json(['message' => 'Absensi berhasil dihapus']);
    }
}