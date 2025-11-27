<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'actor_id',
        'type',
        'notifiable_type',
        'notifiable_id',
        'data',
        'read',
    ];

    protected $casts = [
        'read' => 'boolean',
        'data' => 'array',
    ];

    // Who receives the notification
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Who triggered the notification
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    // The object that the notification is about (Post, Comment, etc)
    public function notifiable(): MorphTo
    {
        return $this->morphTo();
    }

    // Scope for unread notifications
    public function scopeUnread($query)
    {
        return $query->where('read', false);
    }

    // Mark as read
    public function markAsRead()
    {
        $this->update(['read' => true]);
    }
}
