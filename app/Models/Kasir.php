<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kasir extends Model
{
    protected $fillable = [
        'uang_2000',
        'uang_5000',
        'uang_10000',
        'uang_20000',
        'uang_50000',
        'uang_100000',
        'atm',
        'dihutang',
        'uang_paket_data',
        'uang_pulsa',
        'uang_tabungan'
    ];
}
