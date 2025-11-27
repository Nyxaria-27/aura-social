<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))" :class="{ 'dark': darkMode }">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Aura - Share Your Moments</title>
        
        <!-- Favicon -->
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Theme Script - Prevent Flash -->
        <script>
            if (localStorage.getItem('darkMode') === 'true' || (!localStorage.getItem('darkMode') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        </script>
    </head>
    <body class="font-sans antialiased transition-colors duration-200">
        <div class="min-h-screen flex">
            <!-- Left Side - Auth Form -->
            <div class="w-full lg:w-1/2 flex flex-col justify-center items-center px-6 py-12 bg-white dark:bg-aura-dark">
                <!-- Dark Mode Toggle - Top Right -->
                <div class="absolute top-4 right-4">
                    <button @click="darkMode = !darkMode" class="p-2 rounded-lg text-aura-text-secondary dark:text-gray-300 bg-opacity-75 dark:bg-opacity-75 bg-gray-100 dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                        <!-- Sun Icon (Show in Dark Mode) -->
                        <svg x-show="darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        <!-- Moon Icon (Show in Light Mode) -->
                        <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                        </svg>
                    </button>
                </div>
                <div class="w-full max-w-md">
                    <!-- Logo -->
                    <div class="text-center mb-8">
                        <a href="/" class="inline-flex flex-col items-center">
                            <x-aura-logo size="lg" class="mb-2" />
                            <h1 class="text-4xl font-bold text-aura-primary">Aura</h1>
                            <p class="text-sm text-aura-text-secondary dark:text-gray-400 mt-2">Share Your Unique Energy</p>
                        </a>
                    </div>

                    <!-- Auth Form -->
                    <div class="bg-white dark:bg-aura-dark">
                        {{ $slot }}
                    </div>
                </div>
            </div>

            <!-- Right Side - Decorative (Hidden on mobile) -->
            <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-aura-primary via-aura-secondary to-aura-primary/80 items-center justify-center p-12">
                <div class="max-w-lg text-center text-white">
                    <div class="mb-8">
                        <svg class="w-32 h-32 mx-auto text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <h2 class="text-3xl font-bold mb-4 drop-shadow-lg">Welcome to Aura</h2>
                    <p class="text-lg text-white/90 drop-shadow">
                        A clean, calm, and creative space to share your moments, connect with friends, and express your unique energy.
                    </p>
                    <div class="mt-8 space-y-4">
                        <div class="flex items-center justify-center space-x-3 text-white/80">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Share posts, stories, and moments</span>
                        </div>
                        <div class="flex items-center justify-center space-x-3 text-white/80">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Connect with meaningful people</span>
                        </div>
                        <div class="flex items-center justify-center space-x-3 text-white/80">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Express your unique aura</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
