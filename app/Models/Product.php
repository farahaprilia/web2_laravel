<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $nama_produk
 * @property int|string $stok
 * @property int $harga
 * @property string|null $deskripsi
 */
class Product extends Model
{
    protected $fillable = [
        'nama_produk',
        'stok',
        'harga',
        'deskripsi',
    ];
}
