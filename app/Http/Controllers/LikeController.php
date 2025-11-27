<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Like;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    // Toggle like/unlike
    public function toggle(Post $post)
    {
        $user = Auth::user();
        
        $like = Like::where('user_id', $user->id)
                    ->where('post_id', $post->id)
                    ->first();

        if ($like) {
            $like->delete();
            $message = 'Post unliked!';
            
            // Delete notification if exists
            Notification::where('actor_id', $user->id)
                ->where('type', 'like')
                ->where('notifiable_type', Post::class)
                ->where('notifiable_id', $post->id)
                ->delete();
        } else {
            Like::create([
                'user_id' => $user->id,
                'post_id' => $post->id,
            ]);
            $message = 'Post liked!';
            
            // Create notification (only if not liking own post)
            if ($post->user_id !== $user->id) {
                Notification::create([
                    'user_id' => $post->user_id,
                    'actor_id' => $user->id,
                    'type' => 'like',
                    'notifiable_type' => Post::class,
                    'notifiable_id' => $post->id,
                ]);
            }
        }

        if (request()->wantsJson()) {
            return response()->json([
                'liked' => !$like,
                'likes_count' => $post->likes()->count(),
            ]);
        }

        return back()->with('success', $message);
    }
}
