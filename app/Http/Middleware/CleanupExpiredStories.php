<?php

namespace App\Http\Middleware;

use App\Models\Story;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class CleanupExpiredStories
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cleanup expired stories (once per 10 minutes to prevent overhead)
        $lastCleanup = Cache::get('stories_last_cleanup', 0);
        if ($lastCleanup < now()->subMinutes(10)->timestamp) {
            // Schedule cleanup after response is sent to user
            app()->terminating(function () {
                $expiredStories = Story::where('expires_at', '<', Carbon::now())->get();
                
                foreach ($expiredStories as $expired) {
                    if ($expired->image) {
                        Storage::disk('public')->delete($expired->image);
                    }
                    if ($expired->video) {
                        Storage::disk('public')->delete($expired->video);
                    }
                    $expired->delete();
                }
            });
            
            Cache::put('stories_last_cleanup', now()->timestamp, 3600);
        }

        return $next($request);
    }
}
