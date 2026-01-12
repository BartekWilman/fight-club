<?php

namespace App\Http\Controllers\President;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Discipline;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LISTY
    |--------------------------------------------------------------------------
    */

    public function indexCoaches()
    {
        $coaches = User::where('role', 'coach')
            ->orderBy('name')
            ->get();

        return view('president.users.index', [
            'users' => $coaches,
            'title' => 'Trenerzy',
            'role'  => 'coach',
        ]);
    }

    public function indexFighters()
    {
        $fighters = User::where('role', 'fighter')
            ->orderBy('name')
            ->get();

        return view('president.users.index', [
            'users' => $fighters,
            'title' => 'Zawodnicy',
            'role'  => 'fighter',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $disciplines = Discipline::orderBy('name')->get();

        return view('president.users.create', compact('disciplines'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:6|confirmed',
            'role'       => 'required|in:coach,fighter',
            'discipline' => 'nullable|string|max:255',
        ]);

        User::create([
            'name'       => $data['name'],
            'email'      => $data['email'],
            'role'       => $data['role'],
            'discipline' => $data['discipline'] ?? null,
            'password'   => bcrypt($data['password']),
        ]);

        return redirect()
            ->route(
                $data['role'] === 'coach'
                    ? 'president.coaches.index'
                    : 'president.fighters.index'
            )
            ->with('status', 'Użytkownik utworzony.');
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT / UPDATE
    |--------------------------------------------------------------------------
    */

    public function edit(User $user)
    {
        $disciplines = Discipline::orderBy('name')->get();

        return view('president.users.edit', compact('user', 'disciplines'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email,' . $user->id,
            'discipline' => 'nullable|string|max:255',
        ]);

        $user->update($data);

        return back()->with('status', 'Dane zaktualizowane.');
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */

    public function destroy(User $user)
    {
        $role = $user->role;
        $user->delete();

        return redirect()
            ->route(
                $role === 'coach'
                    ? 'president.coaches.index'
                    : 'president.fighters.index'
            )
            ->with('status', 'Użytkownik usunięty.');
    }
}
