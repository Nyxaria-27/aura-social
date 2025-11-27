<x-app-layout>
    <div class="pt-16 pb-20 md:pb-6 min-h-screen bg-gray-50 dark:bg-aura-dark">
        <div class="max-w-4xl mx-auto px-4 py-8">
            <!-- Back Button -->
            <a href="{{ route('home') }}" class="inline-flex items-center text-aura-text-secondary dark:text-gray-400 hover:text-aura-text-primary dark:hover:text-white mb-4">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Feed
            </a>

            <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden">
                <!-- Post Header -->
                <div class="flex items-center justify-between p-4 border-b border-gray-100 dark:border-gray-800">
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('profile.show', $post->user->username ?? $post->user->id) }}">
                            @if($post->user->avatar)
                                <img src="{{ Storage::url($post->user->avatar) }}" alt="{{ $post->user->name }}" class="w-12 h-12 rounded-full object-cover">
                            @else
                                <div class="w-12 h-12 rounded-full bg-aura-primary text-white flex items-center justify-center font-semibold text-lg">
                                    {{ strtoupper(substr($post->user->name, 0, 1)) }}
                                </div>
                            @endif
                        </a>
                        <div>
                            <a href="{{ route('profile.show', $post->user->username ?? $post->user->id) }}" class="font-semibold text-aura-text-primary dark:text-white hover:underline">
                                {{ $post->user->name }}
                            </a>
                            <p class="text-sm text-aura-text-secondary dark:text-gray-400">{{ $post->created_at->format('M d, Y \a\t H:i') }}</p>
                        </div>
                    </div>
                    @if(Auth::id() === $post->user_id)
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="p-2 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-full">
                            <svg class="w-5 h-5 text-aura-text-secondary dark:text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"></path>
                            </svg>
                        </button>
                        <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-100 dark:border-gray-700 z-10">
                            <a href="{{ route('posts.edit', $post) }}" class="block px-4 py-2 text-sm text-aura-text-primary dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">Edit</a>
                            <form action="{{ route('posts.destroy', $post) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-gray-50 dark:hover:bg-gray-700" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Post Media -->
                @if($post->image)
                    <img src="{{ Storage::url($post->image) }}" alt="Post image" class="w-full object-cover">
                @elseif($post->video)
                    <video controls class="w-full">
                        <source src="{{ Storage::url($post->video) }}" type="video/mp4">
                    </video>
                @endif

                <!-- Post Content & Interactions -->
                <div class="p-6">
                    <!-- Actions -->
                    <div class="flex items-center space-x-4 mb-4">
                        <form action="{{ route('likes.toggle', $post) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="flex items-center space-x-2 hover:opacity-70 transition">
                                @if($post->isLikedBy(Auth::user()))
                                    <svg class="w-7 h-7 text-red-500 fill-current" viewBox="0 0 20 20">
                                        <path d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"></path>
                                    </svg>
                                @else
                                    <svg class="w-7 h-7 text-aura-text-primary dark:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                    </svg>
                                @endif
                            </button>
                        </form>
                    </div>

                    <!-- Likes Count -->
                    <p class="font-bold text-aura-text-primary dark:text-white mb-4">{{ $post->likesCount() }} likes</p>

                    <!-- Caption -->
                    @if($post->caption)
                        <div class="mb-4">
                            <p class="text-aura-text-primary dark:text-gray-300">
                                <a href="{{ route('profile.show', $post->user->username ?? $post->user->id) }}" class="font-semibold hover:underline">{{ $post->user->name }}</a>
                                <span class="ml-2">{!! Str::linkify($post->caption) !!}</span>
                            </p>
                        </div>
                    @endif

                    <!-- Comments Section -->
                    <div class="border-t border-gray-100 dark:border-gray-800 pt-4">
                        <h3 class="font-semibold text-aura-text-primary dark:text-white mb-4">Comments ({{ $post->comments->count() }})</h3>
                        
                        <div class="space-y-4 mb-4 max-h-96 overflow-y-auto">
                            @forelse($post->comments as $comment)
                                <div class="flex space-x-3">
                                    <a href="{{ route('profile.show', $comment->user->username ?? $comment->user->id) }}">
                                        @if($comment->user->avatar)
                                            <img src="{{ Storage::url($comment->user->avatar) }}" alt="{{ $comment->user->name }}" class="w-8 h-8 rounded-full object-cover">
                                        @else
                                            <div class="w-8 h-8 rounded-full bg-aura-secondary text-aura-text-primary flex items-center justify-center font-semibold text-sm">
                                                {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                                            </div>
                                        @endif
                                    </a>
                                    <div class="flex-1">
                                        <div class="bg-gray-50 dark:bg-gray-800 rounded-lg px-3 py-2">
                                            <a href="{{ route('profile.show', $comment->user->username ?? $comment->user->id) }}" class="font-semibold text-sm text-aura-text-primary dark:text-white hover:underline">
                                                {{ $comment->user->name }}
                                            </a>
                                            <p class="text-sm text-aura-text-primary dark:text-gray-300 mt-1">{{ $comment->content }}</p>
                                        </div>
                                        <div class="flex items-center space-x-3 mt-1 px-3">
                                            <span class="text-xs text-aura-text-secondary dark:text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                                            @if(Auth::id() === $comment->user_id || Auth::id() === $post->user_id)
                                                <form action="{{ route('comments.destroy', $comment) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-xs text-red-600 dark:text-red-400 hover:underline" onclick="return confirm('Delete this comment?')">Delete</button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-center text-aura-text-secondary dark:text-gray-400 py-8">No comments yet. Be the first to comment!</p>
                            @endforelse
                        </div>

                        <!-- Add Comment -->
                        <form action="{{ route('comments.store', $post) }}" method="POST" class="flex items-center space-x-3 border-t border-gray-100 dark:border-gray-800 pt-4">
                            @csrf
                            <input 
                                type="text" 
                                name="content" 
                                placeholder="Add a comment..." 
                                class="flex-1 rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-aura-text-primary dark:text-white focus:border-aura-primary focus:ring focus:ring-aura-primary/20" 
                                required>
                            <button type="submit" class="px-6 py-2 bg-aura-primary text-white rounded-lg font-semibold hover:bg-aura-primary/90 transition">
                                Post
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
