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
            {{-- <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg p-4 text-white">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-2xl font-bold">{{ \App\Models\Barang::count() }}</div>
                        <div class="text-sm opacity-90">Total Barang</div>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg p-4 text-white">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-2xl font-bold">{{ number_format(\App\Models\Barang::sum('jumlah_stok')) }}</div>
                        <div class="text-sm opacity-90">Total Stok</div>
                    </div>
                </div> --}}
            {{-- </div>

            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg p-4 text-white">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-2xl font-bold">{{ \App\Models\Gudang::count() }}</div>
                        <div class="text-sm opacity-90">Total Gudang</div>
                    </div>
                </div>
            </div>
        </div> --}}

        <!-- Chatbot -->
        <div class="bg-white rounded-lg shadow-lg">
            @livewire('gemini-chatbot')
        </div>

        <!-- Example Questions -->
        {{-- <div class="bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-200 rounded-lg p-6">
            <h3 class="font-semibold text-amber-900 mb-4 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                </svg>
                💡 Contoh Pertanyaan yang Bisa Ditanyakan:
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div class="space-y-2">
                    <div class="flex items-start gap-2 text-sm text-amber-800">
                        <span>📊</span>
                        <span>Berapa total stok barang yang ada?</span>
                    </div>
                    <div class="flex items-start gap-2 text-sm text-amber-800">
                        <span>🔍</span>
                        <span>Cari barang AC Lenovo</span>
                    </div>
                    <div class="flex items-start gap-2 text-sm text-amber-800">
                        <span>📦</span>
                        <span>Tampilkan daftar barang elektronik</span>
                    </div>
                    <div class="flex items-start gap-2 text-sm text-amber-800">
                        <span>⚠️</span>
                        <span>Barang apa saja yang stoknya rendah?</span>
                    </div>
                </div>
                <div class="space-y-2">
                    <div class="flex items-start gap-2 text-sm text-amber-800">
                        <span>🏢</span>
                        <span>Berapa jumlah gudang yang aktif?</span>
                    </div>
                    <div class="flex items-start gap-2 text-sm text-amber-800">
                        <span>📍</span>
                        <span>Informasi gudang di Jakarta</span>
                    </div>
                    <div class="flex items-start gap-2 text-sm text-amber-800">
                        <span>💰</span>
                        <span>Berapa harga barang termahal?</span>
                    </div>
                    <div class="flex items-start gap-2 text-sm text-amber-800">
                        <span>📈</span>
                        <span>Analisa kondisi stok gudang</span>
                    </div>
                </div>
            </div>
        </div> --}}
    </div>
    {{-- Livewire scripts (ensure Livewire JS is available) --}}
    @if (! $__env->hasRenderedOnce('livewire-scripts-placeholder'))
        @php
            $__env->markAsRenderedOnce('livewire-scripts-placeholder');
        @endphp
        @livewireScripts
    @endif
</x-filament-panels::page>
