<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    // Store comment
    public function store(Request $request, Post $post)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:500',
        ]);

        $comment = Comment::create([
            'user_id' => Auth::id(),
            'post_id' => $post->id,
            'content' => $validated['content'],
        ]);

        // Create notification (only if not commenting on own post)
        if ($post->user_id !== Auth::id()) {
            Notification::create([
                'user_id' => $post->user_id,
                'actor_id' => Auth::id(),
                'type' => 'comment',
                'notifiable_type' => Post::class,
                'notifiable_id' => $post->id,
                'data' => ['comment' => $validated['content']],
            ]);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'comment' => $comment->load('user'),
            ]);
        }

        return back()->with('success', 'Comment added!');
    }

    // Delete comment
    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);
        
        $comment->delete();

        if (request()->wantsJson()) {
            return response()->json(['message' => 'Comment deleted!']);
        }

        return back()->with('success', 'Comment deleted!');
    }
}
