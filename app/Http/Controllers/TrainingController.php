<?php

namespace App\Http\Controllers;

use App\Models\Discipline;
use App\Models\Training;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class TrainingController extends Controller
{
    // ===== PUBLIC =====
    public function publicIndex()
    {
        $trainings = Training::with(['discipline', 'coach'])
            ->where('is_group', true)
            ->orderBy('date')
            ->orderBy('time_from')
            ->get();

        return view('public.trainings.index', compact('trainings'));
    }

    // ===== PRESIDENT =====
    public function presidentIndex()
    {
        $trainings = Training::with(['discipline', 'coach'])
            ->orderByDesc('date')
            ->orderByDesc('time_from')
            ->get();

        return view('president.trainings.index', compact('trainings'));
    }

    public function presidentCreate()
    {
        $disciplines = Discipline::orderBy('name')->get();
        $coaches = User::where('role', 'coach')->orderBy('name')->get();

        return view('president.trainings.create', compact('disciplines', 'coaches'));
    }

    public function presidentStore(Request $request)
    {
        $validated = $request->validate([
            'room' => ['required', 'integer', 'min:1', 'max:4'],
            'date' => ['required', 'date'],
            'time_from' => ['required'],
            'time_to' => ['required'],
            'discipline_id' => ['required', 'exists:disciplines,id'],
            'coach_id' => ['required', 'exists:users,id'],
            'is_group' => ['required', 'boolean'],
            'note' => ['nullable', 'string', 'max:2000'],
        ]);

        Training::create($validated);

        return redirect()->route('president.trainings.index')->with('status', 'Trening dodany.');
    }

    public function presidentEdit(Training $training)
    {
        $disciplines = Discipline::orderBy('name')->get();
        $coaches = User::where('role', 'coach')->orderBy('name')->get();

        return view('president.trainings.edit', compact('training', 'disciplines', 'coaches'));
    }

    public function presidentUpdate(Request $request, Training $training)
    {
        $validated = $request->validate([
            'room' => ['required', 'integer', 'min:1', 'max:4'],
            'date' => ['required', 'date'],
            'time_from' => ['required'],
            'time_to' => ['required'],
            'discipline_id' => ['required', 'exists:disciplines,id'],
            'coach_id' => ['required', 'exists:users,id'],
            'is_group' => ['required', 'boolean'],
            'note' => ['nullable', 'string', 'max:2000'],
        ]);

        $training->update($validated);

        return redirect()->route('president.trainings.index')->with('status', 'Trening zaktualizowany.');
    }

    public function presidentDestroy(Training $training)
    {
        $training->delete();

        return redirect()->route('president.trainings.index')->with('status', 'Trening usunięty.');
    }

    // ===== COACH =====
    public function coachIndex()
    {
        $trainings = Training::with(['discipline'])
            ->where('coach_id', Auth::id())
            ->orderBy('date')
            ->orderBy('time_from')
            ->get();

        return view('coach.trainings.index', compact('trainings'));
    }

    public function coachUpdateNote(Request $request, Training $training)
    {
        // coach może edytować tylko swoje treningi
        abort_if($training->coach_id !== Auth::id(), 403);

        $validated = $request->validate([
            'note' => ['nullable', 'string', 'max:2000'],
        ]);

        $training->update($validated);

        return back()->with('status', 'Notatka zapisana.');
    }

    // ===== FIGHTER =====
    public function fighterIndex()
    {
        $trainings = Training::with(['discipline', 'coach'])
            ->where(function ($q) {
                $q->where('is_group', true)
                    ->orWhere('fighter_id', Auth::id());
            })
            ->orderBy('date')
            ->orderBy('time_from')
            ->get();

        return view('fighter.trainings.index', compact('trainings'));
    }
}
