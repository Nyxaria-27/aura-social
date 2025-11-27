<?php

namespace App\Http\Controllers;

use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class StoryController extends Controller
{
    // Show all active stories
    public function index()
    {
        $stories = Story::active()
            ->with('user')
            ->whereIn('user_id', Auth::user()->following()->pluck('following_id')->push(Auth::id()))
            ->latest()
            ->get()
            ->groupBy('user_id');

        return view('stories.index', compact('stories'));
    }

    // Show create story form
    public function create()
    {
        return view('stories.create');
    }

    // Store new story
    public function store(Request $request)
    {
        $validated = $request->validate([
            'media' => 'required|file|mimetypes:image/jpeg,image/png,image/jpg,image/gif,video/mp4,video/quicktime,video/x-msvideo|max:51200',
        ]);

        $file = $request->file('media');

        $story = new Story();
        $story->user_id = Auth::id();
        $story->expires_at = Carbon::now()->addHours(24);

        $mime = $file->getClientMimeType();
        if (str_starts_with($mime, 'image/')) {
            $story->image = $file->store('stories', 'public');
        } else {
            // treat as video
            $story->video = $file->store('stories', 'public');
        }

        $story->save();

        // Redirect to the user's story viewer so they immediately see their upload
        return redirect()->route('stories.show', Auth::id())->with('success', 'Story posted successfully!');
    }

    // Show stories for a specific user (viewer)
    public function show($userId)
    {
        // Get active stories for this user (expired stories filtered by scope)
        $stories = Story::active()
            ->where('user_id', $userId)
            ->orderBy('created_at')
            ->get();

        if ($stories->isEmpty()) {
            return redirect()->route('home')->with('info', 'No active stories available.');
        }

        $storyUser = $stories->first()->user;

        // Build list of users who currently have active stories, ordered by latest story
        $storyUserIds = Story::active()
            ->select('user_id')
            ->groupBy('user_id')
            ->orderByDesc(DB::raw('MAX(created_at)'))
            ->pluck('user_id')
            ->toArray();

        $currentPos = array_search((int) $userId, $storyUserIds, true);
        $nextUserId = ($currentPos !== false && isset($storyUserIds[$currentPos + 1])) ? $storyUserIds[$currentPos + 1] : null;
        $prevUserId = ($currentPos !== false && isset($storyUserIds[$currentPos - 1])) ? $storyUserIds[$currentPos - 1] : null;

        $nextUrl = $nextUserId ? route('stories.show', $nextUserId) : null;
        $prevUrl = $prevUserId ? route('stories.show', $prevUserId) : null;

        return view('stories.show', compact('stories', 'storyUser', 'nextUrl', 'prevUrl'));
    }

    // Delete story
    public function destroy(Story $story)
    {
        // Check if user owns this story
        if ($story->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        if ($story->image) {
            Storage::disk('public')->delete($story->image);
        }
        if ($story->video) {
            Storage::disk('public')->delete($story->video);
        }

        $story->delete();

        return redirect()->route('home')->with('success', 'Story deleted successfully!');
    }
}
