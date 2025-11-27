<x-app-layout>
    <div class="pt-16 pb-20 md:pb-6 min-h-screen bg-gray-50 dark:bg-aura-dark">
        <div class="max-w-6xl mx-auto px-4 py-6">
            
            <!-- Page Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-aura-text-primary dark:text-white">Explore</h1>
                <p class="text-aura-text-secondary dark:text-gray-400 mt-1">Discover new people and trending content</p>
            </div>

            <!-- Suggested Users to Follow -->
            @if($suggestedUsers->count() > 0)
            <div class="mb-8">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-semibold text-aura-text-primary dark:text-white">Suggested For You</h2>
                </div>
                
                <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 divide-y divide-gray-100 dark:divide-gray-800">
                    @foreach($suggestedUsers as $user)
                    <div class="p-4 flex items-center justify-between hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                        <a href="{{ route('profile.show', $user->username ?? $user->id) }}" class="flex items-center flex-1 min-w-0">
                            @if($user->avatar)
                                <img src="{{ Storage::url($user->avatar) }}" alt="{{ $user->name }}" class="w-12 h-12 rounded-full object-cover">
                            @else
                                <div class="w-12 h-12 rounded-full bg-aura-primary text-white flex items-center justify-center font-bold text-lg">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @endif
                            <div class="ml-4 flex-1 min-w-0">
                                <p class="font-semibold text-aura-text-primary dark:text-white truncate">{{ $user->name }}</p>
                                <p class="text-sm text-aura-text-secondary dark:text-gray-400">@<!-- -->{{ $user->username ?? 'user' . $user->id }}</p>
                                @if($user->bio)
                                    <p class="text-sm text-aura-text-secondary dark:text-gray-500 truncate mt-1">{{ $user->bio }}</p>
                                @endif
                            </div>
                        </a>
                        <form action="{{ route('follow.toggle', $user) }}" method="POST">
                            @csrf
                            <button type="submit" class="ml-4 px-4 py-2 bg-aura-primary text-white rounded-lg font-semibold hover:bg-aura-primary/90 transition">
                                Follow
                            </button>
                        </form>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Trending Posts -->
            @if($trendingPosts->count() > 0)
            <div class="mb-8">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-semibold text-aura-text-primary dark:text-white">
                        <span class="inline-flex items-center">
                            <svg class="w-5 h-5 mr-2 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                            </svg>
                            Trending This Week
                        </span>
                    </h2>
                </div>
                
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach($trendingPosts as $post)
                    <a href="{{ route('posts.show', $post) }}" class="group relative bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden hover:shadow-lg transition aspect-square">
                        @if($post->image)
                            <img src="{{ Storage::url($post->image) }}" alt="Post" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition"></div>
                        @elseif($post->video)
                            <video src="{{ Storage::url($post->video) }}" class="w-full h-full object-cover"></video>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition"></div>
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-aura-primary to-aura-secondary p-4 flex items-center justify-center">
                                <p class="text-white text-center line-clamp-6">{{ $post->caption }}</p>
                            </div>
                        @endif
                        
                        <!-- Stats Overlay -->
                        <div class="absolute bottom-0 left-0 right-0 p-3 text-white">
                            <div class="flex items-center space-x-4 text-sm font-semibold">
                                <span class="flex items-center drop-shadow-lg">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"></path>
                                    </svg>
                                    {{ $post->likes_count }}
                                </span>
                                <span class="flex items-center drop-shadow-lg">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                    </svg>
                                    {{ $post->comments->count() }}
                                </span>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Discovery Feed -->
            @if($discoveryPosts->count() > 0)
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-semibold text-aura-text-primary dark:text-white">Discover New Posts</h2>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($discoveryPosts as $post)
                    <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden hover:shadow-md transition">
                        <!-- Post Header -->
                        <div class="p-4 flex items-center">
                            <a href="{{ route('profile.show', $post->user->username ?? $post->user->id) }}" class="flex items-center flex-1 min-w-0">
                                @if($post->user->avatar)
                                    <img src="{{ Storage::url($post->user->avatar) }}" alt="{{ $post->user->name }}" class="w-10 h-10 rounded-full object-cover">
                                @else
                                    <div class="w-10 h-10 rounded-full bg-aura-primary text-white flex items-center justify-center font-bold">
                                        {{ strtoupper(substr($post->user->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div class="ml-3 flex-1 min-w-0">
                                    <p class="font-semibold text-aura-text-primary dark:text-white truncate">{{ $post->user->name }}</p>
                                    <p class="text-sm text-aura-text-secondary dark:text-gray-400">{{ $post->created_at->diffForHumans() }}</p>
                                </div>
                            </a>
                        </div>

                        <!-- Post Content -->
                        @if($post->caption)
                        <div class="px-4 pb-3">
                            <p class="text-aura-text-primary dark:text-gray-300">{{ Str::limit($post->caption, 150) }}</p>
                        </div>
                        @endif

                        <!-- Post Media -->
                        @if($post->image)
                        <a href="{{ route('posts.show', $post) }}" class="block">
                            <img src="{{ Storage::url($post->image) }}" alt="Post" class="w-full max-h-80 object-cover">
                        </a>
                        @elseif($post->video)
                        <a href="{{ route('posts.show', $post) }}" class="block">
                            <video src="{{ Storage::url($post->video) }}" class="w-full max-h-80 object-cover" controls></video>
                        </a>
                        @endif

                        <!-- Post Actions -->
                        <div class="p-4 flex items-center justify-between border-t border-gray-100 dark:border-gray-800">
                            <div class="flex items-center space-x-4">
                                <form action="{{ route('likes.toggle', $post) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="flex items-center space-x-1 text-aura-text-secondary dark:text-gray-400 hover:text-red-500 transition">
                                        @if($post->likes->contains('user_id', Auth::id()))
                                            <svg class="w-6 h-6 text-red-500 fill-current" viewBox="0 0 20 20">
                                                <path d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"></path>
                                            </svg>
                                        @else
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                            </svg>
                                        @endif
                                        <span class="text-sm font-medium">{{ $post->likes->count() }}</span>
                                    </button>
                                </form>

                                <a href="{{ route('posts.show', $post) }}" class="flex items-center space-x-1 text-aura-text-secondary dark:text-gray-400 hover:text-aura-primary transition">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                    </svg>
                                    <span class="text-sm font-medium">{{ $post->comments->count() }}</span>
                                </a>
                            </div>

                            <a href="{{ route('posts.show', $post) }}" class="text-sm text-aura-primary hover:text-aura-primary/80 font-medium">
                                View Post
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Empty State -->
            @if($suggestedUsers->count() === 0 && $trendingPosts->count() === 0 && $discoveryPosts->count() === 0)
            <div class="text-center py-16">
                <svg class="mx-auto h-16 w-16 text-gray-400 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                </svg>
                <h3 class="mt-4 text-xl font-medium text-aura-text-primary dark:text-white">Nothing to explore yet</h3>
                <p class="mt-2 text-aura-text-secondary dark:text-gray-400">Start following users and creating posts to see content here</p>
            </div>
            @endif

        </div>
    </div>
</x-app-layout>
