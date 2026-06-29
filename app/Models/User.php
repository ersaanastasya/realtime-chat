<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Message;
use App\Models\UserStatus;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    public function status()
    {
        return $this->hasOne(UserStatus::class);
    }

    public function lastMessage()
{
    return Message::where(function ($q) {

        $q->where('sender_id', $this->id)
          ->where('receiver_id', auth()->id());

    })->orWhere(function ($q) {

        $q->where('sender_id', auth()->id())
          ->where('receiver_id', $this->id);

    })

    ->latest()

    ->first();
}
public function unreadMessages()
{
    return Message::where(

        'sender_id',

        $this->id

    )

    ->where(

        'receiver_id',

        auth()->id()

    )

    ->where(

        'is_read',

        false

    )

    ->count();
}
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
