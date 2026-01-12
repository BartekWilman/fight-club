<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    // ===== PUBLIC =====
    public function publicIndex()
    {
        $upcoming = Event::where('status', 'upcoming')
            ->orderBy('date')
            ->get();

        $finished = Event::where('status', 'finished')
            ->orderByDesc('date')
            ->get();

        return view('public.events.index', compact('upcoming', 'finished'));
    }

    // ===== PRESIDENT =====
    public function presidentIndex()
    {
        $events = Event::orderByDesc('date')->get();
        return view('president.events.index', compact('events'));
    }

    public function create()
    {
        return view('president.events.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'city' => ['required', 'string', 'max:100'],
            'date' => ['required', 'date'],
            'status' => ['required', 'in:upcoming,finished'],
        ]);

        Event::create($validated);

        return redirect()->route('president.events.index')
            ->with('status', 'Turniej dodany.');
    }

    public function edit(Event $event)
    {
        return view('president.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'city' => ['required', 'string', 'max:100'],
            'date' => ['required', 'date'],
            'status' => ['required', 'in:upcoming,finished'],
        ]);

        $event->update($validated);

        return redirect()->route('president.events.index')
            ->with('status', 'Turniej zaktualizowany.');
    }

    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route('president.events.index')
            ->with('status', 'Turniej usunięty.');
    }
}
