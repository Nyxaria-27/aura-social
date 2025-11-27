<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    // Show home feed
    public function index()
    {
        // Optimized: Get following IDs once
        $followingIds = Auth::user()->following()->pluck('following_id')->push(Auth::id())->toArray();
        
        $posts = Post::with(['user', 'comments.user', 'likes'])
            ->where(function($query) use ($followingIds) {
                $query->whereIn('user_id', $followingIds)
                      ->orWhere('visibility', 'public');
            })
            ->latest()
            ->paginate(10);

        // Load active stories from followed users + self (optimized query)
        $stories = \App\Models\Story::active()
            ->with('user:id,name,username,avatar')
            ->whereIn('user_id', $followingIds)
            ->latest()
            ->get()
            ->groupBy('user_id');

        // Check if current user has active stories
        $userHasStory = \App\Models\Story::active()->where('user_id', Auth::id())->exists();

        return view('posts.index', compact('posts', 'stories', 'userHasStory'));
    }

    // Show create post form
    public function create()
    {
        return view('posts.create');
    }

    // Store new post
    public function store(Request $request)
    {
        $validated = $request->validate([
            'caption' => 'nullable|string|max:2000',
            'media' => 'nullable|file|mimetypes:image/jpeg,image/png,image/jpg,image/gif,video/mp4,video/quicktime,video/x-msvideo|max:51200',
            'visibility' => 'required|in:public,friends,private',
        ]);

        $post = new Post();
        $post->caption = $validated['caption'] ?? null;
        $post->visibility = $validated['visibility'];
        $post->user_id = Auth::id();

        // Handle media upload (auto-detect image or video)
        if ($request->hasFile('media')) {
            $file = $request->file('media');
            $mime = $file->getClientMimeType();
            
            if (str_starts_with($mime, 'image/')) {
                $post->image = $file->store('posts', 'public');
            } else {
                $post->video = $file->store('posts', 'public');
            }
        }

        $post->save();

        // Detect and notify mentioned users
        if ($post->caption) {
            preg_match_all('/@(\w+)/', $post->caption, $matches);
            if (!empty($matches[1])) {
                $mentionedUsernames = array_unique($matches[1]);
                $mentionedUsers = \App\Models\User::whereIn('username', $mentionedUsernames)->get();
                
                foreach ($mentionedUsers as $mentionedUser) {
                    // Don't notify yourself
                    if ($mentionedUser->id !== Auth::id()) {
                        \App\Models\Notification::create([
                            'user_id' => $mentionedUser->id,
                            'actor_id' => Auth::id(),
                            'type' => 'mention',
                            'notifiable_type' => 'App\Models\Post',
                            'notifiable_id' => $post->id,
                            'data' => json_encode(['post_caption' => \Illuminate\Support\Str::limit($post->caption, 50)])
                        ]);
                    }
                }
            }
        }

        return redirect()->route('posts.index')->with('success', 'Post created successfully!');
    }

    // Show single post
    public function show(Post $post)
    {
        $post->load(['user', 'comments.user', 'likes']);
        return view('posts.show', compact('post'));
    }

    // Show edit form
    public function edit(Post $post)
    {
        // Check if user is the owner of the post
        if (Auth::id() !== $post->user_id) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('posts.edit', compact('post'));
    }

    // Update post
    public function update(Request $request, Post $post)
    {
        // Check if user is the owner of the post
        if (Auth::id() !== $post->user_id) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'caption' => 'nullable|string|max:2000',
            'visibility' => 'required|in:public,friends,private',
        ]);

        $post->update($validated);

        return redirect()->route('posts.show', $post)->with('success', 'Post updated successfully!');
    }

    // Delete post
    public function destroy(Post $post)
    {
        // Check if user is the owner of the post
        if (Auth::id() !== $post->user_id) {
            abort(403, 'Unauthorized action.');
        }

        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }
        if ($post->video) {
            Storage::disk('public')->delete($post->video);
        }

        $post->delete();

        return redirect()->route('posts.index')->with('success', 'Post deleted successfully!');
    }
}
