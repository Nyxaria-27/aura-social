<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class HashtagController extends Controller
{
    public function show($hashtag)
    {
        // Search posts that contain the hashtag
        $posts = Post::where('caption', 'LIKE', "%#{$hashtag}%")
            ->with(['user', 'likes', 'comments'])
            ->latest()
            ->paginate(12);

        return view('hashtag.show', compact('hashtag', 'posts'));
    }
}
