{{-- resources/views/components/main-layout.blade.php --}}

@auth
<x-app-layout>
    {{ $slot }}
</x-app-layout>
@else
<x-guest-layout>
    {{ $slot }}
</x-guest-layout>
@endauth