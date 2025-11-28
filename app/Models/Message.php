<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'parent_id',
        'sender_type',
        'name',
        'email',
        'subject', 
        'content',
        'admin_reply',
        'is_read',
        'replied_at'
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'replied_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parent()
    {
        return $this->belongsTo(Message::class, 'parent_id');
    }

    public function replies()
    {
        return $this->hasMany(Message::class, 'parent_id')->orderBy('created_at', 'asc');
    }

    // Get all messages in conversation
    public function conversation()
    {
        return $this->hasMany(Message::class, 'parent_id')->orWhere('id', $this->parent_id ?? $this->id);
    }

    // Scope for main messages (not replies)
    public function scopeMainMessages($query)
    {
        return $query->whereNull('parent_id');
    }

    // Scope for unread messages
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }
}
