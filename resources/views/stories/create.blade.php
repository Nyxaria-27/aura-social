<x-app-layout>
    <div class="pt-16 min-h-screen bg-gray-50 dark:bg-aura-dark">
        <div class="max-w-2xl mx-auto px-4 py-8">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                <h2 class="text-2xl font-bold text-aura-text-primary dark:text-white mb-6">Create Story</h2>

                <form action="{{ route('stories.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-6">
                        <p class="text-sm text-aura-text-secondary dark:text-gray-400 mb-4">
                            Share a moment with your followers. Stories disappear after 24 hours.
                        </p>
                    </div>

                    <!-- Media Upload (single field: image OR video) -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-aura-text-primary dark:text-white mb-2">Media</label>
                        <div x-data="{ preview: null, isVideo: false }" class="space-y-4">
                            <input
                                type="file"
                                name="media"
                                accept="image/*,video/*"
                                @change="(e) => { const f = e.target.files[0]; if (!f) { preview = null; isVideo = false; return; } const type = f.type; isVideo = type.startsWith('video/'); preview = URL.createObjectURL(f); }"
                                class="block w-full text-sm text-aura-text-secondary dark:text-gray-400
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-lg file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-aura-primary file:text-white
                                    hover:file:bg-aura-primary/90
                                    cursor-pointer">

                            <div x-show="preview" class="mt-4">
                                <template x-if="isVideo">
                                    <video :src="preview" controls class="max-h-96 rounded-lg mx-auto w-full object-contain"></video>
                                </template>
                                <template x-if="!isVideo">
                                    <img :src="preview" class="max-h-96 rounded-lg object-cover mx-auto">
                                </template>
                            </div>
                        </div>
                        @error('media')
                            <p class="mt-1 text-sm text-aura-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4 mb-6">
                        <div class="flex">
                            <svg class="w-5 h-5 text-blue-500 dark:text-blue-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                            </svg>
                            <p class="text-sm text-blue-700 dark:text-blue-300">
                                Your story will be visible to your followers for 24 hours.
                            </p>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="flex items-center space-x-4">
                        <button 
                            type="submit" 
                            class="px-6 py-2 bg-aura-primary text-white rounded-lg font-semibold hover:bg-aura-primary/90 transition">
                            Share Story
                        </button>
                        <a 
                            href="{{ route('stories.index') }}" 
                            class="px-6 py-2 bg-gray-200 dark:bg-gray-700 text-aura-text-primary dark:text-white rounded-lg font-semibold hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
