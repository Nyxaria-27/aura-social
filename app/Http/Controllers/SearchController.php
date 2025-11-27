<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Post;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index()
    {
        return view('search.index');
    }

    public function search(Request $request)
    {
        $query = $request->input('q');
        $type = $request->input('type', 'all'); // all, users, posts

        if (!$query) {
            return response()->json([
                'users' => [],
                'posts' => []
            ]);
        }

        $results = [
            'users' => [],
            'posts' => []
        ];

        // Search Users (include banned users but mark them)
        if ($type === 'all' || $type === 'users') {
            $results['users'] = User::where('username', 'LIKE', "%{$query}%")
                ->orWhere('name', 'LIKE', "%{$query}%")
                ->take(10)
                ->get()
                ->map(function ($user) {
                    return [
                        'id' => $user->id,
                        'username' => $user->username ?? 'user' . $user->id,
                        'name' => $user->name,
                        'avatar' => $user->avatar ? asset('storage/' . $user->avatar) : null,
                        'bio' => $user->bio,
                        'is_banned' => $user->is_banned,
                        'url' => route('profile.show', $user->username ?? $user->id)
                    ];
                });
        }

        // Search Posts (exclude posts from banned users)
        if ($type === 'all' || $type === 'posts') {
            $results['posts'] = Post::where('caption', 'LIKE', "%{$query}%")
                ->whereHas('user', function($query) {
                    $query->where('is_banned', false);
                })
                ->with(['user'])
                ->latest()
                ->take(20)
                ->get()
                ->map(function ($post) {
                    $media = null;
                    if ($post->image) {
                        $media = [
                            'url' => asset('storage/' . $post->image),
                            'type' => 'image'
                        ];
                    } elseif ($post->video) {
                        $media = [
                            'url' => asset('storage/' . $post->video),
                            'type' => 'video'
                        ];
                    }
                    
                    return [
                        'id' => $post->id,
                        'content' => $post->caption,
                        'created_at' => $post->created_at->diffForHumans(),
                        'likes_count' => $post->likes()->count(),
                        'comments_count' => $post->comments()->count(),
                        'user' => [
                            'id' => $post->user->id,
                            'username' => $post->user->username ?? 'user' . $post->user->id,
                            'name' => $post->user->name,
                            'avatar' => $post->user->avatar ? asset('storage/' . $post->user->avatar) : null,
                        ],
                        'media' => $media,
                        'url' => route('posts.show', $post)
                    ];
                });
        }

        return response()->json($results);
    }
}
