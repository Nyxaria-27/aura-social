<x-app-layout>
    <div class="min-h-screen bg-gray-100 dark:bg-aura-dark pt-20 pb-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-6 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-800 dark:text-green-400 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Header -->
            <div class="mb-8 flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Post Management</h1>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Manage all posts on the platform</p>
                </div>
                <a href="{{ route('admin.dashboard') }}" 
                   class="px-4 py-2 bg-gray-200 dark:bg-gray-800 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-700 transition">
                    ← Back to Dashboard
                </a>
            </div>

            <!-- Search & Filter -->
            <div class="bg-white dark:bg-gray-900 rounded-lg shadow-md p-6 mb-6 border border-gray-200 dark:border-gray-800">
                <form method="GET" action="{{ route('admin.posts.index') }}" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Search -->
                        <div class="md:col-span-2">
                            <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Search</label>
                            <input type="text" 
                                   name="search" 
                                   id="search" 
                                   value="{{ request('search') }}" 
                                   placeholder="Search by caption or username..."
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:text-white">
                        </div>

                        <!-- Visibility Filter -->
                        <div>
                            <label for="visibility" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Visibility</label>
                            <select name="visibility" 
                                    id="visibility" 
                                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:text-white">
                                <option value="">All Posts</option>
                                <option value="public" {{ request('visibility') == 'public' ? 'selected' : '' }}>Public</option>
                                <option value="followers" {{ request('visibility') == 'followers' ? 'selected' : '' }}>Followers Only</option>
                                <option value="private" {{ request('visibility') == 'private' ? 'selected' : '' }}>Private</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex space-x-3">
                        <button type="submit" 
                                class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            Apply Filters
                        </button>
                        <a href="{{ route('admin.posts.index') }}" 
                           class="px-6 py-2 bg-gray-200 dark:bg-gray-800 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-700 transition">
                            Clear
                        </a>
                    </div>
                </form>
            </div>

            <!-- Posts Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-6">
                @forelse($posts as $post)
                    <div class="bg-white dark:bg-gray-900 rounded-lg shadow-md border border-gray-200 dark:border-gray-800 overflow-hidden hover:shadow-lg transition">
                        <!-- Post Image/Video -->
                        <a href="{{ route('admin.posts.show', $post) }}" class="block">
                            @if($post->image)
                                <div class="aspect-square bg-gray-200 dark:bg-gray-800">
                                    <img src="{{ Storage::url($post->image) }}" 
                                         alt="Post" 
                                         class="w-full h-full object-cover">
                                </div>
                            @elseif($post->video)
                                <div class="aspect-square bg-gray-200 dark:bg-gray-800 relative">
                                    <video class="w-full h-full object-cover">
                                        <source src="{{ Storage::url($post->video) }}" type="video/mp4">
                                    </video>
                                    <div class="absolute inset-0 flex items-center justify-center bg-black/30">
                                        <svg class="w-12 h-12 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"/>
                                        </svg>
                                    </div>
                                </div>
                            @else
                                <div class="aspect-square bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
                                    <span class="text-white text-sm">Text Only Post</span>
                                </div>
                            @endif
                        </a>

                        <!-- Post Info -->
                        <div class="p-4">
                            <!-- User -->
                            <div class="flex items-center mb-3">
                                <x-user-avatar :user="$post->user" size="sm" />
                                <div class="ml-2 flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $post->user->name }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">@<span>{{ $post->user->username }}</span></p>
                                </div>
                            </div>

                            <!-- Caption -->
                            <p class="text-sm text-gray-700 dark:text-gray-300 mb-3 line-clamp-2">
                                {{ $post->caption }}
                            </p>

                            <!-- Stats -->
                            <div class="flex items-center justify-between text-xs text-gray-500 dark:text-gray-400 mb-3">
                                <span>{{ $post->likes_count }} likes</span>
                                <span>{{ $post->comments_count }} comments</span>
                            </div>

                            <!-- Actions -->
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.posts.show', $post) }}" 
                                   class="flex-1 px-3 py-2 text-center text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                    View
                                </a>
                                <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" class="flex-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            onclick="return confirm('Are you sure you want to delete this post?')"
                                            class="w-full px-3 py-2 text-sm bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-gray-500 dark:text-gray-400">No posts found</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($posts->hasPages())
                <div class="bg-white dark:bg-gray-900 rounded-lg shadow-md border border-gray-200 dark:border-gray-800 px-6 py-4">
                    {{ $posts->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
