<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menus';
    protected $fillable = ['nama_menu', 'harga', 'kategori'];

    // Relasi detailPesanans
    public function detailPesanans()
    {
        return $this->hasMany(DetailPesanan::class, 'id_menu');
    }
}
