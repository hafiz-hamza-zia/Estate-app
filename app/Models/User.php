<?php

namespace App\Models;

use App\Enums\Role;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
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
        'role',
    ];
    public function isAdmin(): bool
    {
        return $this->role === Role::ADMIN;
    }

    public function isAgent(): bool
    {
        return $this->role === Role::AGENT;
    }

    public function isUser(): bool
    {
        return $this->role === Role::USER;
    }
    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    // Jo messages use mile
    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }
    // Relationships
    public function properties()
    {
        return $this->hasMany(Property::class);
    }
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
            'password'          => 'hashed',
            'role'              => Role::class,  // yeh add karo
        ];
    }
}