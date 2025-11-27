<x-app-layout>
    <div class="pt-16 min-h-screen bg-gray-50 dark:bg-aura-dark">
        <!-- Profile Header -->
        <div class="bg-white dark:bg-gray-900 border-b border-gray-100 dark:border-gray-800">
            <div class="max-w-4xl mx-auto px-4">
                <!-- Cover Photo -->
                <div class="relative">
                    @if($user->cover_photo)
                        <img src="{{ Storage::url($user->cover_photo) }}" alt="Cover" class="w-full h-48 md:h-64 object-cover">
                    @else
                        <div class="w-full h-48 md:h-64 bg-gradient-to-br from-aura-primary to-aura-secondary"></div>
                    @endif
                    
                    <!-- Gradient Fade to Transparent at Bottom -->
                    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-transparent to-white dark:to-gray-900 pointer-events-none"></div>
                </div>

                <!-- Profile Info -->
                <div class="relative px-4 pb-4">
                    
                    <div class="relative flex flex-col md:flex-row md:items-end md:space-x-5 -mt-16 md:-mt-20">
                        <!-- Avatar -->
                        <div class="flex-shrink-0">
                            @if($user->avatar)
                                <img src="{{ Storage::url($user->avatar) }}" alt="{{ $user->name }}" class="w-32 h-32 md:w-40 md:h-40 rounded-full object-cover border-4 border-white dark:border-gray-900 shadow-lg">
                            @else
                                <div class="w-32 h-32 md:w-40 md:h-40 rounded-full bg-aura-primary text-white flex items-center justify-center font-bold text-5xl border-4 border-white dark:border-gray-900 shadow-lg">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @endif
                        </div>

                        <!-- Name & Actions -->
                        <div class="flex-1 mt-4 md:mt-0 md:pb-4">
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                                <div>
                                    <div class="flex items-center space-x-3">
                                        <h1 class="text-2xl md:text-3xl font-bold text-aura-text-primary dark:text-white drop-shadow-lg">{{ $user->name }}</h1>
                                        @if($user->is_banned)
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-400 border border-red-200 dark:border-red-800">
                                                Account Suspended
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-aura-text-secondary dark:text-gray-400 drop-shadow-md">@<!-- -->{{ $user->username ?? 'user' . $user->id }}</p>
                                </div>

                                <div class="mt-4 md:mt-0 flex items-center space-x-3">
                                    @if(Auth::id() === $user->id)
                                        <a href="{{ route('profile.edit-user') }}" class="px-6 py-2 bg-aura-primary text-white rounded-lg font-semibold hover:bg-aura-primary/90 transition shadow-lg">
                                            Edit Profile
                                        </a>
                                    @else
                                        @if($user->is_banned)
                                            <!-- Disabled buttons for banned users -->
                                            <button disabled class="px-6 py-2 bg-gray-300 dark:bg-gray-700 text-gray-500 dark:text-gray-500 rounded-lg font-semibold cursor-not-allowed opacity-60">
                                                Follow
                                            </button>
                                            <button disabled class="px-6 py-2 bg-gray-300 dark:bg-gray-700 text-gray-500 dark:text-gray-500 border border-gray-400 dark:border-gray-600 rounded-lg font-semibold cursor-not-allowed opacity-60 flex items-center">
                                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                                </svg>
                                                Message
                                            </button>
                                        @else
                                            <form action="{{ route('follow.toggle', $user) }}" method="POST" class="inline-block">
                                                @csrf
                                                @if(Auth::user()->isFollowing($user))
                                                    <button type="submit" class="px-6 py-2 bg-gray-200 dark:bg-gray-700 text-aura-text-primary dark:text-gray-300 rounded-lg font-semibold hover:bg-gray-300 dark:hover:bg-gray-600 transition shadow-lg">
                                                        Following
                                                    </button>
                                                @else
                                                    <button type="submit" class="px-6 py-2 bg-aura-primary text-white rounded-lg font-semibold hover:bg-aura-primary/90 transition shadow-lg">
                                                        Follow
                                                    </button>
                                                @endif
                                            </form>
                                            <a href="{{ route('messages.show', $user->id) }}" class="px-6 py-2 bg-white dark:bg-gray-800 text-aura-text-primary dark:text-white border border-gray-300 dark:border-gray-700 rounded-lg font-semibold hover:bg-gray-50 dark:hover:bg-gray-700 transition shadow-lg flex items-center">
                                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                                </svg>
                                                Message
                                            </a>
                                        @endif
                                    @endif
                                </div>
                            </div>

                            <!-- Stats -->
                            <div class="flex items-center space-x-6 mt-4 ">
                                <div>
                                    <span class="font-bold text-aura-text-primary dark:text-white">{{ $user->posts->count() }}</span>
                                    <span class="text-aura-text-secondary dark:text-gray-400 text-sm ml-1">posts</span>
                                </div>
                                <a href="{{ route('profile.followers', $user->username ?? $user->id) }}" class="hover:text-aura-primary transition">
                                    <span class="font-bold text-aura-text-primary dark:text-white">{{ $user->followers->count() }}</span>
                                    <span class="text-aura-text-secondary dark:text-gray-400 text-sm ml-1">followers</span>
                                </a>
                                <a href="{{ route('profile.following', $user->username ?? $user->id) }}" class="hover:text-aura-primary transition">
                                    <span class="font-bold text-aura-text-primary dark:text-white">{{ $user->following->count() }}</span>
                                    <span class="text-aura-text-secondary dark:text-gray-400 text-sm ml-1">following</span>
                                </a>
                            </div>

                            <!-- Bio -->
                            @if($user->bio)
                                <p class="mt-4 text-aura-text-primary dark:text-gray-300 max-w-2xl">{{ $user->bio }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Posts Grid -->
        <div class="max-w-4xl mx-auto px-4 py-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-300 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if($posts->count() > 0)
                <div class="grid grid-cols-3 gap-1 md:gap-2">
                    @foreach($posts as $post)
                        <a href="{{ route('posts.show', $post) }}" class="relative aspect-square group">
                            @if($post->image)
                                <img src="{{ Storage::url($post->image) }}" alt="Post" class="w-full h-full object-cover">
                            @elseif($post->video)
                                <video class="w-full h-full object-cover">
                                    <source src="{{ Storage::url($post->video) }}" type="video/mp4">
                                </video>
                                <div class="absolute top-2 right-2">
                                    <svg class="w-5 h-5 text-white drop-shadow" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z"></path>
                                    </svg>
                                </div>
                            @else
                                <div class="w-full h-full bg-gray-200 dark:bg-gray-800 flex items-center justify-center">
                                    <p class="text-xs text-aura-text-secondary dark:text-gray-400 p-2 text-center line-clamp-3">{{ $post->caption }}</p>
                                </div>
                            @endif
                            
                            <!-- Hover Overlay -->
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center space-x-6 text-white">
                                <div class="flex items-center space-x-1">
                                    <svg class="w-6 h-6 fill-current" viewBox="0 0 20 20">
                                        <path d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"></path>
                                    </svg>
                                    <span class="font-semibold">{{ $post->likesCount() }}</span>
                                </div>
                                <div class="flex items-center space-x-1">
                                    <svg class="w-6 h-6 fill-current" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="font-semibold">{{ $post->commentsCount() }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $posts->links() }}
                </div>
            @else
                <div class="text-center py-12">
                    <svg class="w-16 h-16 text-aura-text-secondary dark:text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <h3 class="text-lg font-semibold text-aura-text-primary dark:text-white mb-2">No posts yet</h3>
                    @if(Auth::id() === $user->id)
                        <p class="text-aura-text-secondary dark:text-gray-400 mb-4">Share your first post with the world!</p>
                        <a href="{{ route('posts.create') }}" class="inline-block px-6 py-2 bg-aura-primary text-white rounded-lg hover:bg-aura-primary/90 transition">
                            Create Post
                        </a>
                    @else
                        <p class="text-aura-text-secondary dark:text-gray-400">This user hasn't posted anything yet.</p>
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
