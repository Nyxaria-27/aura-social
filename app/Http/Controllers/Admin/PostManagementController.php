<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostManagementController extends Controller
{
    // List all posts
    public function index(Request $request)
    {
        $query = Post::with('user');

        // Search by user or caption
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('caption', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by visibility
        if ($request->has('visibility')) {
            $query->where('visibility', $request->visibility);
        }

        $posts = $query->withCount(['likes', 'comments'])
                       ->latest()
                       ->paginate(24);

        return view('admin.posts.index', compact('posts'));
    }

    // Show post detail
    public function show(Post $post)
    {
        $post->load(['user', 'comments.user', 'likes']);
        
        return view('admin.posts.show', compact('post'));
    }

    // Delete post
    public function destroy(Post $post)
    {
        // Delete media files
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }
        if ($post->video) {
            Storage::disk('public')->delete($post->video);
        }

        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', 'Post has been deleted successfully.');
    }
}
