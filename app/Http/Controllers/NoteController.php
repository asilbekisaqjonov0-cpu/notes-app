<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class NoteController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('notes/index', ['notes' => Note::latest('id')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Note::create($request->validate(['body' => 'required|string|max:255']));

        return back();
    }

    public function update(Request $request, Note $note): RedirectResponse
    {
        $note->update($request->validate(['body' => 'required|string|max:255']));

        return back();
    }

    public function destroy(Note $note): RedirectResponse
    {
        $note->delete();

        return back();
    }
}
