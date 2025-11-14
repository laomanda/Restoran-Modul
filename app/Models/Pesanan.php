<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanans';
    protected $fillable = ['id_pelanggan', 'id_meja', 'status', 'total'];

    //Relasi Pelanggan
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }

    //Relasi Meja
    public function meja()
    {
        return $this->belongsTo(Meja::class, 'id_meja');
    }

    //Relasi DetailPesanan
    public function detailPesanans()
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan');
    }

    //Relasi Transaksi
    public function transaksi()
    {
        return $this->hasOne(Transaksi::class, 'id_pesanan');
    }
}
