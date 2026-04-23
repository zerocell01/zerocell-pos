<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = [
    'nama_barang',
    'kategori',
    'merk',
    'type',
    'stok',
    'harga_beli',
    'harga_jual',
    'gambar'
    ];

    public function transaksi_details()
    {
        return $this->hasMany(TransaksiDetail::class);
    }
}