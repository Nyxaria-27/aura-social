<x-app-layout>
    <div class="pt-16 min-h-screen bg-gray-50 dark:bg-aura-dark">
        <div class="max-w-2xl mx-auto px-4 py-8">
            <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 p-6">
                <h2 class="text-2xl font-bold text-aura-text-primary dark:text-white mb-6">Create New Post</h2>

                <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Caption -->
                    <div class="mb-6">
                        <label for="caption" class="block text-sm font-medium text-aura-text-primary dark:text-gray-300 mb-2">
                            Caption
                        </label>
                        <textarea 
                            name="caption" 
                            id="caption" 
                            rows="4" 
                            class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:border-aura-primary focus:ring focus:ring-aura-primary/20" 
                            placeholder="What's on your mind?">{{ old('caption') }}</textarea>
                        @error('caption')
                            <p class="mt-1 text-sm text-aura-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Media Upload (Image or Video) -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-aura-text-primary dark:text-gray-300 mb-2">
                            Photo or Video
                        </label>
                        <div x-data="{ 
                            mediaPreview: null, 
                            mediaType: null,
                            handleFileChange(event) {
                                const file = event.target.files[0];
                                if (file) {
                                    this.mediaPreview = URL.createObjectURL(file);
                                    this.mediaType = file.type.startsWith('image/') ? 'image' : 'video';
                                } else {
                                    this.mediaPreview = null;
                                    this.mediaType = null;
                                }
                            }
                        }" class="space-y-4">
                            <input 
                                type="file" 
                                name="media" 
                                accept="image/*,video/*" 
                                @change="handleFileChange($event)"
                                class="block w-full text-sm text-aura-text-secondary
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-lg file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-aura-primary file:text-white
                                    hover:file:bg-aura-primary/90
                                    cursor-pointer">
                            
                            <!-- Preview -->
                            <div x-show="mediaPreview" class="mt-4">
                                <img x-show="mediaType === 'image'" :src="mediaPreview" class="max-h-96 w-full rounded-lg object-contain bg-gray-100">
                                <video x-show="mediaType === 'video'" :src="mediaPreview" controls class="max-h-96 w-full rounded-lg bg-black"></video>
                            </div>
                        </div>
                        @error('media')
                            <p class="mt-1 text-sm text-aura-danger">{{ $message }}</p>
                        @enderror
                        @error('image')
                            <p class="mt-1 text-sm text-aura-danger">{{ $message }}</p>
                        @enderror
                        @error('video')
                            <p class="mt-1 text-sm text-aura-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Visibility -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-aura-text-primary dark:text-gray-300 mb-2">
                            Visibility
                        </label>
                        <select 
                            name="visibility" 
                            class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:border-aura-primary focus:ring focus:ring-aura-primary/20">
                            <option value="public" {{ old('visibility') == 'public' ? 'selected' : '' }}>Public</option>
                            <option value="friends" {{ old('visibility') == 'friends' ? 'selected' : '' }}>Friends Only</option>
                            <option value="private" {{ old('visibility') == 'private' ? 'selected' : '' }}>Private</option>
                        </select>
                        @error('visibility')
                            <p class="mt-1 text-sm text-aura-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="flex items-center space-x-4">
                        <button 
                            type="submit" 
                            class="px-6 py-2 bg-aura-primary text-white rounded-lg font-semibold hover:bg-aura-primary/90 transition">
                            Post
                        </button>
                        <a 
                            href="{{ route('home') }}" 
                            class="px-6 py-2 bg-gray-200 dark:bg-gray-700 text-aura-text-primary dark:text-gray-300 rounded-lg font-semibold hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
