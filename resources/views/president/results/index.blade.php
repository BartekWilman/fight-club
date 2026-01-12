<x-app-layout>
    <div class="py-6 max-w-5xl mx-auto px-4">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-2xl font-bold">Wyniki (president)</h1>
            <a href="{{ route('president.results.create') }}" class="px-4 py-2 bg-black text-white rounded">+ Dodaj</a>
        </div>

        @if (session('status'))
        <div class="mb-4 p-3 bg-green-100 border border-green-200 rounded">
            {{ session('status') }}
        </div>
        @endif

        @if($results->isEmpty())
        <p>Brak wyników.</p>
        @else
        <div class="space-y-3">
            @foreach($results as $r)
            <div class="p-4 border rounded flex items-start justify-between gap-4">
                <div>
                    <div class="font-semibold">
                        {{ $r->user->name }} — {{ $r->event->name }}
                    </div>
                    <div class="text-sm text-gray-600">
                        {{ $r->event->city }} • {{ $r->event->date }} |
                        kat: {{ $r->weight_category }} |
                        wynik: {{ $r->result }} |
                        przeciwnik: {{ $r->opponent_name ?? '-' }}
                    </div>
                    <div class="text-xs text-gray-400 mt-1">ID: {{ $r->id }}</div>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('president.results.edit', $r) }}" class="px-3 py-1 border rounded">Edytuj</a>

                    <form method="POST" action="{{ route('president.results.destroy', $r) }}"
                        onsubmit="return confirm('Na pewno usunąć?');">
                        @csrf
                        @method('DELETE')
                        <button class="px-3 py-1 bg-red-600 text-white rounded">Usuń</button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</x-app-layout>