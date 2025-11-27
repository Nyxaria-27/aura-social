<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 - Page Not Found | Aura</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
    <div class="min-h-screen bg-gray-50 dark:bg-aura-dark flex items-center justify-center px-4">
        <div class="max-w-md w-full text-center">
            <!-- Logo -->
            <div class="mb-8">
                <a href="{{ url('/') }}" class="text-4xl font-bold text-aura-primary">
                    Aura
                </a>
            </div>

            <!-- 404 Icon -->
            <div class="mb-8">
                <svg class="mx-auto h-32 w-32 text-aura-primary opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>

            <!-- Error Message -->
            <h1 class="text-6xl font-bold text-aura-text-primary dark:text-white mb-4">404</h1>
            <h2 class="text-2xl font-semibold text-aura-text-primary dark:text-white mb-3">Page Not Found</h2>
            <p class="text-aura-text-secondary dark:text-gray-400 mb-8">
                Sorry, the page you're looking for doesn't exist or has been moved.
            </p>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <button onclick="history.back()" class="px-6 py-3 bg-white dark:bg-gray-800 text-aura-text-primary dark:text-white border border-gray-300 dark:border-gray-700 rounded-lg font-semibold hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    Go Back
                </button>
                <a href="{{ url('/') }}" class="px-6 py-3 bg-aura-primary text-white rounded-lg font-semibold hover:bg-aura-primary/90 transition">
                    Go to Home
                </a>
            </div>

            <!-- Suggestions -->
            @if(auth()->check())
            <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-800">
                <p class="text-sm text-aura-text-secondary dark:text-gray-400 mb-4">You might want to:</p>
                <div class="flex flex-wrap justify-center gap-3">
                    <a href="{{ route('search.index') }}" class="text-sm text-aura-primary hover:underline">Search Users</a>
                    <span class="text-aura-text-secondary dark:text-gray-600">•</span>
                    <a href="{{ route('explore.index') }}" class="text-sm text-aura-primary hover:underline">Explore</a>
                    <span class="text-aura-text-secondary dark:text-gray-600">•</span>
                    <a href="{{ route('profile.show', auth()->user()->username ?? auth()->id()) }}" class="text-sm text-aura-primary hover:underline">My Profile</a>
                </div>
            </div>
            @else
            <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-800">
                {{-- <p class="text-sm text-aura-text-secondary dark:text-gray-400 mb-4">You might want to:</p>
                <div class="flex flex-wrap justify-center gap-3">
                    <a href="{{ route('login') }}" class="text-sm text-aura-primary hover:underline">Login</a>
                    <span class="text-aura-text-secondary dark:text-gray-600">•</span>
                    <a href="{{ route('register') }}" class="text-sm text-aura-primary hover:underline">Register</a>
                </div> --}}
            </div> 
            @endif

            <!-- Dark Mode Toggle -->
            <div class="mt-8">
                <button @click="darkMode = !darkMode" class="p-2 rounded-lg text-aura-text-secondary dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                    <svg x-show="darkMode" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <svg x-show="!darkMode" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</body>
</html>
