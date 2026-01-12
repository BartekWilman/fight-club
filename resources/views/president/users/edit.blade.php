<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edytuj użytkownika
        </h2>
    </x-slot>

    <div class="max-w-xl mx-auto py-6">
        <form method="POST"
            action="{{ route('president.users.update', $user) }}"
            class="space-y-4">
            @csrf
            @method('PATCH')

            {{-- Name --}}
            <div>
                <label class="block text-sm font-medium">Imię i nazwisko</label>
                <input type="text" name="name"
                    value="{{ old('name', $user->name) }}"
                    class="w-full border rounded p-2" required>
            </div>

            {{-- Email --}}
            <div>
                <label class="block text-sm font-medium">Email</label>
                <input type="email" name="email"
                    value="{{ old('email', $user->email) }}"
                    class="w-full border rounded p-2" required>
            </div>

            {{-- Password --}}
            <div>
                <label class="block text-sm font-medium">
                    Hasło (zostaw puste, aby nie zmieniać)
                </label>
                <input type="password" name="password"
                    class="w-full border rounded p-2">
            </div>

            {{-- Role --}}
            <div>
                <label class="block text-sm font-medium">Rola</label>
                <select name="role" class="w-full border rounded p-2" required>
                    <option value="fighter" @selected($user->role === 'fighter')>
                        Zawodnik
                    </option>
                    <option value="coach" @selected($user->role === 'coach')>
                        Trener
                    </option>
                </select>
            </div>

            {{-- Discipline --}}
            <div>
                <label class="block text-sm font-medium">Dyscyplina (tylko trener)</label>
                <select name="discipline_id" class="w-full border rounded p-2">
                    <option value="">— brak —</option>
                    @foreach($disciplines as $d)
                    <option value="{{ $d->id }}"
                        @selected(old('discipline_id', $user->discipline_id) == $d->id)>
                        {{ $d->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            {{-- Actions --}}
            <div class="flex gap-2 pt-4">
                <button type="submit"
                    class="px-4 py-2 bg-black text-white rounded">
                    Zapisz zmiany
                </button>

                <a href="{{ url()->previous() }}"
                    class="px-4 py-2 border rounded">
                    Anuluj
                </a>
            </div>
        </form>
    </div>
</x-app-layout>