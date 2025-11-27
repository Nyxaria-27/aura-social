<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentManagementController extends Controller
{
    // List all comments
    public function index(Request $request)
    {
        $query = Comment::with(['user', 'post']);

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('content', 'like', "%{$search}%");
        }

        $comments = $query->latest()->paginate(30);

        return view('admin.comments.index', compact('comments'));
    }

    // Delete comment
    public function destroy(Comment $comment)
    {
        $comment->delete();

        return redirect()->back()->with('success', 'Comment has been deleted successfully.');
    }
}
