<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-aura-text-primary dark:text-white">Create Account</h2>
        <p class="text-sm text-aura-text-secondary dark:text-gray-400 mt-1">Join Aura and start sharing your energy</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-medium text-aura-text-primary dark:text-white mb-2">Full Name</label>
            <input 
                id="name" 
                type="text" 
                name="name" 
                value="{{ old('name') }}" 
                required 
                autofocus 
                autocomplete="name"
                class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-aura-text-primary dark:text-white focus:border-aura-primary focus:ring-2 focus:ring-aura-primary/20 transition"
                placeholder="John Doe">
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Username -->
        <div>
            <label for="username" class="block text-sm font-medium text-aura-text-primary dark:text-white mb-2">Username</label>
            <div class="flex items-center">
                <span class="text-aura-text-secondary dark:text-gray-400 mr-2">@</span>
                <input 
                    id="username" 
                    type="text" 
                    name="username" 
                    value="{{ old('username') }}" 
                    required 
                    autocomplete="username"
                    class="flex-1 px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-aura-text-primary dark:text-white focus:border-aura-primary focus:ring-2 focus:ring-aura-primary/20 transition"
                    placeholder="johndoe">
            </div>
            <x-input-error :messages="$errors->get('username')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-medium text-aura-text-primary dark:text-white mb-2">Email Address</label>
            <input 
                id="email" 
                type="email" 
                name="email" 
                value="{{ old('email') }}" 
                required 
                autocomplete="email"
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
                autocomplete="new-password"
                class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-aura-text-primary dark:text-white focus:border-aura-primary focus:ring-2 focus:ring-aura-primary/20 transition"
                placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-aura-text-primary dark:text-white mb-2">Confirm Password</label>
            <input 
                id="password_confirmation" 
                type="password" 
                name="password_confirmation" 
                required 
                autocomplete="new-password"
                class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-aura-text-primary dark:text-white focus:border-aura-primary focus:ring-2 focus:ring-aura-primary/20 transition"
                placeholder="••••••••">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Register Button -->
        <button 
            type="submit" 
            class="w-full py-3 bg-aura-primary text-white rounded-lg font-semibold hover:bg-aura-primary/90 focus:outline-none focus:ring-2 focus:ring-aura-primary/50 transition">
            Create Account
        </button>

        <!-- Login Link -->
        <div class="text-center pt-4 border-t border-gray-100 dark:border-gray-800">
            <p class="text-sm text-aura-text-secondary dark:text-gray-400">
                Already have an account? 
                <a href="{{ route('login') }}" class="text-aura-primary hover:text-aura-primary/80 font-semibold">
                    Sign In
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>
