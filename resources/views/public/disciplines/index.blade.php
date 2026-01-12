@if(auth()->check())
<x-app-layout>
    <div class="py-6 max-w-4xl mx-auto px-4">
        <h1 class="text-2xl font-bold mb-4">Dyscypliny w klubie</h1>

        @if($disciplines->isEmpty())
        <p>Brak dyscyplin.</p>
        @else
        <ul class="list-disc pl-6 space-y-2">
            @foreach($disciplines as $d)
            <li>
                <div class="font-semibold">{{ $d->name }}</div>
                @if($d->description)
                <div class="text-sm text-gray-600">{{ $d->description }}</div>
                @endif
            </li>
            @endforeach
        </ul>
        @endif
    </div>
</x-app-layout>
@else
<x-main-layout>
    <h1 class="text-2xl font-bold mb-4">Dyscypliny w klubie</h1>

    @if($disciplines->isEmpty())
    <p>Brak dyscyplin.</p>
    @else
    <ul class="list-disc pl-6 space-y-2">
        @foreach($disciplines as $d)
        <li>
            <div class="font-semibold">{{ $d->name }}</div>
            @if($d->description)
            <div class="text-sm text-gray-600">{{ $d->description }}</div>
            @endif
        </li>
        @endforeach
    </ul>
    @endif
</x-main-layout>
@endif