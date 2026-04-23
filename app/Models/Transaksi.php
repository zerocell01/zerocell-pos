<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';

    protected $fillable = [
        'total',
        'bayar',
        'kembali',
        'tanggal'
    ];

    public function detail()
    {
        return $this->hasMany(TransaksiDetail::class);
    }
}