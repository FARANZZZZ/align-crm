<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'body' => 'required|string',
            'notable_type' => 'required|string',
            'notable_id' => 'required|integer',
        ]);

        $modelClass = 'App\\Models\\' . $validated['notable_type'];
        $notable = $modelClass::findOrFail($validated['notable_id']);

        if ($notable->user_id !== auth()->id()) {
            abort(403);
        }

        $notable->notes()->create([
            'user_id' => auth()->id(),
            'body' => $validated['body'],
        ]);

        return back()->with('success', 'Note added.');
    }

    public function destroy(Note $note)
    {
        $this->authorize('delete', $note);
        $note->delete();
        return back()->with('success', 'Note removed.');
    }
}
