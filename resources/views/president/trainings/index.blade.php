<x-app-layout>
    <div class="py-6 max-w-5xl mx-auto px-4">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-2xl font-bold">Treningi (president)</h1>
            <a href="{{ route('president.trainings.create') }}" class="px-4 py-2 bg-black text-white rounded">+ Dodaj</a>
        </div>

        @if (session('status'))
        <div class="mb-4 p-3 bg-green-100 border border-green-200 rounded">
            {{ session('status') }}
        </div>
        @endif

        @if($trainings->isEmpty())
        <p>Brak treningów.</p>
        @else
        <div class="space-y-3">
            @foreach($trainings as $t)
            <div class="p-4 border rounded flex items-start justify-between gap-4">
                <div>
                    <div class="font-semibold">
                        {{ $t->date }} {{ $t->time_from }}-{{ $t->time_to }} • Sala {{ $t->room }}
                    </div>
                    <div class="text-sm text-gray-600">
                        {{ $t->discipline->name }} | Trener: {{ $t->coach->name }} |
                        {{ $t->is_group ? 'GRUPOWY' : 'INDYWIDUALNY' }}
                    </div>
                    @if($t->note)
                    <div class="text-sm mt-2">Notatka: {{ $t->note }}</div>
                    @endif
                    <div class="text-xs text-gray-400 mt-1">ID: {{ $t->id }}</div>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('president.trainings.edit', $t) }}" class="px-3 py-1 border rounded">Edytuj</a>

                    <form method="POST" action="{{ route('president.trainings.destroy', $t) }}"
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