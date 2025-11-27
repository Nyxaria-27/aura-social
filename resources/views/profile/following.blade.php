<x-app-layout>
    <div class="pt-16 pb-20 md:pb-6 min-h-screen bg-gray-50 dark:bg-aura-dark">
        <div class="max-w-2xl mx-auto px-4 py-6">
            
            <!-- Header -->
            <div class="mb-6">
                <a href="{{ route('profile.show', $user->username ?? $user->id) }}" class="inline-flex items-center text-aura-primary hover:text-aura-primary/80 mb-4">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Back to Profile
                </a>
                <h1 class="text-2xl font-bold text-aura-text-primary dark:text-white">Following</h1>
                <p class="text-aura-text-secondary dark:text-gray-400 mt-1">People that {{ $user->name }} follows</p>
            </div>

            <!-- Tabs -->
            <div class="flex space-x-2 border-b border-gray-200 dark:border-gray-700 mb-6">
                <a href="{{ route('profile.followers', $user->username ?? $user->id) }}" class="px-4 py-2 border-b-2 border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 font-medium">
                    Followers
                </a>
                <a href="{{ route('profile.following', $user->username ?? $user->id) }}" class="px-4 py-2 border-b-2 border-aura-primary text-aura-primary font-medium">
                    Following
                </a>
            </div>

            <!-- Following List -->
            @if($following->count() > 0)
            <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 divide-y divide-gray-100 dark:divide-gray-800">
                @foreach($following as $followedUser)
                <div class="p-4 flex items-center justify-between hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                    <a href="{{ route('profile.show', $followedUser->username ?? $followedUser->id) }}" class="flex items-center flex-1 min-w-0">
                        @if($followedUser->avatar)
                            <img src="{{ Storage::url($followedUser->avatar) }}" alt="{{ $followedUser->name }}" class="w-12 h-12 rounded-full object-cover">
                        @else
                            <div class="w-12 h-12 rounded-full bg-aura-primary text-white flex items-center justify-center font-bold text-lg">
                                {{ strtoupper(substr($followedUser->name, 0, 1)) }}
                            </div>
                        @endif
                        <div class="ml-4 flex-1 min-w-0">
                            <p class="font-semibold text-aura-text-primary dark:text-white truncate">{{ $followedUser->name }}</p>
                            <p class="text-sm text-aura-text-secondary dark:text-gray-400">@<!-- -->{{ $followedUser->username ?? 'user' . $followedUser->id }}</p>
                            @if($followedUser->bio)
                                <p class="text-sm text-aura-text-secondary dark:text-gray-500 truncate mt-1">{{ $followedUser->bio }}</p>
                            @endif
                        </div>
                    </a>
                    
                    @if(Auth::id() !== $followedUser->id)
                    <form action="{{ route('follow.toggle', $followedUser) }}" method="POST" class="ml-4">
                        @csrf
                        @if(Auth::user()->isFollowing($followedUser))
                            <button type="submit" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-aura-text-primary dark:text-gray-300 rounded-lg font-semibold hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                                Following
                            </button>
                        @else
                            <button type="submit" class="px-4 py-2 bg-aura-primary text-white rounded-lg font-semibold hover:bg-aura-primary/90 transition">
                                Follow
                            </button>
                        @endif
                    </form>
                    @endif
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $following->links() }}
            </div>
            @else
            <!-- Empty State -->
            <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                <h3 class="mt-4 text-lg font-medium text-aura-text-primary dark:text-white">Not following anyone yet</h3>
                <p class="mt-2 text-aura-text-secondary dark:text-gray-400">{{ $user->name }} isn't following anyone yet</p>
            </div>
            @endif

        </div>
    </div>
</x-app-layout>
