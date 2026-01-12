<x-app-layout>
    @php
    $highlight = request('highlight');
    @endphp

    <div class="py-6 max-w-4xl mx-auto px-4">
        <h1 class="text-2xl font-bold mb-4">Grafik treningów (fighter)</h1>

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
            <div class="p-4 border rounded {{ (string)$highlight === (string)$t->id ? 'bg-yellow-50 border-yellow-300' : '' }}">
                <div class="font-semibold">
                    {{ $t->date }} {{ $t->time_from }}–{{ $t->time_to }}
                    • Sala {{ $t->room }}
                </div>

                <div class="text-sm text-gray-600 mt-1">
                    Dyscyplina: {{ $t->discipline->name }} |
                    Trener: {{ $t->coach->name }} |
                    Typ: <b>{{ $t->is_group ? 'GRUPOWY' : 'INDYWIDUALNY' }}</b>
                </div>

                @if(!$t->is_group)
                <div class="text-xs text-gray-500 mt-2">
                    To jest trening indywidualny przypisany do Twojego konta.
                </div>
                @endif
            </div>
            @endforeach
        </div>
        @endif
    </div>
</x-app-layout>