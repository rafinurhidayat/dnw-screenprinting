<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Pesanan;

class Layanan extends Model
{
    protected $fillable = [
        'nama_layanan',
        'harga',
        'deskripsi',
        'gambar'
    ];

    public function pesanans()
    {
        return $this->hasMany(Pesanan::class);
    }
}