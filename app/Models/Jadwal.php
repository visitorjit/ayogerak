<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Lapangan;
use App\Models\Booking;

class Jadwal extends Model
{
    protected $fillable = [
        'lapangan_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'kuota',
        'slot_tersedia',
        'harga_per_orang',
        'status',
    ];

    public function lapangan()
    {
        return $this->belongsTo(
            Lapangan::class,
            'lapangan_id'
        );
    }

    public function bookings()
    {
        return $this->hasMany(
            Booking::class,
            'jadwal_id'
        );
    }

}