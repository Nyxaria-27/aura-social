<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ExploreController extends Controller
{
    public function index()
    {
        // Suggested Users (not following yet, with at least 1 post)
        $suggestedUsers = User::whereNotIn('id', function ($query) {
            $query->select('following_id')
                ->from('follows')
                ->where('follower_id', Auth::id());
        })
            ->where('id', '!=', Auth::id())
            ->withCount('posts')
            ->having('posts_count', '>', 0)
            ->inRandomOrder()
            ->take(5)
            ->get();

        // Trending Posts (most liked in last 7 days)
        $trendingPosts = Post::where('created_at', '>=', now()->subDays(7))
            ->withCount('likes')
            ->having('likes_count', '>', 0)
            ->orderBy('likes_count', 'desc')
            ->with(['user'])
            ->take(6)
            ->get();

        // Random Discovery Posts (recent posts from users you don't follow)
        $discoveryPosts = Post::whereNotIn('user_id', function ($query) {
            $query->select('following_id')
                ->from('follows')
                ->where('follower_id', Auth::id());
        })
            ->where('user_id', '!=', Auth::id())
            ->latest()
            ->with(['user', 'likes', 'comments'])
            ->take(12)
            ->get();

        return view('explore.index', compact('suggestedUsers', 'trendingPosts', 'discoveryPosts'));
    }
}
