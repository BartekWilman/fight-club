<x-app-layout>
    <div class="py-6 max-w-5xl mx-auto px-4">
        <h1 class="text-2xl font-bold mb-4">Moje treningi (coach)</h1>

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
            <div class="p-4 border rounded">
                <div class="font-semibold">
                    {{ $t->date }} {{ $t->time_from }}-{{ $t->time_to }} • Sala {{ $t->room }}
                </div>
                <div class="text-sm text-gray-600">
                    {{ $t->discipline->name }} |
                    {{ $t->is_group ? 'GRUPOWY' : 'INDYWIDUALNY' }}
                </div>

                <form class="mt-3" method="POST" action="{{ route('coach.trainings.note', $t) }}">
                    @csrf
                    @method('PATCH')

                    <label class="block font-semibold mb-1 text-sm">Notatka / plan</label>
                    <textarea name="note" rows="3" class="w-full border rounded p-2">{{ old('note', $t->note) }}</textarea>

                    <button class="mt-2 px-3 py-1 bg-black text-white rounded">Zapisz notatkę</button>
                </form>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</x-app-layout>