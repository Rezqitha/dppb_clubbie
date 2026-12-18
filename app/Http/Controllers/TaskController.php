<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        return response()->json(['data' => Task::all()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'nullable|integer',
            'title' => 'required|string|max:255',
            'assignee_name' => 'required|string|max:255',
            'due_date' => 'nullable|date',
            'status' => 'nullable|in:Belum,Proses,Selesai',
        ]);

        $task = Task::create($validated);

        return response()->json([
            'message' => 'Task berhasil dibuat',
            'data' => $task,
        ], 201);
    }

    public function show(Task $task)
    {
        return response()->json(['data' => $task]);
    }

    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'event_id' => 'nullable|integer',
            'title' => 'sometimes|required|string|max:255',
            'assignee_name' => 'sometimes|required|string|max:255',
            'due_date' => 'nullable|date',
            'status' => 'nullable|in:Belum,Proses,Selesai',
        ]);

        $task->update($validated);

        return response()->json([
            'message' => 'Task berhasil diperbarui',
            'data' => $task,
        ]);
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return response()->json(['message' => 'Task berhasil dihapus']);
    }
}