<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Servis extends Model
{
    protected $table = 'servis';

    protected $fillable = [
        'nama',
        'tanggal_masuk',
        'type_hp',
        'kelengkapan',
        'kerusakan',
        'modal',
        'harga',
        'keuntungan',
        'garansi',
        'status'
    ];
}