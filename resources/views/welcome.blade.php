<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Aura - Share Your Moments</title>
        
        <!-- Favicon -->
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
        
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gradient-to-br from-aura-primary via-aura-secondary to-white">
            <!-- Navigation -->
            <nav class="absolute top-0 left-0 right-0 z-10">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center justify-between h-16">
                        <a href="/" class="flex items-center space-x-2">
                            <x-aura-logo size="sm" class="drop-shadow-lg" />
                            <div class="text-xl sm:text-2xl font-bold text-white">Aura</div>
                        </a>
                        <div class="flex items-center space-x-2 sm:space-x-4">
                            @if (Route::has('login'))
                                @auth
                                    <a href="{{ route('home') }}" class="px-3 sm:px-4 py-2 bg-white text-aura-primary rounded-lg text-sm sm:text-base font-semibold hover:bg-gray-100 transition">Dashboard</a>
                                @else
                                    <a href="{{ route('login') }}" class="px-3 sm:px-4 py-2 text-white text-sm sm:text-base hover:text-gray-200 transition">Login</a>
                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="px-3 sm:px-4 py-2 bg-white text-aura-primary rounded-lg text-sm sm:text-base font-semibold hover:bg-gray-100 transition">Register</a>
                                    @endif
                                @endauth
                            @endif
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Hero Section -->
            <div class="relative min-h-screen flex items-center justify-center px-4 py-20">
                <div class="max-w-7xl mx-auto w-full">
                    <!-- Main Content -->
                    <div class="max-w-4xl mx-auto text-center mb-16 md:mb-20">
                        <h1 class="text-4xl sm:text-5xl md:text-7xl font-bold text-white mb-4 sm:mb-6 drop-shadow-lg leading-tight">
                            Capture and Share Your <span class="text-aura-dark">Aura</span>
                        </h1>
                        <p class="text-lg sm:text-xl md:text-2xl text-white/90 mb-6 sm:mb-8 drop-shadow px-4">
                            A clean, calm, and creative social platform where every post reflects your unique energy.
                        </p>
                        <div class="flex flex-col sm:flex-row items-center justify-center space-y-3 sm:space-y-0 sm:space-x-4 px-4">
                            @guest
                                <a href="{{ route('register') }}" class="w-full sm:w-auto px-6 sm:px-8 py-3 sm:py-4 bg-white text-aura-primary rounded-xl font-bold text-base sm:text-lg hover:bg-gray-100 transition shadow-lg">
                                    Get Started
                                </a>
                                <a href="{{ route('login') }}" class="w-full sm:w-auto px-6 sm:px-8 py-3 sm:py-4 bg-aura-primary/20 text-white backdrop-blur rounded-xl font-bold text-base sm:text-lg hover:bg-aura-primary/30 transition border-2 border-white">
                                    Sign In
                                </a>
                            @else
                                <a href="{{ route('home') }}" class="w-full sm:w-auto px-6 sm:px-8 py-3 sm:py-4 bg-white text-aura-primary rounded-xl font-bold text-base sm:text-lg hover:bg-gray-100 transition shadow-lg">
                                    Go to Dashboard
                                </a>
                            @endguest
                        </div>
                    </div>

                    <!-- Features -->
                    <div class="max-w-6xl mx-auto px-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6">
                            <div class="bg-white/10 backdrop-blur rounded-xl p-4 sm:p-6 border border-white/20">
                                <div class="text-3xl sm:text-4xl mb-2 sm:mb-3">✨</div>
                                <h3 class="text-lg sm:text-xl font-semibold text-white mb-1 sm:mb-2">Clean Design</h3>
                                <p class="text-sm sm:text-base text-white/80">Focus on content, not clutter</p>
                            </div>
                            <div class="bg-white/10 backdrop-blur rounded-xl p-4 sm:p-6 border border-white/20">
                                <div class="text-3xl sm:text-4xl mb-2 sm:mb-3">🎯</div>
                                <h3 class="text-lg sm:text-xl font-semibold text-white mb-1 sm:mb-2">Meaningful Interactions</h3>
                                <p class="text-sm sm:text-base text-white/80">Quality over quantity</p>
                            </div>
                            <div class="bg-white/10 backdrop-blur rounded-xl p-4 sm:p-6 border border-white/20 sm:col-span-2 md:col-span-1">
                                <div class="text-3xl sm:text-4xl mb-2 sm:mb-3">🌟</div>
                                <h3 class="text-lg sm:text-xl font-semibold text-white mb-1 sm:mb-2">Your Unique Story</h3>
                                <p class="text-sm sm:text-base text-white/80">Share what matters to you</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
