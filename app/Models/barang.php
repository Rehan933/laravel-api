<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class barang extends Model
{
    protected $fillable = [
        'kd_barang',
        'nama_barang',
        'harga_barang',
    ];
    
}
