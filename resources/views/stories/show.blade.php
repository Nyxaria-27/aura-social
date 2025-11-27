<x-app-layout>
    <div class="pt-16 min-h-screen bg-black">
        <div class="max-w-3xl mx-auto">
            @if(session('success'))
                <div class="m-4 p-4 bg-green-500 text-white rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="relative h-screen" x-data="storyViewer()" x-init="init()">
                <!-- Progress Bars -->
                <div class="absolute top-0 left-0 right-0 z-30 flex gap-1 p-4">
                    <template x-for="(s, i) in stories" :key="s.id">
                        <div class="flex-1 h-0.5 bg-white/30 rounded-full overflow-hidden">
                            <div class="h-full bg-white transition-all duration-100" 
                                 :style="`width: ${i < currentIndex ? 100 : (i === currentIndex ? progress : 0)}%`">
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Header -->
                <div class="absolute top-8 left-4 right-4 z-20 flex items-center justify-between">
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
                            <p class="text-white/70 text-xs" x-text="stories[currentIndex]?.time || ''"></p>
                        </div>
                    </div>
                    <a href="{{ route('home') }}" class="text-white hover:text-gray-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </a>
                </div>

                <!-- Story Content -->
                <div class="h-full flex items-center justify-center relative">
                    <template x-for="(s, i) in stories" :key="s.id">
                        <div x-show="currentIndex === i" 
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0"
                             x-transition:enter-end="opacity-100"
                             class="absolute inset-0 flex items-center justify-center">
                            <template x-if="s.video">
                                <video 
                                    :src="s.video" 
                                    class="max-h-full max-w-full object-contain"
                                    x-ref="`video_${i}`"
                                    @loadedmetadata="onVideoLoaded($event, i)"
                                    @ended="next()"
                                    :autoplay="currentIndex === i"
                                    playsinline>
                                </video>
                            </template>
                            <template x-if="s.image">
                                <img :src="s.image" class="max-h-full max-w-full object-contain" @load="onImageLoaded()" />
                            </template>
                        </div>
                    </template>

                    <!-- Navigation Areas (tap left/right) -->
                    <div class="absolute inset-0 flex">
                        <div @click="prev()" class="flex-1 cursor-pointer"></div>
                        <div @click="next()" class="flex-1 cursor-pointer"></div>
                    </div>

                    <!-- Arrow Controls (visible on hover for desktop) -->
                    <div class="absolute inset-0 flex items-center justify-between px-4 pointer-events-none">
                        <button @click.stop="prev()" 
                                x-show="currentIndex > 0"
                                class="pointer-events-auto p-4 bg-white/20 backdrop-blur-sm rounded-full text-white hover:bg-white/30 transition-all shadow-lg border border-white/40">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </button>
                        <div class="w-16"></div> <!-- Spacer untuk balance layout -->
                        <button @click.stop="next()" 
                                x-show="currentIndex < stories.length - 1 || hasNextUser"
                                class="pointer-events-auto p-4 bg-white/20 backdrop-blur-sm rounded-full text-white hover:bg-white/30 transition-all shadow-lg border border-white/40">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Delete Button (if own story) -->
                    @if(Auth::id() === $storyUser->id)
                        <div class="absolute bottom-20 md:bottom-24 right-4 z-20">
                            <form :action="`/stories/${stories[currentIndex]?.id}`" method="POST" @submit.prevent="deleteStory($event)">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-3 bg-red-500/80 backdrop-blur-sm text-white rounded-full hover:bg-red-600 transition shadow-lg">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @php
        $storiesData = $stories->map(function($s) {
            return [
                'id' => $s->id,
                'image' => $s->image ? \Storage::url($s->image) : null,
                'video' => $s->video ? \Storage::url($s->video) : null,
                'time' => $s->created_at->diffForHumans(),
            ];
        })->values();
    @endphp

    <script>
        function storyViewer() {
            return {
                currentIndex: 0,
                progress: 0,
                duration: 5000, // Default 5 seconds for images
                startTime: null,
                animationFrame: null,
                isPaused: false,
                stories: @json($storiesData),
                hasNextUser: {{ $nextUrl ? 'true' : 'false' }},

                init() {
                    this.startProgress();
                    // Pause on spacebar
                    window.addEventListener('keydown', (e) => {
                        if (e.code === 'Space') {
                            e.preventDefault();
                            this.togglePause();
                        } else if (e.code === 'ArrowLeft') {
                            this.prev();
                        } else if (e.code === 'ArrowRight') {
                            this.next();
                        }
                    });
                },

                startProgress() {
                    this.progress = 0;
                    this.startTime = Date.now();
                    this.updateProgress();
                },

                updateProgress() {
                    if (this.isPaused) return;
                    
                    const elapsed = Date.now() - this.startTime;
                    this.progress = Math.min((elapsed / this.duration) * 100, 100);

                    if (this.progress >= 100) {
                        this.next();
                    } else {
                        this.animationFrame = requestAnimationFrame(() => this.updateProgress());
                    }
                },

                next() {
                    this.pauseAllVideos();
                    
                    if (this.currentIndex < this.stories.length - 1) {
                        this.currentIndex++;
                        this.resetCurrentVideo();
                        this.startProgress();
                    } else {
                        // Last story of this user
                        @if($nextUrl)
                            window.location.href = '{{ $nextUrl }}';
                        @else
                            window.location.href = '{{ route("home") }}';
                        @endif
                    }
                },

                prev() {
                    if (this.currentIndex > 0) {
                        this.pauseAllVideos();
                        this.currentIndex--;
                        this.resetCurrentVideo();
                        this.startProgress();
                    }
                },

                pauseAllVideos() {
                    // Pause semua video
                    const videos = document.querySelectorAll('video');
                    videos.forEach(video => {
                        video.pause();
                    });
                },

                resetCurrentVideo() {
                    // Reset video ke awal dan play
                    this.$nextTick(() => {
                        const currentStory = this.stories[this.currentIndex];
                        if (currentStory.video) {
                            const videos = document.querySelectorAll('video');
                            videos.forEach((video, idx) => {
                                if (idx === this.currentIndex) {
                                    video.currentTime = 0;
                                    video.play();
                                }
                            });
                        }
                    });
                },

                togglePause() {
                    this.isPaused = !this.isPaused;
                    if (!this.isPaused) {
                        this.startTime = Date.now() - (this.progress / 100 * this.duration);
                        this.updateProgress();
                    }
                },

                onImageLoaded() {
                    this.duration = 5000; // 5 seconds for images
                    this.startProgress();
                },

                onVideoLoaded(event, index) {
                    const video = event.target;
                    // Only set duration if this is the current video
                    if (index === this.currentIndex) {
                        this.duration = video.duration * 1000; // Convert to milliseconds
                        this.startProgress();
                    }
                },

                deleteStory(event) {
                    if (!confirm('Delete this story?')) return;
                    
                    const form = event.target;
                    fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ _method: 'DELETE' })
                    }).then(() => {
                        // Remove story from array
                        this.stories.splice(this.currentIndex, 1);
                        if (this.stories.length === 0) {
                            window.location.href = '{{ route("home") }}';
                        } else if (this.currentIndex >= this.stories.length) {
                            this.currentIndex = this.stories.length - 1;
                        }
                        this.startProgress();
                    });
                }
            }
        }
    </script>
</x-app-layout>
