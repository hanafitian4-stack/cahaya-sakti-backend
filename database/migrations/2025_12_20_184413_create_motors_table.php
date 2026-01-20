<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('motors', function (Blueprint $table) {
        $table->id();
        $table->string('nama_model'); // Contoh: Vario 160
        $table->string('tipe');       // Matic, Sport, Cub
        $table->integer('harga');
        $table->text('deskripsi');
        $table->string('gambar');     // URL/Path foto motor
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('motors');
    }
};
