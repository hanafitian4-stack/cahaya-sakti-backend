<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // Menentukan nama tabel secara eksplisit karena di database Anda namanya 'orders'
    protected $table = 'orders';

    protected $fillable = [
        'user_id',
        'motor_id',
        'nama_lengkap',
        'nomor_wa',
        'alamat',
        'catatan',
        'status'
    ];

    /**
     * Relasi ke model Motor
     * Fungsi ini harus berada di dalam class agar data motor muncul di React
     */
    public function motor()
    {
        return $this->belongsTo(Motor::class, 'motor_id');
    }

    /**
     * Relasi ke model User (Opsional, tapi berguna)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}