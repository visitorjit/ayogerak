<?php

namespace App\Models;

use App\Models\Jadwal;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'jadwal_id',
        'user_id',
        'total_bayar',
        'metode_pembayaran',
        'bukti_pembayaran',
        'tanggal_upload_bukti',
        'catatan_pembayaran',
        'tanggal_verifikasi',
        'status',
    ];

    protected $casts = [
        'tanggal_upload_bukti' => 'datetime',
        'tanggal_verifikasi'   => 'datetime',
        'total_bayar'          => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }

    public function jadwal()
    {
        return $this->belongsTo(
            Jadwal::class,
            'jadwal_id'
        );
    }
}