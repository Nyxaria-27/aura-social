<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>500 - Server Error | Aura</title>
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

            <!-- 500 Icon -->
            <div class="mb-8">
                <svg class="mx-auto h-32 w-32 text-red-500 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>

            <!-- Error Message -->
            <h1 class="text-6xl font-bold text-aura-text-primary dark:text-white mb-4">500</h1>
            <h2 class="text-2xl font-semibold text-aura-text-primary dark:text-white mb-3">Server Error</h2>
            <p class="text-aura-text-secondary dark:text-gray-400 mb-8">
                Oops! Something went wrong on our end. Please try again later.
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
            @php
                $isLoggedIn = false;
                try {
                    $isLoggedIn = auth()->check();
                } catch (\Exception $e) {
                    $isLoggedIn = request()->hasCookie(config('session.cookie'));
                }
            @endphp
            
            @if($isLoggedIn)
            <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-800">
                <p class="text-sm text-aura-text-secondary dark:text-gray-400 mb-4">You might want to:</p>
                <div class="flex flex-wrap justify-center gap-3">
                    <a href="{{ url('/') }}" class="text-sm text-aura-primary hover:underline">Go to Home</a>
                </div>
            </div>
            @else
            <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-800">
                <p class="text-sm text-aura-text-secondary dark:text-gray-400 mb-4">You might want to:</p>
                <div class="flex flex-wrap justify-center gap-3">
                    <a href="{{ route('login') }}" class="text-sm text-aura-primary hover:underline">Login</a>
                    <span class="text-aura-text-secondary dark:text-gray-600">•</span>
                    <a href="{{ route('register') }}" class="text-sm text-aura-primary hover:underline">Register</a>
                </div>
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
