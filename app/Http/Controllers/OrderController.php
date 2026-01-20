<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Motor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // 1. Simpan Pesanan Baru (Sisi User)
    public function store(Request $request)
    {
        $request->validate([
            'motor_id' => 'required|exists:motors,id',
            'warna' => 'required|string',
            'nama_lengkap' => 'required|string',
            'nomor_wa' => 'required|string',
            'alamat' => 'required|string',
        ]);

        $order = Order::create([
            'user_id' => Auth::id(),
            'motor_id' => $request->motor_id,
            'warna' => $request->warna,
            'nama_lengkap' => $request->nama_lengkap,
            'nomor_wa' => $request->nomor_wa,
            'alamat' => $request->alamat,
            'catatan' => $request->catatan,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Pesanan berhasil disimpan',
            'data' => $order
        ], 201);
    }

    // 2. Ambil Riwayat Pesanan Pribadi (Sisi User)
    // Digunakan oleh PesananSaya.js di React
    public function indexUser(Request $request)
    {
        $orders = Order::with('motor')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();
            
        return response()->json($orders);
    }

    // 3. Ambil Semua Pesanan Masuk (Sisi Admin)
    // Digunakan oleh PesananMasuk.js di React
    public function indexAdmin()
    {
        $orders = Order::with(['motor', 'user'])->latest()->get();
        return response()->json($orders);
    }

    // 4. Update Status Pesanan & Potong Stok (Sisi Admin)
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,diterima,ditolak'
        ]);

        $order = Order::findOrFail($id);
        $motor = Motor::find($order->motor_id);
        
        $statusLama = $order->status;

        // VALIDASI STOK SEBELUM TERIMA
        if ($request->status === 'diterima' && $statusLama !== 'diterima') {
            if (!$motor || $motor->stok <= 0) {
                return response()->json([
                    'message' => 'Gagal menerima pesanan. Stok motor ini sudah habis!'
                ], 400);
            }
            $motor->decrement('stok');
        }

        // KEMBALIKAN STOK JIKA DIBATALKAN
        if ($request->status === 'ditolak' && $statusLama === 'diterima') {
            if ($motor) {
                $motor->increment('stok');
            }
        }

        $order->status = $request->status;
        $order->save();

        return response()->json([
            'message' => 'Status pesanan berhasil diperbarui',
            'data' => $order
        ]);
    }
}