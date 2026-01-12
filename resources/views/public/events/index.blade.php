<x-main-layout>
    <h1 class="text-2xl font-bold mb-4">Turnieje</h1>

    <h2 class="text-xl font-semibold mt-6 mb-2">Nadchodzące</h2>
    @if($upcoming->isEmpty())
        <p>Brak nadchodzących turniejów.</p>
    @else
        <ul class="list-disc pl-6 space-y-2">
            @foreach($upcoming as $e)
                <li>
                    <span class="font-semibold">{{ $e->name }}</span>
                    — {{ $e->city }}, {{ \Carbon\Carbon::parse($e->date)->format('Y-m-d') }}
                </li>
            @endforeach
        </ul>
    @endif

    <h2 class="text-xl font-semibold mt-6 mb-2">Zakończone</h2>
    @if($finished->isEmpty())
        <p>Brak zakończonych turniejów.</p>
    @else
        <ul class="list-disc pl-6 space-y-2">
            @foreach($finished as $e)
                <li>
                    <span class="font-semibold">{{ $e->name }}</span>
                    — {{ $e->city }}, {{ \Carbon\Carbon::parse($e->date)->format('Y-m-d') }}
                </li>
            @endforeach
        </ul>
    @endif
</x-main-layout>
