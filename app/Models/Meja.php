<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meja extends Model
{
    protected $table = 'mejas';
    protected $fillable = ['nama_meja', 'status'];

    // Relasi Dengan Pesanan
    public function pesanans()
    {
        return $this->hasMany(Pesanan::class, 'id_meja');
    }
}
