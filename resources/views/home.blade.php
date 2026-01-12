<x-main-layout>
    <div class="max-w-5xl mx-auto py-10 px-6">
        <div class="flex justify-end gap-2 mb-4">
            @auth
            <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-black text-white rounded">
                Dashboard
            </a>
            @else
            <a href="{{ route('login') }}" class="px-4 py-2 bg-black text-white rounded">
                Zaloguj się
            </a>
            <a href="{{ route('register') }}" class="px-4 py-2 border rounded">
                Rejestracja
            </a>
            @endauth
        </div>

        <div class="bg-white rounded-xl shadow p-8">
            <h1 class="text-3xl font-bold mb-2">Fight Club</h1>
            <p class="text-gray-600 mb-6">
                Klub sportów walki — treningi grupowe i indywidualne. Jedna filia, cztery sale treningowe.
            </p>

            <div class="grid md:grid-cols-3 gap-4">
                <div class="border rounded-lg p-4">
                    <h2 class="font-semibold mb-2">Zajęcia</h2>
                    <ul class="text-sm text-gray-700 space-y-1">
                        <li>• MMA</li>
                        <li>• Boks</li>
                        <li>• Judo</li>
                        <li>• Muay Thai</li>
                    </ul>
                </div>

                <div class="border rounded-lg p-4">
                    <h2 class="font-semibold mb-2">Kadra</h2>
                    @if($coaches->count())
                    <ul class="text-sm text-gray-700 space-y-1">
                        @foreach($coaches as $coach)
                        <li>• {{ $coach->name }} — {{ $coach->discipline ?? 'Trener' }}</li>
                        @endforeach
                    </ul>
                    @else
                    <p class="text-sm text-gray-500">Informacje o kadrze wkrótce.</p>
                    @endif
                </div>

                <div class="border rounded-lg p-4">
                    <h2 class="font-semibold mb-2">Osiągnięcia</h2>
                    <p class="text-sm text-gray-700">
                        Zawodnicy klubu regularnie startują w turniejach. Wyniki i eventy dostępne w panelach.
                    </p>
                </div>
            </div>

            <div class="mt-8 text-sm text-gray-600">
                Publiczne strony: <a class="underline" href="/disciplines">Dyscypliny</a> • <a class="underline" href="/events">Turnieje</a>
            </div>
        </div>
    </div>
</x-main-layout>