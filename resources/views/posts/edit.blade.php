<x-app-layout>
    <div class="pt-16 min-h-screen bg-gray-50 dark:bg-aura-dark">
        <div class="max-w-2xl mx-auto px-4 py-8">
            <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 p-6">
                <h2 class="text-2xl font-bold text-aura-text-primary dark:text-white mb-6">Edit Post</h2>

                <form action="{{ route('posts.update', $post) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <!-- Caption -->
                    <div class="mb-6">
                        <label for="caption" class="block text-sm font-medium text-aura-text-primary dark:text-white mb-2">
                            Caption
                        </label>
                        <textarea 
                            name="caption" 
                            id="caption" 
                            rows="4" 
                            class="w-full rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-aura-text-primary dark:text-white focus:border-aura-primary focus:ring focus:ring-aura-primary/20" 
                            placeholder="What's on your mind?">{{ old('caption', $post->caption) }}</textarea>
                        @error('caption')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Current Media -->
                    @if($post->image)
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-aura-text-primary dark:text-white mb-2">Current Image</label>
                            <img src="{{ Storage::url($post->image) }}" alt="Post image" class="max-h-64 rounded-lg object-cover">
                        </div>
                    @elseif($post->video)
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-aura-text-primary dark:text-white mb-2">Current Video</label>
                            <video controls class="max-h-64 rounded-lg">
                                <source src="{{ Storage::url($post->video) }}" type="video/mp4">
                            </video>
                        </div>
                    @endif

                    <!-- Visibility -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-aura-text-primary dark:text-white mb-2">
                            Visibility
                        </label>
                        <select 
                            name="visibility" 
                            class="w-full rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-aura-text-primary dark:text-white focus:border-aura-primary focus:ring focus:ring-aura-primary/20">
                            <option value="public" {{ $post->visibility == 'public' ? 'selected' : '' }}>Public</option>
                            <option value="friends" {{ $post->visibility == 'friends' ? 'selected' : '' }}>Friends Only</option>
                            <option value="private" {{ $post->visibility == 'private' ? 'selected' : '' }}>Private</option>
                        </select>
                        @error('visibility')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="flex items-center space-x-4">
                        <button 
                            type="submit" 
                            class="px-6 py-2 bg-aura-primary text-white rounded-lg font-semibold hover:bg-aura-primary/90 transition">
                            Update
                        </button>
                        <a 
                            href="{{ route('posts.show', $post) }}" 
                            class="px-6 py-2 bg-gray-200 dark:bg-gray-700 text-aura-text-primary dark:text-white rounded-lg font-semibold hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
