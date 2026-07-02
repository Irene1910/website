<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $fillable = [
        'kode_pesanan',
        'user_id',
        'customer',
        'status_pembayaran',
        'total',
        'total_item',
        'total_bayar',
        'total_gram',
        'kembalian',
        'tanggal',
    ];

    public function details()
    {
        return $this->hasMany(DetailPesanan::class);
    }
}