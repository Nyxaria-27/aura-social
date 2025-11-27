<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Story extends Model
{
    protected $fillable = [
        'user_id',
        'image',
        'video',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper methods
    public function isExpired()
    {
        return $this->expires_at->isPast();
    }

    // Scope for active stories only
    public function scopeActive($query)
    {
        return $query->where('expires_at', '>', Carbon::now());
    }
}
