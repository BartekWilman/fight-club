<?php

namespace App\Http\Controllers;

use App\Models\Discipline;
use Illuminate\Http\Request;

class DisciplineController extends Controller
{
    // ===== PUBLIC (guest) =====
    public function publicIndex()
    {
        $disciplines = Discipline::orderBy('name')->get();

        return view('public.disciplines.index', compact('disciplines'));
    }

    // ===== ADMIN (president) =====
    public function index()
    {
        $disciplines = Discipline::orderBy('id', 'desc')->get();

        return view('president.disciplines.index', compact('disciplines'));
    }

    public function create()
    {
        return view('president.disciplines.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:disciplines,name'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        Discipline::create($validated);

        return redirect()->route('president.disciplines.index')
            ->with('status', 'Dyscyplina dodana.');
    }

    public function edit(Discipline $discipline)
    {
        return view('president.disciplines.edit', compact('discipline'));
    }

    public function update(Request $request, Discipline $discipline)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:disciplines,name,' . $discipline->id],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $discipline->update($validated);

        return redirect()->route('president.disciplines.index')
            ->with('status', 'Dyscyplina zaktualizowana.');
    }

    public function destroy(Discipline $discipline)
    {
        $discipline->delete();

        return redirect()->route('president.disciplines.index')
            ->with('status', 'Dyscyplina usunięta.');
    }
}
