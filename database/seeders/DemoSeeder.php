<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

use App\Models\User;
use App\Models\Discipline;
use App\Models\Event;
use App\Models\Training;
use App\Models\Result;
use App\Models\TrainingProposal;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // ===== USERS (jeśli istnieją, nie duplikuj) =====
        $president = User::firstOrCreate(
            ['email' => 'prezes@club.pl'],
            ['name' => 'Prezes', 'password' => Hash::make('password'), 'role' => 'president']
        );

        $coach = User::firstOrCreate(
            ['email' => 'coach@club.pl'],
            ['name' => 'Coach Test', 'password' => Hash::make('password'), 'role' => 'coach']
        );

        $fighter = User::firstOrCreate(
            ['email' => 'fighter@club.pl'],
            ['name' => 'Fighter Test', 'password' => Hash::make('password'), 'role' => 'fighter']
        );

        // ===== DISCIPLINES =====
        $mma = Discipline::firstOrCreate(
            ['name' => 'MMA'],
            ['description' => 'Mixed Martial Arts']
        );

        $boxing = Discipline::firstOrCreate(
            ['name' => 'Boks'],
            ['description' => 'Boks klasyczny']
        );

        // ===== EVENTS =====
        $upcoming = Event::firstOrCreate(
            ['name' => 'Turniej MMA Open'],
            [
                'city' => 'Warszawa',
                'date' => now()->addMonth()->toDateString(),
                'status' => 'upcoming'
            ]
        );

        $finished = Event::firstOrCreate(
            ['name' => 'Gala Boksu'],
            [
                'city' => 'Kraków',
                'date' => now()->subMonth()->toDateString(),
                'status' => 'finished'
            ]
        );

        // ===== TRAININGS (1 grupowy, 1 indywidualny) =====
        $groupTraining = Training::create([
            'room' => 1,
            'date' => now()->addDays(3)->toDateString(),
            'time_from' => '18:00',
            'time_to' => '19:30',
            'discipline_id' => $mma->id,
            'coach_id' => $coach->id,
            'fighter_id' => null,
            'is_group' => true,
            'note' => 'Trening ogólny MMA (plan tylko coach/prezes)',
        ]);

        $privateTraining = Training::create([
            'room' => 2,
            'date' => now()->addDays(4)->toDateString(),
            'time_from' => '17:00',
            'time_to' => '18:00',
            'discipline_id' => $mma->id,
            'coach_id' => $coach->id,
            'fighter_id' => $fighter->id,
            'is_group' => false,
            'note' => 'Indywidualny: praca w parterze (tylko coach/prezes widzi)',
        ]);

        // ===== RESULTS =====
        Result::create([
            'user_id' => $fighter->id,
            'event_id' => $upcoming->id,
            'opponent_name' => 'Jan Kowalski',
            'weight_category' => '77kg',
            'result' => 'win',
        ]);

        Result::create([
            'user_id' => $fighter->id,
            'event_id' => $finished->id,
            'opponent_name' => 'Piotr Nowak',
            'weight_category' => '77kg',
            'result' => 'loss',
        ]);

        // ===== TRAINING PROPOSAL (żeby było co akceptować) =====
        TrainingProposal::create([
            'fighter_id' => $fighter->id,
            'discipline_id' => $boxing->id,
            'date' => now()->addDays(5)->toDateString(),
            'time_from' => '16:00',
            'time_to' => '17:00',
            'note' => 'Proszę o indywidualny boks: praca na tarczach',
            'status' => 'pending',
            'coach_id' => null,
            'training_id' => null,
        ]);
    }
}
