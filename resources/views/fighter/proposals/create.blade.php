<x-app-layout>
    <div class="py-6 max-w-2xl mx-auto px-4">
        <h1 class="text-2xl font-bold mb-4">Nowa propozycja treningu indywidualnego</h1>

        @if ($errors->any())
        <div class="mb-4 p-3 bg-red-100 border border-red-200 rounded">
            <ul class="list-disc pl-6">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('fighter.proposals.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block font-semibold mb-1">Dyscyplina</label>
                <select name="discipline_id" class="w-full border rounded p-2">
                    @foreach($disciplines as $d)
                    <option value="{{ $d->id }}" @selected(old('discipline_id')==$d->id)>{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-semibold mb-1">Data</label>
                <input type="date" name="date" value="{{ old('date') }}" class="w-full border rounded p-2">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold mb-1">Od</label>
                    <input type="time" name="time_from" value="{{ old('time_from') }}" class="w-full border rounded p-2">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Do</label>
                    <input type="time" name="time_to" value="{{ old('time_to') }}" class="w-full border rounded p-2">
                </div>
            </div>

            <div>
                <label class="block font-semibold mb-1">Notatka (opcjonalnie)</label>
                <textarea name="note" class="w-full border rounded p-2" rows="4">{{ old('note') }}</textarea>
            </div>

            <div class="flex gap-2">
                <button class="px-4 py-2 bg-black text-white rounded">Wyślij</button>
                <a class="px-4 py-2 border rounded" href="{{ route('fighter.proposals.index') }}">Anuluj</a>
            </div>
        </form>
    </div>
</x-app-layout>