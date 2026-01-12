<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Dodaj użytkownika
        </h2>
    </x-slot>

    <div class="max-w-xl mx-auto py-6">
        <form method="POST" action="{{ route('president.users.store') }}" class="space-y-4">
            @csrf

            {{-- Name --}}
            <div>
                <label class="block text-sm font-medium">Imię i nazwisko</label>
                <input type="text" name="name" value="{{ old('name') }}"
                    class="w-full border rounded p-2" required>
                @error('name') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>

            {{-- Email --}}
            <div>
                <label class="block text-sm font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    class="w-full border rounded p-2" required>
                @error('email') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>

            {{-- Password --}}
            <div>
                <label class="block text-sm font-medium">Hasło</label>
                <input type="password" name="password"
                    class="w-full border rounded p-2" required>
                @error('password') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>

            {{-- Password confirm --}}
            <div>
                <label class="block text-sm font-medium">Powtórz hasło</label>
                <input type="password" name="password_confirmation"
                    class="w-full border rounded p-2" required>
            </div>

            {{-- Role --}}
            <div>
                <label class="block text-sm font-medium">Rola</label>
                <select name="role" class="w-full border rounded p-2" required>
                    <option value="">— wybierz —</option>
                    <option value="fighter" @selected(old('role')==='fighter' )>Zawodnik</option>
                    <option value="coach" @selected(old('role')==='coach' )>Trener</option>
                </select>
                @error('role') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>

            {{-- Discipline (only for coach) --}}
            <div>
                <label class="block text-sm font-medium">Dyscyplina (tylko trener)</label>
                <select name="discipline_id" class="w-full border rounded p-2">
                    <option value="">— brak —</option>
                    @foreach($disciplines as $d)
                    <option value="{{ $d->id }}"
                        @selected(old('discipline_id')==$d->id)>
                        {{ $d->name }}
                    </option>
                    @endforeach
                </select>
                @error('discipline_id') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>

            {{-- Actions --}}
            <div class="flex gap-2 pt-4">
                <button type="submit"
                    class="px-4 py-2 bg-black text-white rounded">
                    Zapisz
                </button>

                <a href="{{ url()->previous() }}"
                    class="px-4 py-2 border rounded">
                    Anuluj
                </a>
            </div>
        </form>
    </div>
</x-app-layout>