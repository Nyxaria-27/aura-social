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
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Comment Management</h1>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Manage all comments on the platform</p>
                </div>
                <a href="{{ route('admin.dashboard') }}" 
                   class="px-4 py-2 bg-gray-200 dark:bg-gray-800 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-700 transition">
                    ← Back to Dashboard
                </a>
            </div>

            <!-- Search -->
            <div class="bg-white dark:bg-gray-900 rounded-lg shadow-md p-6 mb-6 border border-gray-200 dark:border-gray-800">
                <form method="GET" action="{{ route('admin.comments.index') }}" class="flex space-x-4">
                    <div class="flex-1">
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}" 
                               placeholder="Search comments..."
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:text-white">
                    </div>
                    <button type="submit" 
                            class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        Search
                    </button>
                    <a href="{{ route('admin.comments.index') }}" 
                       class="px-6 py-2 bg-gray-200 dark:bg-gray-800 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-700 transition">
                        Clear
                    </a>
                </form>
            </div>

            <!-- Comments List -->
            <div class="space-y-4">
                @forelse($comments as $comment)
                    <div class="bg-white dark:bg-gray-900 rounded-lg shadow-md border border-gray-200 dark:border-gray-800 p-6">
                        <div class="flex items-start space-x-4">
                            <!-- User Avatar -->
                            <x-user-avatar :user="$comment->user" size="lg" class="flex-shrink-0" />

                            <!-- Comment Content -->
                            <div class="flex-1 min-w-0">
                                <!-- User Info -->
                                <div class="flex items-center justify-between mb-2">
                                    <div>
                                        <a href="{{ route('admin.users.show', $comment->user) }}" 
                                           class="font-semibold text-gray-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400">
                                            {{ $comment->user->name }}
                                        </a>
                                        <span class="text-gray-500 dark:text-gray-400 text-sm">@<span>{{ $comment->user->username }}</span></span>
                                    </div>
                                    <span class="text-sm text-gray-500 dark:text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
                                </div>

                                <!-- Comment Text -->
                                <p class="text-gray-700 dark:text-gray-300 mb-3 whitespace-pre-wrap">{!! Str::linkify($comment->content) !!}</p>

                                <!-- Post Preview -->
                                <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-3 mb-3">
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Comment on post by <strong>{{ $comment->post->user->name }}</strong></p>
                                    <p class="text-sm text-gray-700 dark:text-gray-300 line-clamp-2">{{ $comment->post->caption }}</p>
                                    <a href="{{ route('admin.posts.show', $comment->post) }}" 
                                       class="text-xs text-blue-600 dark:text-blue-400 hover:underline mt-1 inline-block">
                                        View post →
                                    </a>
                                </div>

                                <!-- Actions -->
                                <div class="flex space-x-4">
                                    <a href="{{ route('posts.show', $comment->post) }}" 
                                       target="_blank"
                                       class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white">
                                        View in context
                                    </a>
                                    <form method="POST" action="{{ route('admin.comments.destroy', $comment) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                onclick="return confirm('Are you sure you want to delete this comment?')"
                                                class="text-sm text-red-600 dark:text-red-400 hover:text-red-900 dark:hover:text-red-300">
                                            Delete comment
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white dark:bg-gray-900 rounded-lg shadow-md border border-gray-200 dark:border-gray-800 p-12 text-center">
                        <p class="text-gray-500 dark:text-gray-400">No comments found</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($comments->hasPages())
                <div class="mt-6 bg-white dark:bg-gray-900 rounded-lg shadow-md border border-gray-200 dark:border-gray-800 px-6 py-4">
                    {{ $comments->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
