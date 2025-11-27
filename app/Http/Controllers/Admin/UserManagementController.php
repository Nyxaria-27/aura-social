<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserManagementController extends Controller
{
    // List all users
    public function index(Request $request)
    {
        $query = User::query();

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status')) {
            if ($request->status === 'banned') {
                $query->where('is_banned', true);
            } elseif ($request->status === 'active') {
                $query->where('is_banned', false);
            }
        }

        $users = $query->withCount(['posts', 'followers', 'following'])
                       ->latest()
                       ->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    // Show user detail
    public function show(User $user)
    {
        $user->load(['posts', 'followers', 'following']);
        $user->loadCount(['posts', 'followers', 'following', 'comments']);
        
        return view('admin.users.show', compact('user'));
    }

    // Ban user
    public function ban(Request $request, User $user)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $user->update([
            'is_banned' => true,
            'banned_at' => now(),
            'banned_reason' => $request->reason,
        ]);

        return redirect()->back()->with('success', 'User has been banned successfully.');
    }

    // Unban user
    public function unban(User $user)
    {
        $user->update([
            'is_banned' => false,
            'banned_at' => null,
            'banned_reason' => null,
        ]);

        return redirect()->back()->with('success', 'User has been unbanned successfully.');
    }

    // Delete user permanently
    public function destroy(User $user)
    {
        // Don't allow deleting yourself
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'You cannot delete yourself.');
        }

        // Don't allow deleting other admins
        if ($user->isAdmin()) {
            return redirect()->back()->with('error', 'You cannot delete other admin users.');
        }

        // Delete user avatar and cover
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }
        if ($user->cover_photo) {
            Storage::disk('public')->delete($user->cover_photo);
        }

        // Delete user posts media
        foreach ($user->posts as $post) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            if ($post->video) {
                Storage::disk('public')->delete($post->video);
            }
        }

        // Delete user (cascade will handle posts, comments, etc.)
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User has been deleted permanently.');
    }
}
