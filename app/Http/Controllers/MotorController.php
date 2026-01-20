<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Motor;

class MotorController extends Controller
{
    // 1. Mengambil Semua Data Motor (Untuk Beranda)
    public function index() 
    {
        return response()->json(Motor::all());
    }

    // 2. Mengambil Detail Satu Motor (Untuk Buat Pesanan)
    public function show($id)
    {
        $motor = Motor::find($id);

        if (!$motor) {
            return response()->json(['message' => 'Motor tidak ditemukan'], 404);
        }

        return response()->json($motor);
    }

    // 3. Menambah Motor Baru (Fitur Admin)
    public function store(Request $request)
    {
        $request->validate([
            'nama_model' => 'required|string',
            'tipe'       => 'required|string',
            'harga'      => 'required|numeric',
            'deskripsi'  => 'required|string',
            'gambar'     => 'required|string',
            'stok'       => 'required|integer|min:0', // Tambahkan validasi stok awal
        ]);

        $motor = Motor::create($request->all());
        return response()->json($motor, 201);
    }

    // 4. Update Data Motor Secara Keseluruhan
    public function update(Request $request, $id)
    {
        $motor = Motor::find($id);
        if (!$motor) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $request->validate([
            'nama_model' => 'required|string',
            'tipe'       => 'required|string',
            'harga'      => 'required|numeric',
            'deskripsi'  => 'required|string',
            'gambar'     => 'required|string',
            'stok'       => 'required|integer',
        ]);

        $motor->update($request->all());
        return response()->json($motor);
    }

    // 5. FITUR BARU: Tambah Stok Saja (Untuk Mengatasi Stok Habis)
    public function updateStok(Request $request, $id)
    {
        // Validasi input: harus angka dan minimal 1
        $request->validate([
            'tambah_stok' => 'required|integer|min:1'
        ]);

        $motor = Motor::findOrFail($id);
        
        // Menambah nilai stok yang sudah ada di database
        $motor->increment('stok', $request->tambah_stok);

        return response()->json([
            'message' => "Stok unit {$motor->nama_model} berhasil ditambah!",
            'stok_sekarang' => $motor->stok
        ]);
    }

    // 6. FITUR BARU: Ambil Laporan Stok & Penjualan (Untuk StokBarang.js)
    public function getStokAdmin()
    {
        // Menghitung otomatis pesanan yang statusnya 'diterima' per motor
        $motors = Motor::withCount(['orders as total_terjual' => function ($query) {
            $query->where('status', 'diterima');
        }])->get();

        return response()->json($motors);
    }

    // 7. Menghapus Data Motor
    public function destroy($id)
    {
        $motor = Motor::find($id);
        if (!$motor) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $motor->delete();
        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}