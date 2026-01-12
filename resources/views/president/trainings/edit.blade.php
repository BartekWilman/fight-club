<x-app-layout>
    <div class="py-6 max-w-2xl mx-auto px-4">
        <h1 class="text-2xl font-bold mb-4">Edytuj trening</h1>

        @if ($errors->any())
        <div class="mb-4 p-3 bg-red-100 border border-red-200 rounded">
            <ul class="list-disc pl-6">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('president.trainings.update', $training) }}" class="space-y-4">
            @csrf
            @method('PATCH')

            <div>
                <label class="block font-semibold mb-1">Sala (1-4)</label>
                <input type="number" min="1" max="4" name="room" value="{{ old('room', $training->room) }}" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block font-semibold mb-1">Data</label>
                <input type="date" name="date" value="{{ old('date', $training->date) }}" class="w-full border rounded p-2">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold mb-1">Od</label>
                    <input type="time" name="time_from" value="{{ old('time_from', $training->time_from) }}" class="w-full border rounded p-2">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Do</label>
                    <input type="time" name="time_to" value="{{ old('time_to', $training->time_to) }}" class="w-full border rounded p-2">
                </div>
            </div>

            <div>
                <label class="block font-semibold mb-1">Dyscyplina</label>
                <select name="discipline_id" class="w-full border rounded p-2">
                    @foreach($disciplines as $d)
                    <option value="{{ $d->id }}" @selected(old('discipline_id', $training->discipline_id) == $d->id)>{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-semibold mb-1">Trener</label>
                <select name="coach_id" class="w-full border rounded p-2">
                    @foreach($coaches as $c)
                    <option value="{{ $c->id }}" @selected(old('coach_id', $training->coach_id) == $c->id)>{{ $c->name }} ({{ $c->email }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-semibold mb-1">Typ</label>
                <select name="is_group" class="w-full border rounded p-2">
                    <option value="1" @selected((string)old('is_group', (int)$training->is_group) === '1')>GRUPOWY</option>
                    <option value="0" @selected((string)old('is_group', (int)$training->is_group) === '0')>INDYWIDUALNY</option>
                </select>
            </div>

            <div>
                <label class="block font-semibold mb-1">Notatka / plan (opcjonalnie)</label>
                <textarea name="note" class="w-full border rounded p-2" rows="4">{{ old('note', $training->note) }}</textarea>
            </div>

            <i class="text-xs text-gray-500">ID: {{ $training->id }}</i>

            <div class="flex gap-2">
                <button class="px-4 py-2 bg-black text-white rounded" type="submit">Zapisz</button>
                <a class="px-4 py-2 border rounded" href="{{ route('president.trainings.index') }}">Anuluj</a>
            </div>
        </form>
    </div>
</x-app-layout>