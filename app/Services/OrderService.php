<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    /**
     * Membuat satu pesanan untuk satu produk. Seluruh langkah berada dalam satu transaksi:
     * baris produk dikunci (lockForUpdate) supaya dua pemesan bersamaan tidak sama-sama lolos.
     */
    public function create(User $user, int $productId, int $qty): Order
    {
        return DB::transaction(function () use ($user, $productId, $qty) {
            $product = Product::with('location.merchant')->lockForUpdate()->findOrFail($productId);

            if (
                $product->status !== 'aktif'
                || $product->pickup_deadline->isPast()
                || $product->location->merchant->verification_status !== 'terverifikasi'
                || $product->location->merchant->user->status !== 'aktif'
            ) {
                throw ValidationException::withMessages(['quantity' => 'Produk ini sudah tidak tersedia.']);
            }

            if ($qty < 1 || $qty > $product->stock) {
                throw ValidationException::withMessages(['quantity' => 'Jumlah melebihi stok yang tersedia.']);
            }

            $unitPrice = (float) $product->discount_price;   // harga saat transaksi dicatat
            $subtotal  = round($qty * $unitPrice, 2);

            $order = Order::create([
                'user_id'      => $user->user_id,
                'merchant_id'  => $product->location->merchant_id,
                'order_code'   => 'FS-' . now()->format('ymd') . '-' . Str::upper(Str::random(5)),
                'order_date'   => now(),
                'order_status' => 'dipesan',
                'total_amount' => $subtotal,
            ]);

            OrderItem::create([
                'order_id'   => $order->order_id,
                'product_id' => $product->product_id,
                'quantity'   => $qty,
                'unit_price' => $unitPrice,
                'subtotal'   => $subtotal,
            ]);

            $product->decrement('stock', $qty);

            return $order;
        });
    }
}
