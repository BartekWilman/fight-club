<x-guest-layout>
    <h1 class="text-2xl font-bold mb-4">Grafik treningów (grupowe)</h1>

    @if($trainings->isEmpty())
    <p>Brak treningów.</p>
    @else
    <div class="space-y-3">
        @foreach($trainings as $t)
        <div class="p-4 border rounded">
            <div class="font-semibold">
                {{ $t->date }} {{ $t->time_from }}-{{ $t->time_to }}
                • Sala {{ $t->room }}
            </div>
            <div class="text-sm text-gray-600">
                Dyscyplina: {{ $t->discipline->name }} |
                Trener: {{ $t->coach->name }}
            </div>
            @if($t->note)
            <div class="text-sm mt-2">Plan: {{ $t->note }}</div>
            @endif
        </div>
        @endforeach
    </div>
    @endif
</x-guest-layout>