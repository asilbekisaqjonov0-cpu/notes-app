<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Inertia\Inertia;

class NoteController extends Controller
{
    public function index()
    {
        return Inertia::render('notes/index', ['notes' => Note::latest('id')->get()]);
    }

    public function store(Request $request)
    {
        Note::create($request->validate(['body' => 'required|string|max:255']));

        return back();
    }

    public function update(Request $request, Note $note)
    {
        $note->update($request->validate(['body' => 'required|string|max:255']));

        return back();
    }

    public function destroy(Note $note)
    {
        $note->delete();

        return back();
    }
}
