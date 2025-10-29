<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ListNote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ListNoteController extends Controller
{
    // 🔹 Show all notes (optionally filter by is_deleted)
    public function index(Request $request)
    {
        $user = Auth::user();
        $isDeleted = $request->query('is_deleted');

        $query = ListNote::where('user_id', $user->user_id);

        if (!is_null($isDeleted)) {
            $query->where('is_deleted', (int)$isDeleted);
        }

        $notes = $query->get();

        return response()->json([
            'total' => $notes->count(),
            'notes' => $notes
        ]);
    }

    // 🔹 Create new note
    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|integer|exists:categories,category_id',
        ]);

        $note = ListNote::create([
            'title' => $validated['title'],
            'user_id' => $user->user_id,
            'category_id' => $validated['category_id'],
        ]);

        return response()->json($note, 201);
    }

    // 🔹 Show one note
    public function show($id)
    {
        $user = Auth::user();

        $note = ListNote::where('user_id', $user->user_id)->find($id);

        if (!$note) {
            return response()->json(['message' => 'Note not found'], 404);
        }

        return response()->json($note);
    }

    // 🔹 Update note title/category
    public function update(Request $request, $id)
    {
        $user = Auth::user();

        $note = ListNote::where('user_id', $user->user_id)->find($id);
        if (!$note) {
            return response()->json(['message' => 'Note not found'], 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'category_id' => 'sometimes|integer|exists:categories,category_id',
        ]);

        $note->update($validated);

        return response()->json($note);
    }

    // 🔹 Soft delete (mark is_deleted = true)
    public function destroy($id)
    {
        $user = Auth::user();

        $note = ListNote::where('user_id', $user->user_id)->find($id);
        if (!$note) {
            return response()->json(['message' => 'Note not found'], 404);
        }

        $note->update(['is_deleted' => true]);

        return response()->json(['message' => 'Note deleted successfully']);
    }
}
