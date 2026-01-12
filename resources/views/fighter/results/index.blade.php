<x-app-layout>
    <div class="py-6 max-w-4xl mx-auto px-4">
        <h1 class="text-2xl font-bold mb-4">Moje wyniki</h1>

        @if($results->isEmpty())
        <p>Brak wyników.</p>
        @else
        <div class="space-y-3">
            @foreach($results as $r)
            <div class="p-4 border rounded">
                <div class="font-semibold">{{ $r->event->name }}</div>
                <div class="text-sm text-gray-600">
                    {{ $r->event->city }} • {{ $r->event->date }} |
                    kat: {{ $r->weight_category }} |
                    wynik: {{ $r->result }} |
                    przeciwnik: {{ $r->opponent_name ?? '-' }}
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</x-app-layout>