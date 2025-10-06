<div class="space-y-4">
    <div class="bg-white rounded-lg shadow-lg border border-gray-200 w-[950px]">
        <div class="border-b border-gray-200 p-4">
            <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                🤖 <span class="ml-2">AI Assistant Gudang</span>
            </h3>
            <p class="text-sm text-gray-600 mt-1">Tanyakan tentang stok barang, gudang, atau informasi lainnya</p>
        </div>

        <div class="p-4 max-h-96 overflow-y-auto space-y-3" id="chat-messages">
            @foreach($messages as $message)
                <div class="flex {{ $message['role'] === 'user' ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-xs lg:max-w-md px-4 py-2 rounded-lg {{ $message['role'] === 'user' ? 'bg-blue-500 text-white' : 'bg-gray-100 text-gray-800' }}">
                        <div class="text-sm whitespace-pre-line">{!! nl2br(e($message['content'])) !!}</div>
                    </div>
                </div>
            @endforeach

            @if($isLoading)
                <div class="flex justify-start">
                    <div class="max-w-xs lg:max-w-md px-4 py-2 rounded-lg bg-gray-100 text-gray-800">
                        <div class="text-sm">
                            <div class="flex items-center space-x-2">
                                <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-500"></div>
                                <span>AI sedang berpikir...</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="border-t border-gray-200 p-4 md-5">
            <form wire:submit.prevent="sendMessage" class="flex space-x-2">
                <input 
                    type="text" 
                    wire:model="userInput" 
                    placeholder="Masukkan Pesan"
                    class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    {{ $isLoading ? 'disabled' : '' }}
                >
                <button 
                    type="submit" 
                    class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed"
                    {{ $isLoading ? 'disabled' : '' }}
                >
                    @if($isLoading)
                        <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white"></div>
                    @else
                        Kirim
                    @endif
                </button>
            </form>
        </div>
    </div>

</div>

<script>
    document.addEventListener('livewire:updated', function () {
        const messagesContainer = document.getElementById('chat-messages');
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    });
</script>