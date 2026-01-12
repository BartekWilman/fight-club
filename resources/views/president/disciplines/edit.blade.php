<x-app-layout>
    <div class="py-6 max-w-2xl mx-auto px-4">
        <h1 class="text-2xl font-bold mb-4">Edytuj dyscyplinę</h1>

        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 border border-red-200 rounded">
                <ul class="list-disc pl-6">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('president.disciplines.update', $discipline) }}" class="space-y-4">
            @csrf
            @method('PATCH')

            <div>
                <label class="block font-semibold mb-1">Nazwa</label>
                <input name="name" value="{{ old('name', $discipline->name) }}"
                       class="w-full border rounded p-2" />
            </div>

            <div>
                <label class="block font-semibold mb-1">Opis (opcjonalnie)</label>
                <textarea name="description" class="w-full border rounded p-2" rows="5">{{ old('description', $discipline->description) }}</textarea>
            </div>

            <i class="text-xs text-gray-500">ID: {{ $discipline->id }}</i>

            <div class="flex gap-2">
                <button class="px-4 py-2 bg-black text-white rounded" type="submit">Zapisz</button>
                <a class="px-4 py-2 border rounded" href="{{ route('president.disciplines.index') }}">Anuluj</a>
            </div>
        </form>
    </div>
</x-app-layout>
