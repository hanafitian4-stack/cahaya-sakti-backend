<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Motor extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'motors';

    // Kolom yang harus sama dengan gambar struktur phpMyAdmin kamu
    protected $fillable = [
        'nama_model', 
        'tipe', 
        'harga', 
        'deskripsi', 
        'gambar',
        'stok'
    ];
    public function orders() {
    return $this->hasMany(Order::class, 'motor_id');
    }
}