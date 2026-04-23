<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sparepart extends Model
{
    protected $table = 'sparepart';

    protected $fillable = [
        'jenis',
        'type',
        'stok',
        'harga_modal',
        'harga_jual'
    ];
}