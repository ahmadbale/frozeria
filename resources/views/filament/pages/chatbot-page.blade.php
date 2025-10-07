<x-filament-panels::page>
    {{-- Development helpers: ensure Tailwind and Livewire assets load inside Filament page if layout doesn't include them --}}
    {{-- Tailwind Play CDN (dev only) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- Livewire styles (in case Filament layout didn't include them) --}}
    @if (! $__env->hasRenderedOnce('livewire-styles-placeholder'))
        @php
            $__env->markAsRenderedOnce('livewire-styles-placeholder');
        @endphp
        @livewireStyles
    @endif
    <div class="space-y-6">
        <!-- Info Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <!-- Chatbot -->
        <div class="bg-white rounded-lg shadow-lg">
            @livewire('gemini-chatbot')
        </div>
    </div>
    {{-- Livewire scripts (ensure Livewire JS is available) --}}
    @if (! $__env->hasRenderedOnce('livewire-scripts-placeholder'))
        @php
            $__env->markAsRenderedOnce('livewire-scripts-placeholder');
        @endphp
        @livewireScripts
    @endif
</x-filament-panels::page>
