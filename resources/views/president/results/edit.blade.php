<x-app-layout>
    <div class="py-6 max-w-2xl mx-auto px-4">
        <h1 class="text-2xl font-bold mb-4">Edytuj wynik</h1>

        @if ($errors->any())
        <div class="mb-4 p-3 bg-red-100 border border-red-200 rounded">
            <ul class="list-disc pl-6">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('president.results.update', $result) }}" class="space-y-4">
            @csrf
            @method('PATCH')

            <div>
                <label class="block font-semibold mb-1">Zawodnik</label>
                <select name="user_id" class="w-full border rounded p-2">
                    @foreach($fighters as $f)
                    <option value="{{ $f->id }}" @selected(old('user_id', $result->user_id) == $f->id)>{{ $f->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-semibold mb-1">Turniej</label>
                <select name="event_id" class="w-full border rounded p-2">
                    @foreach($events as $e)
                    <option value="{{ $e->id }}" @selected(old('event_id', $result->event_id) == $e->id)>{{ $e->name }} ({{ $e->date }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-semibold mb-1">Przeciwnik (opcjonalnie)</label>
                <input name="opponent_name" value="{{ old('opponent_name', $result->opponent_name) }}" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block font-semibold mb-1">Kategoria wagowa</label>
                <input name="weight_category" value="{{ old('weight_category', $result->weight_category) }}" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block font-semibold mb-1">Wynik</label>
                <select name="result" class="w-full border rounded p-2">
                    <option value="win" @selected(old('result', $result->result) === 'win')>win</option>
                    <option value="loss" @selected(old('result', $result->result) === 'loss')>loss</option>
                    <option value="draw" @selected(old('result', $result->result) === 'draw')>draw</option>
                </select>
            </div>

            <i class="text-xs text-gray-500">ID: {{ $result->id }}</i>

            <div class="flex gap-2">
                <button class="px-4 py-2 bg-black text-white rounded" type="submit">Zapisz</button>
                <a class="px-4 py-2 border rounded" href="{{ route('president.results.index') }}">Anuluj</a>
            </div>
        </form>
    </div>
</x-app-layout>