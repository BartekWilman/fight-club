<x-app-layout>
    <div class="py-6 max-w-5xl mx-auto px-4">
        <h1 class="text-2xl font-bold mb-6">Propozycje treningów (coach)</h1>

        @if (session('status'))
        <div class="mb-4 p-3 bg-green-100 border border-green-200 rounded">
            {{ session('status') }}
        </div>
        @endif

        {{-- ===== PENDING ===== --}}
        <h2 class="text-xl font-semibold mb-3">Oczekujące</h2>

        @if($pending->isEmpty())
        <p class="mb-6 text-gray-600">Brak oczekujących propozycji.</p>
        @else
        <div class="space-y-3 mb-8">
            @foreach($pending as $p)
            <div class="p-4 border rounded flex items-start justify-between gap-4">
                <div>
                    <div class="font-semibold">
                        {{ $p->date }} {{ $p->time_from }}–{{ $p->time_to }}
                        • {{ $p->discipline->name }}
                    </div>
                    <div class="text-sm text-gray-600">
                        Zawodnik: {{ $p->fighter->name }} ({{ $p->fighter->email }})
                    </div>
                    @if($p->note)
                    <div class="text-sm mt-2">Notatka: {{ $p->note }}</div>
                    @endif
                </div>

                <div class="flex gap-2">
                    <form method="POST" action="{{ route('coach.proposals.accept', $p) }}">
                        @csrf
                        <button class="px-3 py-1 bg-black text-white rounded">
                            Akceptuj
                        </button>
                    </form>

                    <form method="POST" action="{{ route('coach.proposals.reject', $p) }}">
                        @csrf
                        <button class="px-3 py-1 bg-red-600 text-white rounded">
                            Odrzuć
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- ===== HISTORY ===== --}}
        <h2 class="text-xl font-semibold mb-3">Historia</h2>

        @if($history->isEmpty())
        <p class="text-gray-600">Brak zakończonych propozycji.</p>
        @else
        <div class="space-y-3">
            @foreach($history as $p)
            <div class="p-4 border rounded">
                <div class="font-semibold">
                    {{ $p->date }} {{ $p->time_from }}–{{ $p->time_to }}
                    • {{ $p->discipline->name }}
                </div>

                <div class="text-sm text-gray-600">
                    Zawodnik: {{ $p->fighter->name }}
                </div>

                <div class="text-sm mt-1">
                    Status:
                    @if($p->status === 'accepted')
                    <span class="text-green-600 font-semibold">ACCEPTED</span>
                    @else
                    <span class="text-red-600 font-semibold">REJECTED</span>
                    @endif
                </div>

                @if($p->status === 'accepted' && $p->training_id)
                <div class="text-sm mt-1">
                    Utworzono trening ID: {{ $p->training_id }}
                </div>
                @endif

                @if($p->note)
                <div class="text-sm mt-2">Notatka: {{ $p->note }}</div>
                @endif
            </div>
            @endforeach
        </div>
        @endif
    </div>
</x-app-layout>