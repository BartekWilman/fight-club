<x-app-layout>
    <div class="py-6 max-w-4xl mx-auto px-4">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-2xl font-bold">Turnieje (president)</h1>
            <a href="{{ route('president.events.create') }}" class="px-4 py-2 bg-black text-white rounded">+ Dodaj</a>
        </div>

        @if (session('status'))
            <div class="mb-4 p-3 bg-green-100 border border-green-200 rounded">
                {{ session('status') }}
            </div>
        @endif

        @if($events->isEmpty())
            <p>Brak turniejów.</p>
        @else
            <div class="space-y-3">
                @foreach($events as $e)
                    <div class="p-4 border rounded flex items-start justify-between gap-4">
                        <div>
                            <div class="font-semibold">{{ $e->name }}</div>
                            <div class="text-sm text-gray-600">{{ $e->city }} • {{ $e->date }} • status: {{ $e->status }}</div>
                            <div class="text-xs text-gray-400 mt-1">ID: {{ $e->id }}</div>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('president.events.edit', $e) }}" class="px-3 py-1 border rounded">Edytuj</a>

                            <form method="POST" action="{{ route('president.events.destroy', $e) }}"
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
