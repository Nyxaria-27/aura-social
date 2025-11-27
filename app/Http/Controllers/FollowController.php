<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FollowController extends Controller
{
    // Toggle follow/unfollow
    public function toggle(User $user)
    {
        $currentUser = Auth::user();

        // Prevent interacting with suspended users
        if ($user->is_banned) {
            return back()->with('error', 'That account has been suspended and cannot be followed.');
        }

        if ($currentUser->id === $user->id) {
            return back()->with('error', 'You cannot follow yourself!');
        }

        if ($currentUser->isFollowing($user)) {
            $currentUser->unfollow($user);
            $message = 'Unfollowed successfully!';
            
            // Delete notification if exists
            Notification::where('actor_id', $currentUser->id)
                ->where('type', 'follow')
                ->where('notifiable_type', User::class)
                ->where('notifiable_id', $user->id)
                ->delete();
        } else {
            $currentUser->follow($user);
            $message = 'Followed successfully!';
            
            // Create notification
            Notification::create([
                'user_id' => $user->id,
                'actor_id' => $currentUser->id,
                'type' => 'follow',
                'notifiable_type' => User::class,
                'notifiable_id' => $user->id,
            ]);
        }

        if (request()->wantsJson()) {
            return response()->json([
                'following' => $currentUser->isFollowing($user),
                'followers_count' => $user->followers()->count(),
            ]);
        }

        return back()->with('success', $message);
    }
}
