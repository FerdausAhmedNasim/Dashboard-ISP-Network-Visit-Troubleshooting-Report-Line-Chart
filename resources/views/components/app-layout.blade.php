{{-- resources/views/components/app-layout.blade.php --}}

<div class="min-h-screen bg-gray-100">
    {{-- Navigation বা header রাখতে চাইলে --}}
    @include('layouts.navigation')

    <main>
        {{ $slot }}
    </main>
</div>
