<nav x-data="{ open: false }" class="bg-white dark:bg-aura-dark border-b border-gray-100 dark:border-gray-800 fixed top-0 w-full z-50">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center space-x-8">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="text-2xl font-bold text-aura-primary">
                        Aura
                    </a>
                </div>

                <!-- Navigation Links - Desktop -->
                <div class="hidden md:flex items-center space-x-1">
                    <a href="{{ route('home') }}" class="p-2 rounded-lg {{ request()->routeIs('home') ? 'text-aura-primary bg-aura-secondary/10' : 'text-aura-text-secondary dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }} transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                    </a>
                    <a href="{{ route('search.index') }}" class="p-2 rounded-lg {{ request()->routeIs('search.*') ? 'text-aura-primary bg-aura-secondary/10' : 'text-aura-text-secondary dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }} transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </a>
                    <a href="{{ isset($userHasStory) && $userHasStory ? route('stories.show', Auth::id()) : route('stories.create') }}" class="p-2 rounded-lg {{ request()->routeIs('stories.*') ? 'text-aura-primary bg-aura-secondary/10' : 'text-aura-text-secondary dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }} transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                    </a>
                    <a href="{{ route('posts.create') }}" class="p-2 rounded-lg text-aura-text-secondary dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Right Side - Desktop -->
            <div class="hidden md:flex items-center space-x-4">
                <!-- Explore -->
                <a href="{{ route('explore.index') }}" class="p-2 rounded-lg {{ request()->routeIs('explore.*') ? 'text-aura-primary bg-aura-secondary/10' : 'text-aura-text-secondary dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }} transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                    </svg>
                </a>
                
                <!-- Messages/Inbox -->
                <a href="{{ route('messages.index') }}" class="relative p-2 rounded-lg {{ request()->routeIs('messages.*') ? 'text-aura-primary bg-aura-secondary/10' : 'text-aura-text-secondary dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }} transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                    @php
                        $unreadMessagesCount = \App\Models\Message::whereHas('conversation', function($query) {
                            $query->where('user_one_id', Auth::id())
                                  ->orWhere('user_two_id', Auth::id());
                        })->where('sender_id', '!=', Auth::id())
                          ->where('is_read', false)
                          ->count();
                    @endphp
                    @if($unreadMessagesCount > 0)
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center">
                            {{ $unreadMessagesCount > 9 ? '9+' : $unreadMessagesCount }}
                        </span>
                    @endif
                </a>
                
                <!-- Admin Panel (Admins Only) -->
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="relative p-2 rounded-lg {{ request()->routeIs('admin.*') ? 'text-purple-600 bg-purple-100 dark:bg-purple-900/30' : 'text-aura-text-secondary dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }} transition" title="Admin Panel">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </a>
                @endif
                
                <!-- Notifications Bell -->
                <a href="{{ route('notifications.index') }}" class="relative p-2 rounded-lg {{ request()->routeIs('notifications.*') ? 'text-aura-primary bg-aura-secondary/10' : 'text-aura-text-secondary dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }} transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                    </svg>
                    @php
                        $unreadCount = \App\Models\Notification::where('user_id', Auth::id())->unread()->count();
                    @endphp
                    @if($unreadCount > 0)
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center">
                            {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                        </span>
                    @endif
                </a>
                
                <!-- Dark Mode Toggle -->
                <button @click="darkMode = !darkMode" class="p-2 rounded-lg text-aura-text-secondary dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                    <!-- Sun Icon (Show in Dark Mode) -->
                    <svg x-show="darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <!-- Moon Icon (Show in Light Mode) -->
                    <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                    </svg>
                </button>

                <!-- Profile Dropdown -->
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center space-x-2 hover:opacity-80 transition">
                            <x-user-avatar :user="Auth::user()" size="sm" />
                            <span class="text-sm font-medium text-aura-text-primary dark:text-white">{{ Auth::user()->username ?? Auth::user()->name }}</span>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.show', Auth::user()->username ?? Auth::id())">
                            {{ __('My Profile') }}
                        </x-dropdown-link>
                        <x-dropdown-link :href="route('profile.edit-user')">
                            {{ __('Edit Profile') }}
                        </x-dropdown-link>
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Settings') }}
                        </x-dropdown-link>

                        @if(auth()->user()->isAdmin())
                            <div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>
                            <x-dropdown-link :href="route('admin.dashboard')" class="text-purple-600 dark:text-purple-400 font-semibold">
                                {{ __('Admin Panel') }}
                            </x-dropdown-link>
                        @endif

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Mobile Menu Button -->
            <div class="flex items-center md:hidden">
                <button @click="open = ! open" class="p-2 rounded-lg text-aura-text-secondary hover:bg-gray-100 transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden md:hidden border-t border-gray-100 dark:border-gray-800">
        <div class="px-4 py-3 space-y-1 bg-white dark:bg-aura-dark">
            <a href="{{ route('profile.show', Auth::user()->username ?? Auth::id()) }}" class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800">
                <x-user-avatar :user="Auth::user()" size="md" />
                <div>
                    <div class="font-medium text-sm text-aura-text-primary dark:text-white">{{ Auth::user()->name }}</div>
                    <div class="text-xs text-aura-text-secondary dark:text-gray-400">@<!-- -->{{ Auth::user()->username ?? Auth::user()->email }}</div>
                </div>
            </a>
        </div>

        <div class="border-t border-gray-100 dark:border-gray-800 py-2 bg-white dark:bg-aura-dark">
            <!-- Navigation Links -->
            <a href="{{ route('stories.create') }}" class="flex items-center space-x-3 px-4 py-2 text-sm text-aura-text-primary dark:text-white hover:bg-gray-100 dark:hover:bg-gray-800">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                </svg>
                <span>Stories</span>
            </a>
            <a href="{{ route('explore.index') }}" class="flex items-center space-x-3 px-4 py-2 text-sm text-aura-text-primary dark:text-white hover:bg-gray-100 dark:hover:bg-gray-800">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                </svg>
                <span>Explore</span>
            </a>
            
            <div class="border-t border-gray-100 dark:border-gray-800 my-2"></div>
            
            <a href="{{ route('profile.edit-user') }}" class="flex items-center space-x-3 px-4 py-2 text-sm text-aura-text-primary dark:text-white hover:bg-gray-100 dark:hover:bg-gray-800">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                <span>Edit Profile</span>
            </a>
            <a href="{{ route('profile.edit') }}" class="flex items-center space-x-3 px-4 py-2 text-sm text-aura-text-primary dark:text-white hover:bg-gray-100 dark:hover:bg-gray-800">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <span>Settings</span>
            </a>
            
            @if(auth()->user()->isAdmin())
                <div class="border-t border-gray-100 dark:border-gray-800 my-2"></div>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-2 text-sm text-purple-600 dark:text-purple-400 hover:bg-purple-50 dark:hover:bg-purple-900/20 font-semibold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                    <span>Admin Panel</span>
                </a>
            @endif
            
            <div class="border-t border-gray-100 dark:border-gray-800 my-2"></div>
            
            <!-- Dark Mode Toggle -->
            <button @click="darkMode = !darkMode" class="w-full flex items-center space-x-3 px-4 py-2 text-sm text-aura-text-primary dark:text-white hover:bg-gray-100 dark:hover:bg-gray-800">
                <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                </svg>
                <svg x-show="darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
                <span x-text="darkMode ? 'Light Mode' : 'Dark Mode'"></span>
            </button>
            
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center space-x-3 px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    <span>Log Out</span>
                </button>
            </form>
        </div>
    </div>
</nav>

<!-- Bottom Navigation - Mobile Only -->
<nav class="md:hidden fixed bottom-0 left-0 right-0 bg-white dark:bg-aura-dark border-t border-gray-100 dark:border-gray-800 z-50">
    <div class="flex justify-around items-center h-16">
        <a href="{{ route('home') }}" class="flex flex-col items-center {{ request()->routeIs('home') ? 'text-aura-primary' : 'text-aura-text-secondary dark:text-gray-300' }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            <span class="text-xs mt-1">Home</span>
        </a>
        <a href="{{ route('search.index') }}" class="flex flex-col items-center {{ request()->routeIs('search.*') ? 'text-aura-primary' : 'text-aura-text-secondary dark:text-gray-300' }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
            <span class="text-xs mt-1">Search</span>
        </a>
        <a href="{{ route('posts.create') }}" class="flex flex-col items-center text-aura-text-secondary">
            <div class="w-12 h-12 -mt-6 bg-aura-primary rounded-full flex items-center justify-center shadow-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
            </div>
        </a>
        <a href="{{ route('messages.index') }}" class="flex flex-col items-center relative {{ request()->routeIs('messages.*') ? 'text-aura-primary' : 'text-aura-text-secondary dark:text-gray-300' }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
            </svg>
            @php
                $unreadMessagesCount = \App\Models\Message::whereHas('conversation', function($query) {
                    $query->where('user_one_id', Auth::id())
                          ->orWhere('user_two_id', Auth::id());
                })->where('sender_id', '!=', Auth::id())
                  ->where('is_read', false)
                  ->count();
            @endphp
            @if($unreadMessagesCount > 0)
                <span class="absolute top-0 right-3 bg-red-500 text-white text-xs font-bold rounded-full h-4 w-4 flex items-center justify-center">
                    {{ $unreadMessagesCount > 9 ? '9+' : $unreadMessagesCount }}
                </span>
            @endif
            <span class="text-xs mt-1">Messages</span>
        </a>
        <a href="{{ route('notifications.index') }}" class="flex flex-col items-center relative {{ request()->routeIs('notifications.*') ? 'text-aura-primary' : 'text-aura-text-secondary dark:text-gray-300' }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
            </svg>
            @php
                $unreadCount = \App\Models\Notification::where('user_id', Auth::id())->unread()->count();
            @endphp
            @if($unreadCount > 0)
                <span class="absolute top-0 right-3 bg-red-500 text-white text-xs font-bold rounded-full h-4 w-4 flex items-center justify-center">
                    {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                </span>
            @endif
            <span class="text-xs mt-1">Notifications</span>
        </a>
    </div>
</nav>
