<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laptop extends Model
{
    use HasFactory;

    protected $table = 'laptop_1';

    protected $fillable = [
        'nama_laptop',
        'link_produk',
        'link_gambar',
        'harga',
        'rating',
        'jumlah_terjual',
        'cpu',
        'gpu',
        'ram',
        'penyimpanan',
        'brand',
    ];
}
