<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'room_type',
        'room_size',
        'floor_number',
        'description',
    ];

    // Room belongs to Property
    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}