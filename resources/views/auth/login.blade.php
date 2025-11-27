<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-aura-text-primary dark:text-white">Welcome Back</h2>
        <p class="text-sm text-aura-text-secondary dark:text-gray-400 mt-1">Sign in to continue to your account</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Error Message for Banned Users -->
    @if(session('error'))
        <div class="mb-4 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
            <p class="text-sm text-red-800 dark:text-red-400">{{ session('error') }}</p>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-medium text-aura-text-primary dark:text-white mb-2">Email Address</label>
            <input 
                id="email" 
                type="email" 
                name="email" 
                value="{{ old('email') }}" 
                required 
                autofocus 
                autocomplete="username"
                class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-aura-text-primary dark:text-white focus:border-aura-primary focus:ring-2 focus:ring-aura-primary/20 transition"
                placeholder="you@example.com">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-aura-text-primary dark:text-white mb-2">Password</label>
            <input 
                id="password" 
                type="password" 
                name="password" 
                required 
                autocomplete="current-password"
                class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-aura-text-primary dark:text-white focus:border-aura-primary focus:ring-2 focus:ring-aura-primary/20 transition"
                placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input 
                    id="remember_me" 
                    type="checkbox" 
                    class="rounded border-gray-300 dark:border-gray-700 text-aura-primary focus:ring-aura-primary/20 dark:bg-gray-800" 
                    name="remember">
                <span class="ml-2 text-sm text-aura-text-secondary dark:text-gray-400">Remember me</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm text-aura-primary hover:text-aura-primary/80 font-medium">
                    Forgot password?
                </a>
            @endif
        </div>

        <!-- Login Button -->
        <button 
            type="submit" 
            class="w-full py-3 bg-aura-primary text-white rounded-lg font-semibold hover:bg-aura-primary/90 focus:outline-none focus:ring-2 focus:ring-aura-primary/50 transition">
            Sign In
        </button>

        <!-- Register Link -->
        <div class="text-center pt-4 border-t border-gray-100 dark:border-gray-800">
            <p class="text-sm text-aura-text-secondary dark:text-gray-400">
                Don't have an account? 
                <a href="{{ route('register') }}" class="text-aura-primary hover:text-aura-primary/80 font-semibold">
                    Create Account
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>
