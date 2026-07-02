<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_menu',
    ];

    public function stoks()
    {
        return $this->hasMany(Stok::class);
    }

    public function hargas()
    {
        return $this->hasMany(Harga::class);
    }
}