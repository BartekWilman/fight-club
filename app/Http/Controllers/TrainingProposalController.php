<?php

namespace App\Http\Controllers;

use App\Models\Discipline;
use App\Models\Training;
use App\Models\TrainingProposal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TrainingProposalController extends Controller
{
    // ===== FIGHTER =====
    public function fighterIndex()
    {
        $proposals = TrainingProposal::with(['discipline', 'coach'])
            ->where('fighter_id', Auth::id())
            ->orderByDesc('id')
            ->get();

        return view('fighter.proposals.index', compact('proposals'));
    }

    public function fighterCreate()
    {
        $disciplines = Discipline::orderBy('name')->get();
        return view('fighter.proposals.create', compact('disciplines'));
    }

    public function fighterStore(Request $request)
    {
        $validated = $request->validate([
            'discipline_id' => ['required', 'exists:disciplines,id'],
            'date' => ['required', 'date'],
            'time_from' => ['required'],
            'time_to' => ['required'],
            'note' => ['nullable', 'string', 'max:2000'],
        ]);

        $validated['fighter_id'] = Auth::id();
        $validated['status'] = 'pending';

        TrainingProposal::create($validated);

        return redirect()->route('fighter.proposals.index')->with('status', 'Propozycja wysłana.');
    }

    // ===== COACH =====
    public function coachIndex()
    {
        $pending = TrainingProposal::with(['fighter', 'discipline'])
            ->where('status', 'pending')
            ->orderBy('date')
            ->orderBy('time_from')
            ->get();

        $history = TrainingProposal::with(['fighter', 'discipline'])
            ->whereIn('status', ['accepted', 'rejected'])
            ->where('coach_id', Auth::id())
            ->orderByDesc('id')
            ->get();

        return view('coach.proposals.index', compact('pending', 'history'));
    }

    public function coachAccept(TrainingProposal $proposal)
    {
        // tylko pending
        abort_if($proposal->status !== 'pending', 403);

        // tworzymy trening indywidualny
        $training = Training::create([
            'room' => 1, // na start: zawsze sala 1 (potem zrobimy wybór)
            'date' => $proposal->date,
            'time_from' => $proposal->time_from,
            'time_to' => $proposal->time_to,
            'discipline_id' => $proposal->discipline_id,
            'coach_id' => Auth::id(),
            'fighter_id' => $proposal->fighter_id,
            'is_group' => false,
            'note' => $proposal->note,
        ]);

        $proposal->update([
            'status' => 'accepted',
            'coach_id' => Auth::id(),
            'training_id' => $training->id,
        ]);

        return back()->with('status', 'Propozycja zaakceptowana – utworzono trening indywidualny.');
    }

    public function coachReject(TrainingProposal $proposal)
    {
        abort_if($proposal->status !== 'pending', 403);

        $proposal->update([
            'status' => 'rejected',
            'coach_id' => Auth::id(),
        ]);

        return back()->with('status', 'Propozycja odrzucona.');
    }
}
