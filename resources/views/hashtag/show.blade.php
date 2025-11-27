<x-app-layout>
    <div class="pt-16 pb-20 md:pb-6 min-h-screen bg-gray-50 dark:bg-aura-dark">
        <div class="max-w-4xl mx-auto px-4 py-6">
            
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-aura-text-primary dark:text-white">#{{ $hashtag }}</h1>
                <p class="text-aura-text-secondary dark:text-gray-400 mt-1">{{ $posts->total() }} {{ Str::plural('post', $posts->total()) }}</p>
            </div>

            <!-- Posts Grid -->
            @if($posts->count() > 0)
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                @foreach($posts as $post)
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
                                {{ $post->likes->count() }}
                            </span>
                            <span class="flex items-center drop-shadow-lg">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                </svg>
                                {{ $post->comments->count() }}
                            </span>
                        </div>
                    </div>

                    <!-- User Info (on hover) -->
                    <div class="absolute top-0 left-0 right-0 p-3 opacity-0 group-hover:opacity-100 transition">
                        <div class="flex items-center">
                            @if($post->user->avatar)
                                <img src="{{ Storage::url($post->user->avatar) }}" alt="{{ $post->user->name }}" class="w-8 h-8 rounded-full object-cover border-2 border-white">
                            @else
                                <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center font-bold text-xs text-aura-primary border-2 border-white">
                                    {{ strtoupper(substr($post->user->name, 0, 1)) }}
                                </div>
                            @endif
                            <span class="ml-2 text-white text-sm font-semibold drop-shadow-lg">{{ $post->user->name }}</span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $posts->links() }}
            </div>
            @else
            <!-- Empty State -->
            <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                </svg>
                <h3 class="mt-4 text-lg font-medium text-aura-text-primary dark:text-white">No posts found</h3>
                <p class="mt-2 text-aura-text-secondary dark:text-gray-400">No posts with #{{ $hashtag }} yet</p>
            </div>
            @endif

        </div>
    </div>
</x-app-layout>
