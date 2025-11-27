<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileUserController extends Controller
{
    // Show user profile
    public function show($username)
    {
        $user = User::where('username', $username)->firstOrFail();
        $posts = $user->posts()->with(['likes', 'comments'])->latest()->paginate(12);
        
        return view('profile.show', compact('user', 'posts'));
    }

    // Show edit profile form
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit-user', compact('user'));
    }

    // Update profile
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'bio' => 'nullable|string|max:500',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'cover_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        if ($request->hasFile('cover_photo')) {
            if ($user->cover_photo) {
                Storage::disk('public')->delete($user->cover_photo);
            }
            $validated['cover_photo'] = $request->file('cover_photo')->store('covers', 'public');
        }

        $user->update($validated);

        return redirect()->route('profile.show', $user->username)->with('success', 'Profile updated successfully!');
    }

    // Show followers list
    public function followers($username)
    {
        $user = User::where('username', $username)->firstOrFail();
        $followers = $user->followers()->paginate(20);
        
        return view('profile.followers', compact('user', 'followers'));
    }

    // Show following list
    public function following($username)
    {
        $user = User::where('username', $username)->firstOrFail();
        $following = $user->following()->paginate(20);
        
        return view('profile.following', compact('user', 'following'));
    }
}
