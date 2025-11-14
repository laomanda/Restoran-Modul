<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Transaksi extends Model
{
    protected $table = 'transaksis';
    protected $fillable = ['id_pesanan', 'id_kasir', 'total_bayar', 'kembalian'];

    //Relasi Pesanan
    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan');
    }

    // Relasi Kasir
    public function kasir()
    {
        return $this->belongsTo(User::class, 'id_kasir');
    }
}
