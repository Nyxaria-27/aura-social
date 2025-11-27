<x-app-layout>
    <div class="pt-16 min-h-screen bg-gray-50 dark:bg-aura-dark">
        <div class="max-w-2xl mx-auto px-4 py-8">
            <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 p-6">
                <h2 class="text-2xl font-bold text-aura-text-primary dark:text-white mb-6">Edit Profile</h2>

                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-300 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('profile.update-user') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <!-- Avatar -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-aura-text-primary dark:text-gray-300 mb-2">Profile Picture</label>
                        <div class="flex items-center space-x-4">
                            @if($user->avatar)
                                <img src="{{ Storage::url($user->avatar) }}" alt="{{ $user->name }}" class="w-20 h-20 rounded-full object-cover">
                            @else
                                <div class="w-20 h-20 rounded-full bg-aura-primary text-white flex items-center justify-center font-bold text-2xl">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @endif
                            <input 
                                type="file" 
                                name="avatar" 
                                accept="image/*" 
                                class="text-sm text-aura-text-secondary
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-lg file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-aura-primary file:text-white
                                    hover:file:bg-aura-primary/90
                                    cursor-pointer">
                        </div>
                        @error('avatar')
                            <p class="mt-1 text-sm text-aura-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Cover Photo -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-aura-text-primary dark:text-gray-300 mb-2">Cover Photo</label>
                        @if($user->cover_photo)
                            <img src="{{ Storage::url($user->cover_photo) }}" alt="Cover" class="w-full h-32 object-cover rounded-lg mb-2">
                        @endif
                        <input 
                            type="file" 
                            name="cover_photo" 
                            accept="image/*" 
                            class="block w-full text-sm text-aura-text-secondary
                                file:mr-4 file:py-2 file:px-4
                                file:rounded-lg file:border-0
                                file:text-sm file:font-semibold
                                file:bg-aura-secondary file:text-aura-text-primary
                                hover:file:bg-aura-secondary/80
                                cursor-pointer">
                        @error('cover_photo')
                            <p class="mt-1 text-sm text-aura-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Name -->
                    <div class="mb-6">
                        <label for="name" class="block text-sm font-medium text-aura-text-primary dark:text-gray-300 mb-2">Full Name</label>
                        <input 
                            type="text" 
                            name="name" 
                            id="name" 
                            value="{{ old('name', $user->name) }}" 
                            class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:border-aura-primary focus:ring focus:ring-aura-primary/20" 
                            required>
                        @error('name')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Username -->
                    <div class="mb-6">
                        <label for="username" class="block text-sm font-medium text-aura-text-primary dark:text-gray-300 mb-2">Username</label>
                        <div class="flex items-center">
                            <span class="text-aura-text-secondary dark:text-gray-400 mr-2">@</span>
                            <input 
                                type="text" 
                                name="username" 
                                id="username" 
                                value="{{ old('username', $user->username) }}" 
                                class="flex-1 rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:border-aura-primary focus:ring focus:ring-aura-primary/20" 
                                required>
                        </div>
                        @error('username')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Bio -->
                    <div class="mb-6">
                        <label for="bio" class="block text-sm font-medium text-aura-text-primary dark:text-gray-300 mb-2">Bio</label>
                        <textarea 
                            name="bio" 
                            id="bio" 
                            rows="4" 
                            class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:border-aura-primary focus:ring focus:ring-aura-primary/20" 
                            placeholder="Tell us about yourself...">{{ old('bio', $user->bio) }}</textarea>
                        <p class="mt-1 text-xs text-aura-text-secondary dark:text-gray-400">Maximum 500 characters</p>
                        @error('bio')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="flex items-center space-x-4">
                        <button 
                            type="submit" 
                            class="px-6 py-2 bg-aura-primary text-white rounded-lg font-semibold hover:bg-aura-primary/90 transition">
                            Save Changes
                        </button>
                        <a 
                            href="{{ route('profile.show', $user->username ?? $user->id) }}" 
                            class="px-6 py-2 bg-gray-200 dark:bg-gray-700 text-aura-text-primary dark:text-gray-300 rounded-lg font-semibold hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
