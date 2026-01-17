<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailJual extends Model
{

    protected $fillable = [
        'no_bon',
        'kd_barang',
        'harga_jual',
        'jumlah',
    ];

    
    public function jual()
    {
        return $this->belongsTo(Jual::class, 'no_bon', 'no_bon');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'kd_barang', 'kd_barang');
    }
}
