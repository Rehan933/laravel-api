<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class jual extends Model
{
    protected $fillable = [
        'no_bon',
        'total_harga',
        'diskon',
        'bayar',
        'kembali',
        'kd_kasir',
        'tanggal',
        'waktu',
    ];

    public function kasir()
    {
        return $this->belongsTo(kasir::class, 'kd_kasir', 'kd_kasir');
    }
}
