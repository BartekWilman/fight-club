@auth
<aside class="w-64 min-h-screen bg-white border-r">
    <div class="p-4 border-b">
        <div class="font-bold text-lg">Fight Club</div>
        <div class="text-xs text-gray-500">Zalogowany: {{ auth()->user()->name }}</div>
        <div class="text-xs text-gray-500">Rola: {{ auth()->user()->role }}</div>
    </div>

    <nav class="p-3 space-y-1 text-sm">
        <div class="pt-2 text-xs uppercase text-gray-400 px-3">Publiczne</div>
        <a href="{{ url('/disciplines') }}" class="block px-3 py-2 rounded hover:bg-gray-100">
            Dyscypliny
        </a>
        <a href="{{ url('/events') }}" class="block px-3 py-2 rounded hover:bg-gray-100">
            Turnieje
        </a>

        <div class="pt-2 text-xs uppercase text-gray-400 px-3">Panel</div>

        @if(auth()->user()->role === 'fighter')
        <a href="{{ url('/fighter') }}" class="block px-3 py-2 rounded hover:bg-gray-100">Panel zawodnika</a>
        <a href="{{ url('/fighter/trainings') }}" class="block px-3 py-2 rounded hover:bg-gray-100">Treningi</a>
        <a href="{{ url('/fighter/proposals') }}" class="block px-3 py-2 rounded hover:bg-gray-100">Propozycje treningu</a>
        @elseif(auth()->user()->role === 'coach')
        <a href="{{ url('/coach') }}" class="block px-3 py-2 rounded hover:bg-gray-100">Panel trenera</a>
        <a href="{{ url('/coach/trainings') }}" class="block px-3 py-2 rounded hover:bg-gray-100">Moje treningi</a>
        <a href="{{ url('/coach/proposals') }}" class="block px-3 py-2 rounded hover:bg-gray-100">Propozycje od zawodników</a>
        @elseif(auth()->user()->role === 'president')
        <a href="{{ url('/president') }}" class="block px-3 py-2 rounded hover:bg-gray-100">Panel prezesa</a>
        <a href="{{ route('president.coaches.index') }}" class="block px-3 py-2 rounded hover:bg-gray-100">Trenerzy</a>
        <a href="{{ route('president.fighters.index') }}" class="block px-3 py-2 rounded hover:bg-gray-100">Zawodnicy</a>
        <a href="{{ url('/president/disciplines') }}" class="block px-3 py-2 rounded hover:bg-gray-100">Dyscypliny</a>
        <a href="{{ url('/president/events') }}" class="block px-3 py-2 rounded hover:bg-gray-100">Turnieje</a>
        <a href="{{ url('/president/trainings') }}" class="block px-3 py-2 rounded hover:bg-gray-100">Treningi</a>
        <a href="{{ url('/president/results') }}" class="block px-3 py-2 rounded hover:bg-gray-100">Wyniki</a>
        @endif

        <div class="pt-3">
            <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded hover:bg-gray-100">
                Profil
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2 rounded hover:bg-gray-100">
                    Wyloguj
                </button>
            </form>
        </div>
    </nav>
</aside>
@endauth