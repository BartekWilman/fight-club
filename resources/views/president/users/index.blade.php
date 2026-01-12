<x-app-layout>
    <div class="max-w-6xl mx-auto py-6 px-4">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold">{{ $title ?? 'Użytkownicy' }}</h1>

            <a
                href="{{ route('president.users.create', ['role' => $role ?? 'coach']) }}"
                class="inline-flex items-center px-4 py-2 bg-black text-white rounded">
                Dodaj
            </a>
        </div>

        <div class="bg-white rounded shadow overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left">
                    <tr>
                        <th class="p-3">Imię i nazwisko</th>
                        <th class="p-3">Email</th>
                        <th class="p-3 w-40">Akcje</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                    <tr class="border-t">
                        <td class="p-3">{{ $u->name }}</td>
                        <td class="p-3">{{ $u->email }}</td>
                        <td class="p-3 flex gap-2">
                            <a class="underline"
                                href="{{ route('president.users.edit', $u) }}">
                                Edytuj
                            </a>

                            <form method="POST" action="{{ route('president.users.destroy', $u) }}"
                                onsubmit="return confirm('Usunąć?')">
                                @csrf
                                @method('DELETE')
                                <button class="underline text-red-600" type="submit">Usuń</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr class="border-t">
                        <td class="p-3 text-gray-500" colspan="3">Brak wpisów</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>