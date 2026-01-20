<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order; // Pastikan Modelnya bernama Order sesuai tabel di database
use Illuminate\Http\Request;

class PesananController extends Controller
{
   public function index() {
    // Mengambil pesanan milik user yang login beserta data motornya
    $orders = \App\Models\Order::with('motor')->where('user_id', auth()->id())->get();
    return response()->json($orders);
}
}