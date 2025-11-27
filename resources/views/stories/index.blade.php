<x-app-layout>
    <div class="pt-16 min-h-screen bg-gray-900">
        <div class="max-w-md mx-auto">
            @if(session('success'))
                <div class="m-4 p-4 bg-aura-success/10 border border-aura-success/20 text-aura-success rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @forelse($stories as $userId => $userStories)
                @php
                    $firstStory = $userStories->first();
                    $storyUser = $firstStory->user;
                @endphp
                
                <div class="mb-4">
                    <!-- Story Container -->
                    <div class="relative h-screen bg-black">
                        <!-- Story Header -->
                        <div class="absolute top-0 left-0 right-0 z-10 p-4 bg-gradient-to-b from-black/70 to-transparent">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    @if($storyUser->avatar)
                                        <img src="{{ Storage::url($storyUser->avatar) }}" alt="{{ $storyUser->name }}" class="w-10 h-10 rounded-full object-cover border-2 border-white">
                                    @else
                                        <div class="w-10 h-10 rounded-full bg-aura-primary text-white flex items-center justify-center font-semibold border-2 border-white">
                                            {{ strtoupper(substr($storyUser->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <p class="text-white font-semibold text-sm">{{ $storyUser->name }}</p>
                                        <p class="text-white/70 text-xs">{{ $firstStory->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <a href="{{ route('home') }}" class="text-white hover:text-gray-300">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>

                        <!-- Story Content -->
                        <div class="relative h-full flex items-center justify-center">
                            @if($firstStory->image)
                                <img src="{{ Storage::url($firstStory->image) }}" alt="Story" class="max-h-full max-w-full object-contain">
                            @elseif($firstStory->video)
                                <video controls autoplay class="max-h-full max-w-full">
                                    <source src="{{ Storage::url($firstStory->video) }}" type="video/mp4">
                                </video>
                            @endif
                        </div>

                        <!-- Delete Button (if own story) -->
                        @if(Auth::id() === $storyUser->id)
                            <div class="absolute bottom-4 right-4 z-10">
                                <form action="{{ route('stories.destroy', $firstStory) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-3 bg-red-500 text-white rounded-full hover:bg-red-600 transition" onclick="return confirm('Delete this story?')">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center py-12 text-white">
                    <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                    <h3 class="text-lg font-semibold mb-2">No Stories Available</h3>
                    <p class="text-gray-400 mb-4">Be the first to share your story!</p>
                    <a href="{{ route('stories.create') }}" class="inline-block px-6 py-2 bg-aura-primary text-white rounded-lg hover:bg-aura-primary/90 transition">
                        Create Story
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
