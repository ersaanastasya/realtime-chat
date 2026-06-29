<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserStatus extends Model
{
    protected $fillable = [
        'user_id',
        'is_online',
        'typing_to',
        'last_seen',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function typingUser()
    {
        return $this->belongsTo(User::class, 'typing_to');
    }
}