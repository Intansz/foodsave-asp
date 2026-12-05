<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceFee extends Model
{
    protected $primaryKey = 'fee_id';

    protected $fillable = [
        'merchant_id', 'order_id', 'payment_id', 'base_amount', 'commission_rate',
        'fee_amount', 'fee_status', 'settled_at',
    ];

    protected function casts(): array
    {
        return [
            'base_amount' => 'decimal:2',
            'commission_rate' => 'decimal:2',
            'fee_amount' => 'decimal:2',
            'settled_at' => 'datetime',
        ];
    }

    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class, 'merchant_id', 'merchant_id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    }

    /** Pembayaran (bukti transfer bulanan) yang melunasi biaya ini; null jika belum diajukan. */
    public function payment(): BelongsTo
    {
        return $this->belongsTo(FeePayment::class, 'payment_id', 'payment_id');
    }
}
