<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            
            // Menghubungkan ke tabel users dan motors
            // Pastikan tabel 'users' dan 'motors' sudah ada sebelum menjalankan ini
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('motor_id')->constrained('motors')->onDelete('cascade');
            
            // Data inputan dari user
            $table->string('nama_lengkap');
            $table->string('nomor_wa');
            $table->text('alamat');
            $table->text('catatan')->nullable();
            
            // Status pesanan
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};