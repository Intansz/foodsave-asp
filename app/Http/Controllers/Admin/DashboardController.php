<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use App\Models\Order;
use App\Models\Product;
use App\Models\ServiceFee;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'mitra_menunggu'      => Merchant::where('verification_status', 'menunggu')->count(),
            'mitra_terverifikasi' => Merchant::where('verification_status', 'terverifikasi')->count(),
            'mitra_ditolak'       => Merchant::where('verification_status', 'ditolak')->count(),
            'produk_aktif'        => Product::where('status', 'aktif')->count(),
            'pesanan_total'       => Order::count(),
            'pesanan_selesai'     => Order::where('order_status', 'selesai')->count(),
            'komisi_belum'        => (float) ServiceFee::where('fee_status', 'belum_diselesaikan')->sum('fee_amount'),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
