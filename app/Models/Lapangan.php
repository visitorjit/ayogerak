<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Jadwal;

class Lapangan extends Model
{
    protected $fillable = [
        'owner_id',
        'nama_lapangan',
        'olahraga',
        'lokasi',
        'alamat',
        'google_maps',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function jadwals()
    {
        return $this->hasMany(
        Jadwal::class,
        'lapangan_id'
        );
    }
}