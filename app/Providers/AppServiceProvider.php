<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Share user story status to all views
        view()->composer('*', function ($view) {
            if (auth()->check()) {
                $userHasStory = \App\Models\Story::active()
                    ->where('user_id', auth()->id())
                    ->exists();
                $view->with('userHasStory', $userHasStory);
            }
        });

        // Register helper for linkifying hashtags and mentions
        \Illuminate\Support\Str::macro('linkify', function ($text) {
            // Convert hashtags to links
            $text = preg_replace_callback('/#(\w+)/', function($matches) {
                $hashtag = $matches[1];
                return '<a href="' . route('hashtag.show', $hashtag) . '" class="text-aura-primary hover:underline font-semibold">#' . $hashtag . '</a>';
            }, $text);

            // Convert mentions to links (only if user exists)
            $text = preg_replace_callback('/@(\w+)/', function($matches) {
                $username = $matches[1];
                
                // Check if user exists
                $userExists = \App\Models\User::where('username', $username)->exists();
                
                if ($userExists) {
                    // User exists, create clickable link
                    return '<a href="' . route('profile.show', $username) . '" class="text-aura-primary hover:underline font-semibold">@' . $username . '</a>';
                } else {
                    // User doesn't exist, return plain text without link
                    return '<span class="text-aura-text-secondary">@' . $username . '</span>';
                }
            }, $text);

            return $text;
        });
    }
}
