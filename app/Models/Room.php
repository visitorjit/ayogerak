<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\RoomMember;

class Room extends Model
{
    protected $fillable = [
        'nama_room',
        'olahraga',
        'lokasi',
        'waktu',
        'slot',
        'user_id',
    ];

    /**
     * Owner Room
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Semua member (active + left)
     */
    public function allMembers()
    {
        return $this->hasMany(RoomMember::class);
    }

    /**
     * Member aktif saja
     */
    public function members()
    {
        return $this->hasMany(RoomMember::class)
            ->where('status', 'active');
    }
}