<x-app-layout>
    <div class="py-6 max-w-4xl mx-auto px-4">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold">Moje propozycje treningu</h1>
            <a class="px-4 py-2 bg-black text-white rounded" href="{{ route('fighter.proposals.create') }}">
                + Nowa
            </a>
        </div>

        @if (session('status'))
        <div class="mb-4 p-3 bg-green-100 border border-green-200 rounded">
            {{ session('status') }}
        </div>
        @endif

        @if($proposals->isEmpty())
        <p class="text-gray-600">Brak propozycji.</p>
        @else
        <div class="space-y-3">
            @foreach($proposals as $p)
            <div class="p-4 border rounded">
                <div class="font-semibold">
                    {{ $p->date }} {{ $p->time_from }}–{{ $p->time_to }}
                    • {{ $p->discipline->name }}
                </div>

                <div class="text-sm mt-1">
                    Status:
                    @if($p->status === 'pending')
                    <span class="text-yellow-600 font-semibold">PENDING</span>
                    @elseif($p->status === 'accepted')
                    <span class="text-green-600 font-semibold">ACCEPTED</span>
                    @else
                    <span class="text-red-600 font-semibold">REJECTED</span>
                    @endif
                </div>

                <div class="text-sm text-gray-600 mt-1">
                    Trener:
                    @if($p->coach)
                    {{ $p->coach->name }}
                    @else
                    —
                    @endif
                </div>

                @if($p->status === 'accepted' && $p->training_id)
                <div class="text-sm mt-2 p-2 border rounded bg-green-50">
                    Utworzono trening indywidualny (ID: {{ $p->training_id }}).
                    <div class="mt-2">
                        <a class="underline" href="{{ route('fighter.trainings.index', ['highlight' => $p->training_id]) }}">
                            Zobacz trening
                        </a>
                    </div>
                </div>
                @endif
                
                @if($p->note)
                <div class="text-sm mt-2">
                    <span class="font-semibold">Notatka:</span> {{ $p->note }}
                </div>
                @endif
            </div>
            @endforeach
        </div>
        @endif
    </div>
</x-app-layout>