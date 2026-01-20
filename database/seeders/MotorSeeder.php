<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MotorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    \DB::table('motors')->insert([
        [
            'nama_model' => 'Honda Vario 160',
            'tipe' => 'Matic',
            'harga' => 27350000,
            'deskripsi' => 'Mesin 160cc eSP+, Idling Stop System, dan Full Digital Panel Meter.',
            'gambar' => 'https://www.astra-honda.com/images/product/vario-160/color/grand-matte-white.png'
        ],
        [
            'nama_model' => 'Honda PCX 160',
            'tipe' => 'Matic Luxury',
            'harga' => 32670000,
            'deskripsi' => 'Kemewahan berkendara dengan fitur Honda Selectable Torque Control (HSTC).',
            'gambar' => 'https://www.astra-honda.com/images/product/pcx-160/color/01-majestic-matte-red.png'
        ],
        [
            'nama_model' => 'Honda Beat Deluxe',
            'tipe' => 'Matic',
            'harga' => 18900000,
            'deskripsi' => 'Irit bahan bakar, lincah, dan kini dilengkapi Power Charger.',
            'gambar' => 'https://www.astra-honda.com/images/product/beat/color/deluxe-black.png'
        ]
    ]);
}
}
