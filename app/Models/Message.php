<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'sender_id',
        'receiver_id',
        'message',
        'is_read',
    ];

    // ======= Relationships =======

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }
    public function replies()
    {
        return $this->hasMany(Message::class, 'parent_id')->with('sender')->oldest();
    }
}