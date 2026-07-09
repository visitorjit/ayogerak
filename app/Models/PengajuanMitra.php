<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class PengajuanMitra extends Model
{
    protected $fillable = [

        'user_id',
        'nama_pemilik',
        'email',
        'telepon',
        'nama_lapangan',
        'olahraga',
        'alamat',
        'deskripsi',
        'status',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi User
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}