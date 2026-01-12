<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Result;
use App\Models\User;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    // ===== PRESIDENT =====
    public function presidentIndex()
    {
        $results = Result::with(['user', 'event'])
            ->orderByDesc('id')
            ->get();

        return view('president.results.index', compact('results'));
    }

    public function presidentCreate()
    {
        $events = Event::orderByDesc('date')->get();
        $fighters = User::where('role', 'fighter')->orderBy('name')->get();

        return view('president.results.create', compact('events', 'fighters'));
    }

    public function presidentStore(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'event_id' => ['required', 'exists:events,id'],
            'opponent_name' => ['nullable', 'string', 'max:150'],
            'weight_category' => ['required', 'string', 'max:50'],
            'result' => ['required', 'in:win,loss,draw'],
        ]);

        Result::create($validated);

        return redirect()->route('president.results.index')->with('status', 'Wynik dodany.');
    }

    public function presidentEdit(Result $result)
    {
        $result->load(['user', 'event']);
        $events = Event::orderByDesc('date')->get();
        $fighters = User::where('role', 'fighter')->orderBy('name')->get();

        return view('president.results.edit', compact('result', 'events', 'fighters'));
    }

    public function presidentUpdate(Request $request, Result $result)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'event_id' => ['required', 'exists:events,id'],
            'opponent_name' => ['nullable', 'string', 'max:150'],
            'weight_category' => ['required', 'string', 'max:50'],
            'result' => ['required', 'in:win,loss,draw'],
        ]);

        $result->update($validated);

        return redirect()->route('president.results.index')->with('status', 'Wynik zaktualizowany.');
    }

    public function presidentDestroy(Result $result)
    {
        $result->delete();

        return redirect()->route('president.results.index')->with('status', 'Wynik usunięty.');
    }

    // ===== COACH =====
    public function coachIndex()
    {
        $results = Result::with(['user', 'event'])
            ->orderByDesc('id')
            ->get();

        return view('coach.results.index', compact('results'));
    }

    public function coachCreate()
    {
        $events = Event::orderByDesc('date')->get();
        $fighters = User::where('role', 'fighter')->orderBy('name')->get();

        return view('coach.results.create', compact('events', 'fighters'));
    }

    public function coachStore(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'event_id' => ['required', 'exists:events,id'],
            'opponent_name' => ['nullable', 'string', 'max:150'],
            'weight_category' => ['required', 'string', 'max:50'],
            'result' => ['required', 'in:win,loss,draw'],
        ]);

        Result::create($validated);

        return redirect()->route('coach.results.index')->with('status', 'Wynik dodany.');
    }

    // ===== FIGHTER =====
    public function fighterIndex()
    {
        $results = Result::with(['event'])
            ->where('user_id', auth()->id())
            ->orderByDesc('id')
            ->get();

        return view('fighter.results.index', compact('results'));
    }
}
