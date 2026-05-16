<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $fillable = [

        'user_id',
        'layanan_id',
        'jumlah',
        'ukuran',
        'desain',
        'catatan',
        'status'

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

    /*
    |--------------------------------------------------------------------------
    | Relasi Layanan
    |--------------------------------------------------------------------------
    */

    public function layanan()
    {
        return $this->belongsTo(Layanan::class);
    }
}