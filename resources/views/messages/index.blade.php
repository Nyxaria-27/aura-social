<x-app-layout>
    <div class="pt-16 pb-20 md:pb-6 min-h-screen bg-gray-50 dark:bg-aura-dark">
        <div class="max-w-4xl mx-auto px-4 py-6">
            
            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-aura-text-primary dark:text-white">Messages</h1>
                <p class="text-aura-text-secondary dark:text-gray-400 mt-1">Your conversations</p>
            </div>

            <!-- Conversations List -->
            @if($conversations->count() > 0)
            <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 divide-y divide-gray-100 dark:divide-gray-800">
                @foreach($conversations as $conversation)
                @php 
                    $otherUser = $conversation->getOtherUser(Auth::id());
                    $lastMsg = $conversation->lastMessage;
                    $hasUnread = $conversation->hasUnreadMessages(Auth::id());
                @endphp
                <a href="{{ route('messages.show', $otherUser->id) }}" class="flex items-center p-4 hover:bg-gray-50 dark:hover:bg-gray-800 transition {{ $hasUnread ? 'bg-blue-50 dark:bg-blue-900/10' : '' }}">
                    <!-- Avatar -->
                    <div class="flex-shrink-0 relative">
                        @if($otherUser->avatar)
                            <img src="{{ Storage::url($otherUser->avatar) }}" alt="{{ $otherUser->name }}" class="w-14 h-14 rounded-full object-cover">
                        @else
                            <div class="w-14 h-14 rounded-full bg-aura-primary text-white flex items-center justify-center font-bold text-xl">
                                {{ strtoupper(substr($otherUser->name, 0, 1)) }}
                            </div>
                        @endif
                        @if($hasUnread)
                            <div class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 rounded-full border-2 border-white dark:border-gray-900"></div>
                        @endif
                    </div>

                    <!-- Conversation Info -->
                    <div class="ml-4 flex-1 min-w-0">
                        <div class="flex items-center justify-between">
                            <p class="font-semibold text-aura-text-primary dark:text-white truncate {{ $hasUnread ? 'font-bold' : '' }}">
                                {{ $otherUser->name }}
                            </p>
                            @if($lastMsg)
                                <p class="text-xs text-aura-text-secondary dark:text-gray-500">
                                    {{ $lastMsg->created_at->diffForHumans() }}
                                </p>
                            @endif
                        </div>
                        <p class="text-sm text-aura-text-secondary dark:text-gray-400">
                            @<!-- -->{{ $otherUser->username ?? 'user' . $otherUser->id }}
                        </p>
                        @if($lastMsg)
                            <p class="text-sm text-aura-text-secondary dark:text-gray-400 truncate mt-1 {{ $hasUnread ? 'font-semibold' : '' }}">
                                @if($lastMsg->sender_id == Auth::id())
                                    <span class="text-gray-500">You: </span>
                                @endif
                                {{ Str::limit($lastMsg->message, 50) }}
                            </p>
                        @endif
                    </div>

                    <!-- Unread Badge -->
                    @if($hasUnread)
                        <div class="ml-2 flex-shrink-0">
                            <div class="bg-red-500 text-white text-xs font-bold rounded-full h-6 w-6 flex items-center justify-center">
                                {{ $conversation->unreadMessagesCount(Auth::id()) }}
                            </div>
                        </div>
                    @endif
                </a>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $conversations->links() }}
            </div>
            @else
            <!-- Empty State -->
            <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </svg>
                <h3 class="mt-4 text-lg font-medium text-aura-text-primary dark:text-white">No messages yet</h3>
                <p class="mt-2 text-aura-text-secondary dark:text-gray-400">Start a conversation by visiting someone's profile</p>
            </div>
            @endif

        </div>
    </div>
</x-app-layout>
