<?php

namespace App\Http\Controllers;

use App\Models\MeetingNote;
use Illuminate\Http\Request;

class MeetingNoteController extends Controller
{
    public function index()
    {
        return response()->json(['data' => MeetingNote::all()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'nullable|integer',
            'meeting_title' => 'required|string|max:255',
            'meeting_date' => 'required|date',
            'summary' => 'nullable|string',
        ]);

        $note = MeetingNote::create($validated);

        return response()->json([
            'message' => 'Notulensi berhasil dibuat',
            'data' => $note,
        ], 201);
    }

    public function show(MeetingNote $meetingNote)
    {
        return response()->json(['data' => $meetingNote]);
    }

    public function update(Request $request, MeetingNote $meetingNote)
    {
        $validated = $request->validate([
            'event_id' => 'nullable|integer',
            'meeting_title' => 'sometimes|required|string|max:255',
            'meeting_date' => 'sometimes|required|date',
            'summary' => 'nullable|string',
        ]);

        $meetingNote->update($validated);

        return response()->json([
            'message' => 'Notulensi berhasil diperbarui',
            'data' => $meetingNote,
        ]);
    }

    public function destroy(MeetingNote $meetingNote)
    {
        $meetingNote->delete();

        return response()->json(['message' => 'Notulensi berhasil dihapus']);
    }
}