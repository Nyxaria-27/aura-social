<x-app-layout>
    <div class="pt-16 pb-20 md:pb-6 min-h-screen bg-gray-50 dark:bg-aura-dark">
        <div class="max-w-4xl mx-auto px-4 py-6">
            
            <!-- Header with Back Button -->
            <div class="mb-6 flex items-center justify-between">
                <div class="flex items-center">
                    <a href="{{ route('messages.index') }}" class="mr-4 p-2 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg transition">
                        <svg class="w-6 h-6 text-aura-text-primary dark:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </a>
                    <div class="flex items-center">
                        @if($otherUser->avatar)
                            <img src="{{ Storage::url($otherUser->avatar) }}" alt="{{ $otherUser->name }}" class="w-10 h-10 rounded-full object-cover">
                        @else
                            <div class="w-10 h-10 rounded-full bg-aura-primary text-white flex items-center justify-center font-bold">
                                {{ strtoupper(substr($otherUser->name, 0, 1)) }}
                            </div>
                        @endif
                        <div class="ml-3">
                            <h1 class="text-lg font-bold text-aura-text-primary dark:text-white">{{ $otherUser->name }}</h1>
                            <p class="text-sm text-aura-text-secondary dark:text-gray-400">@<!-- -->{{ $otherUser->username ?? 'user' . $otherUser->id }}</p>
                        </div>
                    </div>
                </div>
                <a href="{{ route('profile.show', $otherUser->username ?? $otherUser->id) }}" class="text-sm text-aura-primary hover:underline">
                    View Profile
                </a>
            </div>

            <!-- Messages Container -->
            <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 flex flex-col" style="height: calc(100vh - 280px); min-height: 500px;">
                
                <!-- Messages List -->
                <div class="flex-1 overflow-y-auto p-6 space-y-4" id="messages-container">
                    @forelse($messages as $message)
                    <div class="flex {{ $message->sender_id == Auth::id() ? 'justify-end' : 'justify-start' }}">
                        <div class="flex items-end space-x-2 max-w-md {{ $message->sender_id == Auth::id() ? 'flex-row-reverse space-x-reverse' : '' }}">
                            <!-- Avatar -->
                            @if($message->sender_id != Auth::id())
                            <div class="flex-shrink-0">
                                @if($otherUser->avatar)
                                    <img src="{{ Storage::url($otherUser->avatar) }}" alt="{{ $otherUser->name }}" class="w-8 h-8 rounded-full object-cover">
                                @else
                                    <div class="w-8 h-8 rounded-full bg-aura-primary text-white flex items-center justify-center font-bold text-xs">
                                        {{ strtoupper(substr($otherUser->name, 0, 1)) }}
                                    </div>
                                @endif
                            </div>
                            @endif

                            <!-- Message Bubble -->
                            <div>
                                <div class="px-4 py-2 rounded-2xl {{ $message->sender_id == Auth::id() ? 'bg-aura-primary text-white' : 'bg-gray-100 dark:bg-gray-800 text-aura-text-primary dark:text-white' }}">
                                    <p class="break-words whitespace-pre-wrap">{{ $message->message }}</p>
                                </div>
                                <p class="text-xs text-aura-text-secondary dark:text-gray-500 mt-1 {{ $message->sender_id == Auth::id() ? 'text-right' : 'text-left' }}">
                                    {{ $message->created_at->format('g:i A') }}
                                </p>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="flex items-center justify-center h-full">
                        <div class="text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                            <h3 class="mt-4 text-lg font-medium text-aura-text-primary dark:text-white">No messages yet</h3>
                            <p class="mt-2 text-aura-text-secondary dark:text-gray-400">Start the conversation by sending a message</p>
                        </div>
                    </div>
                    @endforelse
                </div>

                <!-- Message Input Form -->
                <div class="border-t border-gray-100 dark:border-gray-800 p-4">
                    @if(session('success'))
                        <div class="mb-3 p-2 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-300 rounded-lg text-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('messages.store', $otherUser->id) }}" method="POST" class="flex items-end space-x-2">
                        @csrf
                        <div class="flex-1">
                            <textarea 
                                name="message" 
                                rows="1"
                                placeholder="Type a message..."
                                class="w-full px-4 py-2 border border-gray-200 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-aura-primary focus:border-transparent bg-white dark:bg-gray-800 text-aura-text-primary dark:text-white resize-none"
                                style="max-height: 120px;"
                                required
                                onkeydown="if(event.key === 'Enter' && !event.shiftKey) { event.preventDefault(); this.form.submit(); }"
                            ></textarea>
                            @error('message')
                                <p class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <button 
                            type="submit" 
                            class="px-6 py-2 bg-aura-primary text-white rounded-lg font-semibold hover:bg-aura-primary/90 transition flex-shrink-0"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                        </button>
                    </form>

                    <p class="text-xs text-aura-text-secondary dark:text-gray-500 mt-2 text-center">
                        Press Enter to send, Shift+Enter for new line
                    </p>
                </div>
            </div>

        </div>
    </div>

    <!-- Auto-scroll to bottom of messages -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('messages-container');
            if (container) {
                container.scrollTop = container.scrollHeight;
            }

            // Auto-resize textarea
            const textarea = document.querySelector('textarea[name="message"]');
            if (textarea) {
                textarea.addEventListener('input', function() {
                    this.style.height = 'auto';
                    this.style.height = Math.min(this.scrollHeight, 120) + 'px';
                });
            }
        });
    </script>
</x-app-layout>
