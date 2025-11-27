<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-aura-text-primary dark:text-white">Reset Password</h2>
        <p class="text-sm text-aura-text-secondary dark:text-gray-400 mt-2">
            No worries! Enter your email address and we'll send you a link to reset your password.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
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
                class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-aura-text-primary dark:text-white focus:border-aura-primary focus:ring-2 focus:ring-aura-primary/20 transition"
                placeholder="you@example.com">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Submit Button -->
        <button 
            type="submit" 
            class="w-full py-3 bg-aura-primary text-white rounded-lg font-semibold hover:bg-aura-primary/90 focus:outline-none focus:ring-2 focus:ring-aura-primary/50 transition">
            Send Reset Link
        </button>

        <!-- Back to Login -->
        <div class="text-center pt-4 border-t border-gray-100 dark:border-gray-800">
            <p class="text-sm text-aura-text-secondary dark:text-gray-400">
                Remember your password? 
                <a href="{{ route('login') }}" class="text-aura-primary hover:text-aura-primary/80 font-semibold">
                    Back to Sign In
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>
