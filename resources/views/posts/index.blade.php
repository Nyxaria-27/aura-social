<x-app-layout>
    <div class="pt-16">
        <!-- Stories Bar -->
        <div class="bg-white dark:bg-gray-900 border-b border-gray-100 dark:border-gray-800 py-4">
            <div class="max-w-4xl mx-auto px-4">
                <div class="flex space-x-4 overflow-x-auto scrollbar-hide">
                    <!-- Add Story -->
                    <a href="{{ route('stories.create') }}" class="flex flex-col items-center space-y-1 flex-shrink-0">
                        <div class="w-16 h-16 rounded-full bg-gradient-to-br from-aura-primary to-aura-secondary flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                        </div>
                        <span class="text-xs text-aura-text-secondary dark:text-gray-400">Add Story</span>
                    </a>

                    <!-- Active stories from followed users + self -->
                    @if(isset($stories) && $stories->count())
                        @foreach($stories as $userId => $userStories)
                            @php
                                $first = $userStories->first();
                                $u = $first->user;
                            @endphp
                            <a href="{{ route('stories.show', $userId) }}" class="flex flex-col items-center space-y-1 flex-shrink-0">
                                <div class="w-16 h-16 rounded-full p-0.5 bg-gradient-to-br from-aura-secondary to-aura-primary">
                                    <div class="w-full h-full rounded-full overflow-hidden border-2 border-white">
                                        @if($first->image)
                                            <img src="{{ Storage::url($first->image) }}" alt="{{ $u->name }}" class="w-full h-full object-cover">
                                        @elseif($first->video)
                                            <!-- show video thumbnail fallback to avatar -->
                                            @if($u->avatar)
                                                <img src="{{ Storage::url($u->avatar) }}" alt="{{ $u->name }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-sm text-aura-text-secondary">{{ strtoupper(substr($u->name,0,1)) }}</div>
                                            @endif
                                        @else
                                            @if($u->avatar)
                                                <img src="{{ Storage::url($u->avatar) }}" alt="{{ $u->name }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-sm text-aura-text-secondary">{{ strtoupper(substr($u->name,0,1)) }}</div>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                                <span class="text-xs text-aura-text-secondary dark:text-gray-400">{{ $u->name }}</span>
                            </a>
                        @endforeach
                    @else
                        <div class="flex items-center space-x-4">
                            <p class="text-sm text-aura-text-secondary dark:text-gray-400">No stories yet</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Feed -->
        <div class="max-w-4xl mx-auto px-4 py-6">
            @if(session('success'))
                <div class="mb-4 p-4 bg-aura-success/10 border border-aura-success/20 text-aura-success rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @forelse($posts as $post)
                <!-- Post Card -->
                <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 mb-6 overflow-hidden">
                    <!-- Post Header -->
                    <div class="flex items-center justify-between p-4">
                        <div class="flex items-center space-x-3">
                            <a href="{{ route('profile.show', $post->user->username ?? $post->user->id) }}">
                                @if($post->user->avatar)
                                    <img src="{{ Storage::url($post->user->avatar) }}" alt="{{ $post->user->name }}" class="w-10 h-10 rounded-full object-cover">
                                @else
                                    <div class="w-10 h-10 rounded-full bg-aura-primary text-white flex items-center justify-center font-semibold">
                                        {{ strtoupper(substr($post->user->name, 0, 1)) }}
                                    </div>
                                @endif
                            </a>
                            <div>
                                <a href="{{ route('profile.show', $post->user->username ?? $post->user->id) }}" class="font-semibold text-aura-text-primary dark:text-white hover:underline">
                                    {{ $post->user->name }}
                                </a>
                                <p class="text-xs text-aura-text-secondary dark:text-gray-400">{{ $post->created_at->diffForHumans() }}</p>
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
                                <a href="{{ route('posts.edit', $post) }}" class="block px-4 py-2 text-sm text-aura-text-primary dark:text-white hover:bg-gray-50 dark:hover:bg-gray-700">Edit</a>
                                <form action="{{ route('posts.destroy', $post) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-aura-danger hover:bg-gray-50 dark:hover:bg-gray-700" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Post Image/Video -->
                    @if($post->image)
                        <img src="{{ Storage::url($post->image) }}" alt="Post image" class="w-full object-cover max-h-[600px]">
                    @elseif($post->video)
                        <video controls class="w-full max-h-[600px]">
                            <source src="{{ Storage::url($post->video) }}" type="video/mp4">
                        </video>
                    @endif

                    <!-- Post Actions -->
                    <div class="p-4">
                        <div class="flex items-center space-x-4 mb-3">
                            <form action="{{ route('likes.toggle', $post) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="flex items-center space-x-1 hover:opacity-70 transition">
                                    @if($post->isLikedBy(Auth::user()))
                                        <svg class="w-6 h-6 text-red-500 fill-current" viewBox="0 0 20 20">
                                            <path d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"></path>
                                        </svg>
                                    @else
                                        <svg class="w-6 h-6 text-aura-text-primary dark:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                        </svg>
                                    @endif
                                </button>
                            </form>
                            <a href="{{ route('posts.show', $post) }}" class="flex items-center space-x-1 hover:opacity-70 transition">
                                <svg class="w-6 h-6 text-aura-text-primary dark:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                </svg>
                            </a>
                        </div>

                        <!-- Likes Count -->
                        <p class="font-semibold text-sm text-aura-text-primary dark:text-white mb-2">{{ $post->likesCount() }} likes</p>

                        <!-- Caption -->
                        @if($post->caption)
                            <p class="text-sm text-aura-text-primary dark:text-gray-300">
                                <a href="{{ route('profile.show', $post->user->username ?? $post->user->id) }}" class="font-semibold hover:underline">{{ $post->user->name }}</a>
                                {!! Str::linkify($post->caption) !!}
                            </p>
                        @endif

                        <!-- View Comments -->
                        @if($post->commentsCount() > 0)
                            <a href="{{ route('posts.show', $post) }}" class="text-sm text-aura-text-secondary dark:text-gray-400 hover:text-aura-text-primary dark:hover:text-white mt-2 block">
                                View all {{ $post->commentsCount() }} comments
                            </a>
                        @endif

                        <!-- Add Comment Form -->
                        <form action="{{ route('comments.store', $post) }}" method="POST" class="mt-3 flex items-center border-t border-gray-100 dark:border-gray-800 pt-3">
                            @csrf
                            <input type="text" name="content" placeholder="Add a comment..." class="flex-1 border-0 bg-transparent dark:text-white focus:ring-0 text-sm placeholder-aura-text-secondary dark:placeholder-gray-500" required>
                            <button type="submit" class="text-aura-primary font-semibold text-sm hover:text-aura-primary/80">Post</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-center py-12">
                    <svg class="w-16 h-16 text-aura-text-secondary dark:text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                    <h3 class="text-lg font-semibold text-aura-text-primary dark:text-white mb-2">No posts yet</h3>
                    <p class="text-aura-text-secondary dark:text-gray-400 mb-4">Start following people to see their posts here!</p>
                    <a href="{{ route('posts.create') }}" class="inline-block px-6 py-2 bg-aura-primary text-white rounded-lg hover:bg-aura-primary/90 transition">
                        Create Your First Post
                    </a>
                </div>
            @endforelse

            <!-- Pagination -->
            <div class="mt-6">
                {{ $posts->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
