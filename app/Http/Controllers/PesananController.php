<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Motor;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    public function index()
    {
        // Tetap gunakan with('motor') agar frontend bisa mengakses item.motor.nama_model
        return response()->json(Order::with('motor')->orderBy('created_at', 'desc')->get());
    }

    public function show($id)
    {
        try {
            // Gunakan findOrFail untuk keamanan jika ID tidak valid
            $order = Order::with('motor')->findOrFail($id);
            return response()->json($order);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Pesanan tidak ditemukan.',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            // Pastikan status 'pending' juga terdaftar jika ingin bisa dikembalikan
            'status' => 'required|in:pending,diterima,ditolak'
        ]);

        return DB::transaction(function () use ($request, $id) {
            // Gunakan lockForUpdate untuk mencegah "Race Condition" (dua admin klik bersamaan)
            $order = Order::lockForUpdate()->findOrFail($id);
            $motor = Motor::lockForUpdate()->findOrFail($order->motor_id);

            // 1. Logika Pengurangan Stok
            if ($request->status === 'diterima' && $order->status !== 'diterima') {
                if ($motor->stok > 0) {
                    $motor->decrement('stok', 1);
                } else {
                    return response()->json(['message' => 'Stok habis!'], 400);
                }
            }
            
            // 2. Logika Pengembalian Stok (Jika dibatalkan)
            if ($order->status === 'diterima' && ($request->status === 'ditolak' || $request->status === 'pending')) {
                $motor->increment('stok', 1);
            }

            $order->update(['status' => $request->status]);

            // Load ulang relasi motor agar data yang dikirim ke frontend terbaru
            return response()->json([
                'message' => 'Status berhasil diperbarui',
                'stok_sisa' => $motor->stok,
                'data' => $order->load('motor') 
            ]);
        });
    }
}