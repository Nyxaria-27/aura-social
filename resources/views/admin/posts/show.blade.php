<x-app-layout>
    <div class="min-h-screen bg-gray-100 dark:bg-aura-dark pt-20 pb-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-6 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-800 dark:text-green-400 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Header -->
            <div class="mb-8 flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Post Details</h1>
                </div>
                <a href="{{ route('admin.posts.index') }}" 
                   class="px-4 py-2 bg-gray-200 dark:bg-gray-800 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-700 transition">
                    ← Back to Posts
                </a>
            </div>

            <!-- Post Card -->
            <div class="bg-white dark:bg-gray-900 rounded-lg shadow-md border border-gray-200 dark:border-gray-800 overflow-hidden">
                <!-- Post Header -->
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-800">
                    <div class="flex items-center space-x-3">
                        <x-user-avatar :user="$post->user" size="md" />
                        <div>
                            <p class="font-semibold text-gray-900 dark:text-white">{{ $post->user->name }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">@<span>{{ $post->user->username }}</span> • {{ $post->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <a href="{{ route('admin.users.show', $post->user) }}" 
                       class="text-sm text-blue-600 dark:text-blue-400 hover:underline">
                        View User
                    </a>
                </div>

                <!-- Post Media -->
                @if($post->image)
                    <div class="bg-black">
                        <img src="{{ Storage::url($post->image) }}" 
                             alt="Post image" 
                             class="w-full max-h-[600px] object-contain mx-auto">
                    </div>
                @elseif($post->video)
                    <div class="bg-black">
                        <video controls class="w-full max-h-[600px] mx-auto">
                            <source src="{{ Storage::url($post->video) }}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                @endif

                <!-- Post Content -->
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800">
                    <!-- Stats -->
                    <div class="flex items-center space-x-6 mb-4">
                        <span class="text-sm text-gray-600 dark:text-gray-400">
                            <strong>{{ $post->likes_count }}</strong> likes
                        </span>
                        <span class="text-sm text-gray-600 dark:text-gray-400">
                            <strong>{{ $post->comments->count() }}</strong> comments
                        </span>
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">
                            {{ ucfirst($post->visibility) }}
                        </span>
                    </div>

                    <!-- Caption -->
                    @if($post->caption)
                        <p class="text-gray-900 dark:text-white whitespace-pre-wrap">{!! Str::linkify($post->caption) !!}</p>
                    @endif
                </div>

                <!-- Comments Section -->
                <div class="px-6 py-4">
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-4">Comments ({{ $post->comments->count() }})</h3>
                    <div class="space-y-4 max-h-96 overflow-y-auto">
                        @forelse($post->comments as $comment)
                            <div class="flex space-x-3">
                                <x-user-avatar :user="$comment->user" size="sm" class="flex-shrink-0" />
                                <div class="flex-1 bg-gray-100 dark:bg-gray-800 rounded-lg px-4 py-3">
                                    <div class="flex items-center justify-between mb-1">
                                        <p class="font-semibold text-sm text-gray-900 dark:text-white">{{ $comment->user->name }}</p>
                                        <span class="text-xs text-gray-500 dark:text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-sm text-gray-700 dark:text-gray-300 whitespace-pre-wrap">{!! Str::linkify($comment->content) !!}</p>
                                    <form method="POST" action="{{ route('admin.comments.destroy', $comment) }}" class="mt-2">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                onclick="return confirm('Are you sure you want to delete this comment?')"
                                                class="text-xs text-red-600 dark:text-red-400 hover:underline">
                                            Delete comment
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500 dark:text-gray-400 text-center py-4">No comments yet</p>
                        @endforelse
                    </div>
                </div>

                <!-- Delete Post -->
                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
                    <form method="POST" action="{{ route('admin.posts.destroy', $post) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                onclick="return confirm('Are you sure you want to delete this post? This action cannot be undone.')"
                                class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                            Delete Post
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
