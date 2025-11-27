<x-app-layout>
    <div class="pt-16 min-h-screen bg-gray-50 dark:bg-aura-dark">
        <div class="max-w-2xl mx-auto px-4 py-8">
            <!-- Header -->
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-aura-text-primary dark:text-white">Notifications</h2>
                @if($notifications->where('read', false)->count() > 0)
                    <form action="{{ route('notifications.read-all') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-sm text-aura-primary hover:underline">
                            Mark all as read
                        </button>
                    </form>
                @endif
            </div>

            <!-- Notifications List -->
            <div class="space-y-2">
                @forelse($notifications as $notification)
                    <div class="bg-white dark:bg-gray-900 rounded-lg shadow-sm border border-gray-100 dark:border-gray-800 p-4 {{ !$notification->read ? 'bg-aura-secondary/10 dark:bg-aura-primary/10' : '' }} hover:shadow-md transition">
                        <div class="flex items-start space-x-3">
                            <!-- Actor Avatar -->
                            <a href="{{ route('profile.show', $notification->actor->username ?? $notification->actor->id) }}">
                                @if($notification->actor->avatar)
                                    <img src="{{ Storage::url($notification->actor->avatar) }}" alt="{{ $notification->actor->name }}" class="w-12 h-12 rounded-full object-cover">
                                @else
                                    <div class="w-12 h-12 rounded-full bg-aura-primary text-white flex items-center justify-center font-semibold">
                                        {{ strtoupper(substr($notification->actor->name, 0, 1)) }}
                                    </div>
                                @endif
                            </a>

                            <!-- Notification Content -->
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between">
                                    <div>
                                        <a href="{{ route('profile.show', $notification->actor->username ?? $notification->actor->id) }}" class="font-semibold text-aura-text-primary dark:text-white hover:underline">
                                            {{ $notification->actor->name }}
                                        </a>
                                        
                                        @if($notification->type === 'like')
                                            <span class="text-aura-text-secondary dark:text-gray-400">liked your post</span>
                                        @elseif($notification->type === 'comment')
                                            <span class="text-aura-text-secondary dark:text-gray-400">commented on your post</span>
                                            @if(isset($notification->data['comment']))
                                                <p class="text-sm text-aura-text-secondary dark:text-gray-400 mt-1">
                                                    "{{ Str::limit($notification->data['comment'], 50) }}"
                                                </p>
                                            @endif
                                        @elseif($notification->type === 'mention')
                                            <span class="text-aura-text-secondary dark:text-gray-400">mentioned you in a post</span>
                                            @if(isset($notification->data['post_caption']))
                                                <p class="text-sm text-aura-text-secondary dark:text-gray-400 mt-1">
                                                    "{{ $notification->data['post_caption'] }}"
                                                </p>
                                            @endif
                                        @elseif($notification->type === 'follow')
                                            <span class="text-aura-text-secondary dark:text-gray-400">started following you</span>
                                        @endif

                                        <p class="text-xs text-aura-text-secondary dark:text-gray-500 mt-1">
                                            {{ $notification->created_at->diffForHumans() }}
                                        </p>
                                    </div>

                                    <!-- Unread Indicator -->
                                    @if(!$notification->read)
                                        <div class="w-2 h-2 bg-aura-primary rounded-full mt-2"></div>
                                    @endif
                                </div>

                                <!-- Action Buttons -->
                                <div class="flex items-center space-x-4 mt-3">
                                    @if($notification->notifiable_type === 'App\Models\Post' && $notification->notifiable)
                                        <a href="{{ route('posts.show', $notification->notifiable_id) }}" class="text-sm text-aura-primary hover:underline">
                                            View Post
                                        </a>
                                    @elseif($notification->type === 'follow')
                                        <a href="{{ route('profile.show', $notification->actor->username ?? $notification->actor->id) }}" class="text-sm text-aura-primary hover:underline">
                                            View Profile
                                        </a>
                                    @endif

                                    @if(!$notification->read)
                                        <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="text-sm text-gray-500 dark:text-gray-400 hover:text-aura-primary">
                                                Mark as read
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12">
                        <svg class="w-16 h-16 mx-auto text-gray-400 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        <h3 class="mt-4 text-lg font-semibold text-aura-text-primary dark:text-white">No notifications yet</h3>
                        <p class="mt-2 text-aura-text-secondary dark:text-gray-400">When someone likes, comments, or follows you, you'll see it here.</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($notifications->hasPages())
                <div class="mt-6">
                    {{ $notifications->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
