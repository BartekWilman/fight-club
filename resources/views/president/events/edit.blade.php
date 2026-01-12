<x-app-layout>
    <div class="py-6 max-w-2xl mx-auto px-4">
        <h1 class="text-2xl font-bold mb-4">Edytuj turniej</h1>

        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 border border-red-200 rounded">
                <ul class="list-disc pl-6">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('president.events.update', $event) }}" class="space-y-4">
            @csrf
            @method('PATCH')

            <div>
                <label class="block font-semibold mb-1">Nazwa</label>
                <input name="name" value="{{ old('name', $event->name) }}" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block font-semibold mb-1">Miasto</label>
                <input name="city" value="{{ old('city', $event->city) }}" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block font-semibold mb-1">Data</label>
                <input type="date" name="date" value="{{ old('date', $event->date) }}" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block font-semibold mb-1">Status</label>
                <select name="status" class="w-full border rounded p-2">
                    <option value="upcoming" @selected(old('status', $event->status) === 'upcoming')>upcoming</option>
                    <option value="finished" @selected(old('status', $event->status) === 'finished')>finished</option>
                </select>
            </div>

            <i class="text-xs text-gray-500">ID: {{ $event->id }}</i>

            <div class="flex gap-2">
                <button class="px-4 py-2 bg-black text-white rounded" type="submit">Zapisz</button>
                <a class="px-4 py-2 border rounded" href="{{ route('president.events.index') }}">Anuluj</a>
            </div>
        </form>
    </div>
</x-app-layout>
