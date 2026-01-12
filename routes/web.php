<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Models\User;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DisciplineController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\TrainingProposalController;
use App\Http\Controllers\President\UserController as PresidentUserController;

/*
|--------------------------------------------------------------------------
| DEV / pomocnicze
|--------------------------------------------------------------------------
*/

Route::get('/dev-logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('dev.logout');

/*
|--------------------------------------------------------------------------
| Public (bez sidebara)
|--------------------------------------------------------------------------
| WAŻNE: Route::view('/') nie przekazuje danych => miałeś 500 na $coaches.
*/
Route::get('/', function () {
    $coaches = User::query()
        ->where('role', 'coach')
        ->orderBy('name')
        ->get();

    return view('home', compact('coaches'));
})->name('home');

Route::get('/disciplines', [DisciplineController::class, 'publicIndex'])->name('disciplines.public');
Route::get('/events',      [EventController::class, 'publicIndex'])->name('events.public');
Route::get('/trainings',   [TrainingController::class, 'publicIndex'])->name('trainings.public');

/*
|--------------------------------------------------------------------------
| Role "home" (zamiast zbędnych paneli /fighter /coach /president)
|--------------------------------------------------------------------------
| Dzięki temu /fighter istnieje, ale robi redirect do realnej strony.
*/
Route::middleware(['auth', 'role:fighter'])->get('/fighter', function () {
    return redirect()->route('fighter.trainings.index');
})->name('fighter.home');

Route::middleware(['auth', 'role:coach'])->get('/coach', function () {
    return redirect()->route('coach.trainings.index');
})->name('coach.home');

Route::middleware(['auth', 'role:president'])->get('/president', function () {
    return redirect()->route('president.coaches.index');
})->name('president.home');

/*
|--------------------------------------------------------------------------
| Dashboard redirect wg roli (Breeze)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $role = Auth::user()->role;

    return match ($role) {
        'fighter'   => redirect()->route('fighter.home'),
        'coach'     => redirect()->route('coach.home'),
        'president' => redirect()->route('president.home'),
        default     => redirect()->route('home'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profile (Breeze)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Fighter
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:fighter'])
    ->prefix('fighter')
    ->name('fighter.')
    ->group(function () {
        Route::get('/trainings', [TrainingController::class, 'fighterIndex'])->name('trainings.index');

        Route::get('/proposals',        [TrainingProposalController::class, 'fighterIndex'])->name('proposals.index');
        Route::get('/proposals/create', [TrainingProposalController::class, 'fighterCreate'])->name('proposals.create');
        Route::post('/proposals',       [TrainingProposalController::class, 'fighterStore'])->name('proposals.store');

        Route::get('/results', [ResultController::class, 'fighterIndex'])->name('results.index');
    });

/*
|--------------------------------------------------------------------------
| Coach
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:coach'])
    ->prefix('coach')
    ->name('coach.')
    ->group(function () {
        Route::get('/trainings', [TrainingController::class, 'coachIndex'])->name('trainings.index');
        Route::patch('/trainings/{training}/note', [TrainingController::class, 'coachUpdateNote'])->name('trainings.note');

        Route::get('/proposals', [TrainingProposalController::class, 'coachIndex'])->name('proposals.index');
        Route::post('/proposals/{proposal}/accept', [TrainingProposalController::class, 'coachAccept'])->name('proposals.accept');
        Route::post('/proposals/{proposal}/reject', [TrainingProposalController::class, 'coachReject'])->name('proposals.reject');

        Route::get('/results',        [ResultController::class, 'coachIndex'])->name('results.index');
        Route::get('/results/create', [ResultController::class, 'coachCreate'])->name('results.create');
        Route::post('/results',       [ResultController::class, 'coachStore'])->name('results.store');
    });

/*
|--------------------------------------------------------------------------
| President
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:president'])
    ->prefix('president')
    ->name('president.')
    ->group(function () {

        // Users: trenerzy/zawodnicy (CRUD)
        Route::get('/coaches',  [PresidentUserController::class, 'indexCoaches'])->name('coaches.index');
        Route::get('/fighters', [PresidentUserController::class, 'indexFighters'])->name('fighters.index');

        Route::get('/users/create',      [PresidentUserController::class, 'create'])->name('users.create');
        Route::post('/users',            [PresidentUserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [PresidentUserController::class, 'edit'])->name('users.edit');
        Route::patch('/users/{user}',    [PresidentUserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}',   [PresidentUserController::class, 'destroy'])->name('users.destroy');

        // Disciplines (CRUD)
        Route::resource('disciplines', DisciplineController::class)
            ->except(['show'])
            ->names('disciplines');

        // Events (CRUD)
        Route::get('/events',              [EventController::class, 'presidentIndex'])->name('events.index');
        Route::get('/events/create',       [EventController::class, 'create'])->name('events.create');
        Route::post('/events',             [EventController::class, 'store'])->name('events.store');
        Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
        Route::patch('/events/{event}',    [EventController::class, 'update'])->name('events.update');
        Route::delete('/events/{event}',   [EventController::class, 'destroy'])->name('events.destroy');

        // Trainings (CRUD)
        Route::get('/trainings',                 [TrainingController::class, 'presidentIndex'])->name('trainings.index');
        Route::get('/trainings/create',          [TrainingController::class, 'presidentCreate'])->name('trainings.create');
        Route::post('/trainings',                [TrainingController::class, 'presidentStore'])->name('trainings.store');
        Route::get('/trainings/{training}/edit', [TrainingController::class, 'presidentEdit'])->name('trainings.edit');
        Route::patch('/trainings/{training}',    [TrainingController::class, 'presidentUpdate'])->name('trainings.update');
        Route::delete('/trainings/{training}',   [TrainingController::class, 'presidentDestroy'])->name('trainings.destroy');

        // Results (CRUD)
        Route::get('/results',               [ResultController::class, 'presidentIndex'])->name('results.index');
        Route::get('/results/create',        [ResultController::class, 'presidentCreate'])->name('results.create');
        Route::post('/results',              [ResultController::class, 'presidentStore'])->name('results.store');
        Route::get('/results/{result}/edit', [ResultController::class, 'presidentEdit'])->name('results.edit');
        Route::patch('/results/{result}',    [ResultController::class, 'presidentUpdate'])->name('results.update');
        Route::delete('/results/{result}',   [ResultController::class, 'presidentDestroy'])->name('results.destroy');
    });

require __DIR__ . '/auth.php';
