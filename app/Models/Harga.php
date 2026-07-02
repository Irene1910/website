<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Harga extends Model
{
    use HasFactory;

    protected $fillable = [
        'menu_id',
        'harga',
        'tanggal_awal',
        'tanggal_akhir',
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}