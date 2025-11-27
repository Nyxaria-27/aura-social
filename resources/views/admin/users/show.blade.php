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
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">User Details</h1>
                </div>
                <a href="{{ route('admin.users.index') }}" 
                   class="px-4 py-2 bg-gray-200 dark:bg-gray-800 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-700 transition">
                    ← Back to Users
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- User Info Card -->
                <div class="lg:col-span-1">
                    <div class="bg-white dark:bg-gray-900 rounded-lg shadow-md border border-gray-200 dark:border-gray-800 overflow-hidden">
                        <!-- Cover Photo -->
                        <div class="h-32 bg-gradient-to-r from-blue-500 to-purple-600">
                            @if($user->cover_photo)
                                <img src="{{ Storage::url($user->cover_photo) }}" alt="Cover" class="w-full h-full object-cover">
                            @endif
                        </div>

                        <!-- Avatar & Basic Info -->
                        <div class="px-6 pb-6">
                            <div class="flex justify-center -mt-16 mb-4">
                                <x-user-avatar :user="$user" size="3xl" class="border-4 border-white dark:border-gray-900" />
                            </div>

                            <div class="text-center mb-4">
                                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $user->name }}</h2>
                                <p class="text-gray-500 dark:text-gray-400">@<span>{{ $user->username }}</span></p>
                                
                                @if($user->is_banned)
                                    <span class="inline-block mt-3 px-3 py-1 text-sm font-semibold rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400">
                                        Banned
                                    </span>
                                @endif
                            </div>

                            @if($user->bio)
                                <p class="text-sm text-gray-600 dark:text-gray-400 text-center mb-4">{{ $user->bio }}</p>
                            @endif

                            <!-- Stats -->
                            <div class="grid grid-cols-3 gap-4 py-4 border-t border-b border-gray-200 dark:border-gray-800">
                                <div class="text-center">
                                    <div class="text-xl font-bold text-gray-900 dark:text-white">{{ $user->posts_count }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">Posts</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-xl font-bold text-gray-900 dark:text-white">{{ $user->followers_count }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">Followers</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-xl font-bold text-gray-900 dark:text-white">{{ $user->following_count }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">Following</div>
                                </div>
                            </div>

                            <!-- User Info -->
                            <div class="mt-4 space-y-3">
                                <div class="flex items-center text-sm">
                                    <span class="text-gray-500 dark:text-gray-400 w-24">Email:</span>
                                    <span class="text-gray-900 dark:text-white">{{ $user->email }}</span>
                                </div>
                                <div class="flex items-center text-sm">
                                    <span class="text-gray-500 dark:text-gray-400 w-24">Role:</span>
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                                 {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-400' : 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-400' }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </div>
                                <div class="flex items-center text-sm">
                                    <span class="text-gray-500 dark:text-gray-400 w-24">Joined:</span>
                                    <span class="text-gray-900 dark:text-white">{{ $user->created_at->format('M d, Y') }}</span>
                                </div>
                            </div>

                            <!-- View Profile Button -->
                            <a href="{{ route('profile.show', $user->username) }}" 
                               target="_blank"
                               class="block w-full mt-6 px-4 py-2 text-center bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                View Public Profile
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Actions & Ban Info -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Ban Status -->
                    @if($user->is_banned)
                        <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-red-900 dark:text-red-400 mb-4">Ban Information</h3>
                            <div class="space-y-3">
                                <div>
                                    <span class="text-sm font-medium text-red-700 dark:text-red-400">Banned At:</span>
                                    <p class="text-sm text-red-600 dark:text-red-300 mt-1">{{ $user->banned_at->format('F d, Y h:i A') }}</p>
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-red-700 dark:text-red-400">Reason:</span>
                                    <p class="text-sm text-red-600 dark:text-red-300 mt-1">{{ $user->banned_reason }}</p>
                                </div>
                            </div>

                            <!-- Unban Button -->
                            @if(auth()->id() !== $user->id)
                                <form method="POST" action="{{ route('admin.users.unban', $user) }}" class="mt-6">
                                    @csrf
                                    <button type="submit" 
                                            onclick="return confirm('Are you sure you want to unban this user?')"
                                            class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                                        Unban User
                                    </button>
                                </form>
                            @endif
                        </div>
                    @else
                        <!-- Ban User Form -->
                        @if(auth()->id() !== $user->id && $user->role !== 'admin')
                            <div class="bg-white dark:bg-gray-900 rounded-lg shadow-md border border-gray-200 dark:border-gray-800 p-6">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Ban User</h3>
                                <form method="POST" action="{{ route('admin.users.ban', $user) }}">
                                    @csrf
                                    <div class="mb-4">
                                        <label for="reason" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            Reason for Ban <span class="text-red-500">*</span>
                                        </label>
                                        <textarea name="reason" 
                                                  id="reason" 
                                                  rows="4" 
                                                  required
                                                  placeholder="Enter the reason for banning this user..."
                                                  class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-red-500 dark:bg-gray-800 dark:text-white @error('reason') border-red-500 @enderror"></textarea>
                                        @error('reason')
                                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <button type="submit" 
                                            onclick="return confirm('Are you sure you want to ban this user?')"
                                            class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                                        Ban User
                                    </button>
                                </form>
                            </div>
                        @endif
                    @endif

                    <!-- Delete User -->
                    @if(auth()->id() !== $user->id && $user->role !== 'admin')
                        <div class="bg-white dark:bg-gray-900 rounded-lg shadow-md border border-gray-200 dark:border-gray-800 p-6">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Delete User</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                                Permanently delete this user and all their data. This action cannot be undone.
                            </p>
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        onclick="return confirm('Are you sure you want to permanently delete this user? This action cannot be undone!')"
                                        class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                                        Delete User Permanently
                                </button>
                            </form>
                        </div>
                    @endif

                    <!-- Recent Posts -->
                    <div class="bg-white dark:bg-gray-900 rounded-lg shadow-md border border-gray-200 dark:border-gray-800">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Posts</h3>
                        </div>
                        <div class="p-6">
                            @forelse($user->posts->take(5) as $post)
                                <div class="py-3 @if(!$loop->last) border-b border-gray-200 dark:border-gray-800 @endif">
                                    <p class="text-sm text-gray-900 dark:text-white mb-2">{{ Str::limit($post->caption, 100) }}</p>
                                    <div class="flex items-center justify-between text-xs text-gray-500 dark:text-gray-400">
                                        <span>{{ $post->created_at->diffForHumans() }}</span>
                                        <a href="{{ route('admin.posts.show', $post) }}" 
                                           class="text-blue-600 dark:text-blue-400 hover:underline">
                                            View
                                        </a>
                                    </div>
                                </div>
                            @empty
                                <p class="text-gray-500 dark:text-gray-400 text-center py-4">No posts yet</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
