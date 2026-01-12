<x-app-layout>
    <div class="py-6 max-w-4xl mx-auto px-4">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-2xl font-bold">Dyscypliny (president)</h1>

            <a href="{{ route('president.disciplines.create') }}"
               class="px-4 py-2 bg-black text-white rounded">
                + Dodaj
            </a>
        </div>

        @if (session('status'))
            <div class="mb-4 p-3 bg-green-100 border border-green-200 rounded">
                {{ session('status') }}
            </div>
        @endif

        @if($disciplines->isEmpty())
            <p>Brak dyscyplin.</p>
        @else
            <div class="space-y-3">
                @foreach($disciplines as $d)
                    <div class="p-4 border rounded flex items-start justify-between gap-4">
                        <div>
                            <div class="font-semibold">{{ $d->name }}</div>
                            @if($d->description)
                                <div class="text-sm text-gray-600">{{ $d->description }}</div>
                            @endif
                            <div class="text-xs text-gray-400 mt-1">ID: {{ $d->id }}</div>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('president.disciplines.edit', $d) }}"
                               class="px-3 py-1 border rounded">
                                Edytuj
                            </a>

                            <form method="POST" action="{{ route('president.disciplines.destroy', $d) }}"
                                  onsubmit="return confirm('Na pewno usunąć?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded">
                                    Usuń
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
