<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $primaryKey = 'ProdukID';
    protected $fillable = ['NamaProduk', 'Harga', 'Stok'];

    public function detailPenjualans()
    {
        return $this->hasMany(DetailPenjualan::class, 'ProdukID', 'ProdukID');
    }
}