<x-app-layout>
    <div class="pt-16 min-h-screen bg-gray-50 dark:bg-aura-dark">
        <div class="max-w-2xl mx-auto px-4 py-6">
            <!-- Page Header -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-aura-text-primary dark:text-white">Search</h1>
                <p class="text-aura-text-secondary dark:text-gray-400 mt-1">Find people and posts</p>
            </div>

            <!-- Search Component -->
            <div x-data="{
                query: '',
                activeTab: 'all',
                loading: false,
                results: {
                    users: [],
                    posts: []
                },
                async search() {
                    if (this.query.length < 2) {
                        this.results = { users: [], posts: [] };
                        return;
                    }
                    
                    this.loading = true;
                    try {
                        const response = await fetch(`/search/results?q=${encodeURIComponent(this.query)}&type=${this.activeTab}`);
                        this.results = await response.json();
                    } catch (error) {
                        console.error('Search error:', error);
                    } finally {
                        this.loading = false;
                    }
                }
            }" class="space-y-6">
                
                <!-- Search Input -->
                <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 p-4">
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <input 
                            type="text" 
                            x-model="query"
                            @input.debounce.300ms="search()"
                            placeholder="Search users or posts..."
                            class="w-full pl-10 pr-4 py-3 border border-gray-200 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-aura-primary focus:border-transparent bg-gray-50 dark:bg-gray-800 text-aura-text-primary dark:text-white"
                        >
                        <div x-show="loading" class="absolute right-3 top-1/2 -translate-y-1/2">
                            <svg class="animate-spin h-5 w-5 text-aura-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Tabs -->
                <div class="flex space-x-2 border-b border-gray-200 dark:border-gray-700">
                    <button 
                        @click="activeTab = 'all'; search()"
                        :class="activeTab === 'all' ? 'border-aura-primary text-aura-primary' : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300'"
                        class="px-4 py-2 border-b-2 font-medium transition"
                    >
                        All
                    </button>
                    <button 
                        @click="activeTab = 'users'; search()"
                        :class="activeTab === 'users' ? 'border-aura-primary text-aura-primary' : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300'"
                        class="px-4 py-2 border-b-2 font-medium transition"
                    >
                        Users
                    </button>
                    <button 
                        @click="activeTab = 'posts'; search()"
                        :class="activeTab === 'posts' ? 'border-aura-primary text-aura-primary' : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300'"
                        class="px-4 py-2 border-b-2 font-medium transition"
                    >
                        Posts
                    </button>
                </div>

                <!-- Results -->
                <div class="space-y-6">
                    
                    <!-- Users Results -->
                    <div x-show="(activeTab === 'all' || activeTab === 'users') && results.users && results.users.length > 0">
                        <h2 class="text-lg font-semibold text-aura-text-primary dark:text-white mb-3">People</h2>
                        <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 divide-y divide-gray-100 dark:divide-gray-800">
                            <template x-for="user in results.users" :key="user.id">
                                <a :href="user.url" class="flex items-center p-4 hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                                    <div class="flex-shrink-0">
                                        <div x-show="user.avatar">
                                            <img :src="user.avatar" :alt="user.name" class="w-12 h-12 rounded-full object-cover">
                                        </div>
                                        <div x-show="!user.avatar" class="w-12 h-12 rounded-full bg-aura-primary text-white flex items-center justify-center font-bold text-lg">
                                            <span x-text="user.name.charAt(0).toUpperCase()"></span>
                                        </div>
                                    </div>
                                    <div class="ml-4 flex-1 min-w-0">
                                        <div class="flex items-center space-x-2">
                                            <p class="font-semibold text-aura-text-primary dark:text-white truncate" x-text="user.name"></p>
                                            <span x-show="user.is_banned" class="px-2 py-0.5 text-xs font-semibold rounded-full bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-400 border border-red-200 dark:border-red-800 whitespace-nowrap">
                                                Suspended
                                            </span>
                                        </div>
                                        <p class="text-sm text-aura-text-secondary dark:text-gray-400" x-text="'@' + user.username"></p>
                                        <p x-show="user.bio" class="text-sm text-aura-text-secondary dark:text-gray-500 truncate mt-1" x-text="user.bio"></p>
                                    </div>
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </template>
                        </div>
                    </div>

                    <!-- Posts Results -->
                    <div x-show="(activeTab === 'all' || activeTab === 'posts') && results.posts && results.posts.length > 0">
                        <h2 class="text-lg font-semibold text-aura-text-primary dark:text-white mb-3">Posts</h2>
                        <div class="space-y-4">
                            <template x-for="post in results.posts" :key="post.id">
                                <a :href="post.url" class="block bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 p-4 hover:shadow-md transition">
                                    <!-- Post Header -->
                                    <div class="flex items-center mb-3">
                                        <div class="flex-shrink-0">
                                            <div x-show="post.user.avatar">
                                                <img :src="post.user.avatar" :alt="post.user.name" class="w-10 h-10 rounded-full object-cover">
                                            </div>
                                            <div x-show="!post.user.avatar" class="w-10 h-10 rounded-full bg-aura-primary text-white flex items-center justify-center font-bold">
                                                <span x-text="post.user.name.charAt(0).toUpperCase()"></span>
                                            </div>
                                        </div>
                                        <div class="ml-3 flex-1 min-w-0">
                                            <p class="font-semibold text-aura-text-primary dark:text-white" x-text="post.user.name"></p>
                                            <p class="text-sm text-aura-text-secondary dark:text-gray-400" x-text="post.created_at"></p>
                                        </div>
                                    </div>
                                    
                                    <!-- Post Content -->
                                    <p class="text-aura-text-primary dark:text-gray-300 mb-3" x-text="post.content"></p>
                                    
                                    <!-- Post Media -->
                                    <div x-show="post.media && post.media.type === 'image'" class="mb-3">
                                        <img :src="post.media.url" class="rounded-lg w-full max-h-96 object-cover">
                                    </div>
                                    
                                    <!-- Post Stats -->
                                    <div class="flex items-center space-x-4 text-sm text-aura-text-secondary dark:text-gray-400">
                                        <span class="flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"></path>
                                            </svg>
                                            <span x-text="post.likes_count"></span>
                                        </span>
                                        <span class="flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                            </svg>
                                            <span x-text="post.comments_count"></span>
                                        </span>
                                    </div>
                                </a>
                            </template>
                        </div>
                    </div>

                    <!-- Empty State -->
                    <div x-show="query.length >= 2 && !loading && results.users.length === 0 && results.posts.length === 0" class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <h3 class="mt-4 text-lg font-medium text-aura-text-primary dark:text-white">No results found</h3>
                        <p class="mt-2 text-aura-text-secondary dark:text-gray-400">Try searching with different keywords</p>
                    </div>

                    <!-- Initial State -->
                    <div x-show="query.length < 2" class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <h3 class="mt-4 text-lg font-medium text-aura-text-primary dark:text-white">Start searching</h3>
                        <p class="mt-2 text-aura-text-secondary dark:text-gray-400">Enter at least 2 characters to search</p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
