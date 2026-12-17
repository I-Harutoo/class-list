<?php

namespace App\Http\Controllers;

use App\Models\TimetableEntry;

class TimetableEntryController extends Controller
{
    public function index()
    {
        $entries = TimetableEntry::orderBy('day')
            ->orderBy('period')
            ->get();

        return view('entries', compact('entries'));
    }

    public function create()
    {
        return view('entries.create');
    }

    public function store()
    {
        $validated = request()->validate([
            'day' => ['required', 'integer', 'between:1,7'],
            'period' => ['required', 'integer', 'between:1,255'],
            'title' => ['required', 'string', 'max:255'],
            'room' => ['nullable', 'string', 'max:255'],
        ]);

        TimetableEntry::create($validated);

        return redirect()->route('entries.index');
    }

    public function edit($id)
    {
        $entry = TimetableEntry::findOrFail($id);

        return view('entries.edit', compact('entry'));
    }

    public function update($id)
    {
        $validated = request()->validate([
            'day' => ['required', 'integer', 'between:1,7'],
            'period' => ['required', 'integer', 'between:1,255'],
            'title' => ['required', 'string', 'max:255'],
            'room' => ['nullable', 'string', 'max:255'],
        ]);

        $entry = TimetableEntry::findOrFail($id);

        $entry->update($validated);

        return redirect()->route('entries.index');
    }

    public function destroy($id)
    {
        $entry = TimetableEntry::findOrFail($id);

        $entry->delete();

        return redirect()->route('entries.index');
    }
}