<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Authenticated;
use Illuminate\Support\Facades\Auth;

class CheckUserBannedStatus
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(Authenticated $event): void
    {
        if ($event->user->is_banned) {
            Auth::logout();
            
            session()->invalidate();
            session()->regenerateToken();
            
            session()->flash('error', 'Your account has been banned. Reason: ' . $event->user->banned_reason);
            
            abort(redirect()->route('login'));
        }
    }
}
