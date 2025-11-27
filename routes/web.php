<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\StoryController;
use App\Http\Controllers\ProfileUserController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ExploreController;
use App\Http\Controllers\HashtagController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\PostManagementController;
use App\Http\Controllers\Admin\CommentManagementController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Authenticated routes
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Home Feed (Dashboard)
    Route::get('/home', [PostController::class, 'index'])->name('home');
    Route::get('/dashboard', [PostController::class, 'index'])->name('dashboard');
    
    // Posts
    Route::resource('posts', PostController::class);
    
    // Comments
    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
    
    // Likes
    Route::post('/posts/{post}/like', [LikeController::class, 'toggle'])->name('likes.toggle');
    
    // Follows
    Route::post('/users/{user}/follow', [FollowController::class, 'toggle'])->name('follow.toggle');
    
    // Stories
    Route::get('/stories', [StoryController::class, 'index'])->name('stories.index');
    Route::get('/stories/create', [StoryController::class, 'create'])->name('stories.create');
    Route::post('/stories', [StoryController::class, 'store'])->name('stories.store');
    Route::get('/stories/user/{user}', [StoryController::class, 'show'])->name('stories.show');
    Route::delete('/stories/{story}', [StoryController::class, 'destroy'])->name('stories.destroy');
    
    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('notifications.unread-count');
    
    // Search
    Route::get('/search', [SearchController::class, 'index'])->name('search.index');
    Route::get('/search/results', [SearchController::class, 'search'])->name('search.results');
    
    // Explore
    Route::get('/explore', [ExploreController::class, 'index'])->name('explore.index');
    
    // Hashtags
    Route::get('/hashtag/{hashtag}', [HashtagController::class, 'show'])->name('hashtag.show');
    
    // Messages
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{user}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{user}', [MessageController::class, 'store'])->name('messages.store');
    Route::get('/messages/unread-count', [MessageController::class, 'unreadCount'])->name('messages.unread-count');
    
    // User Profile (Public view)
    Route::get('/u/{username}', [ProfileUserController::class, 'show'])->name('profile.show');
    Route::get('/u/{username}/followers', [ProfileUserController::class, 'followers'])->name('profile.followers');
    Route::get('/u/{username}/following', [ProfileUserController::class, 'following'])->name('profile.following');
    Route::get('/profile/edit-user', [ProfileUserController::class, 'edit'])->name('profile.edit-user');
    Route::patch('/profile/update-user', [ProfileUserController::class, 'update'])->name('profile.update-user');
    
    // Account Settings (Breeze default)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // User Management
    Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserManagementController::class, 'show'])->name('users.show');
    Route::post('/users/{user}/ban', [UserManagementController::class, 'ban'])->name('users.ban');
    Route::post('/users/{user}/unban', [UserManagementController::class, 'unban'])->name('users.unban');
    Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');
    
    // Post Management
    Route::get('/posts', [PostManagementController::class, 'index'])->name('posts.index');
    Route::get('/posts/{post}', [PostManagementController::class, 'show'])->name('posts.show');
    Route::delete('/posts/{post}', [PostManagementController::class, 'destroy'])->name('posts.destroy');
    
    // Comment Management
    Route::get('/comments', [CommentManagementController::class, 'index'])->name('comments.index');
    Route::delete('/comments/{comment}', [CommentManagementController::class, 'destroy'])->name('comments.destroy');
});

require __DIR__.'/auth.php';
