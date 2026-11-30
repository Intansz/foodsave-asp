<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Setoran biaya layanan bulanan dari mitra beserta bukti transfernya (tabel fee_payments).
 * Status: menunggu_verifikasi -> diterima / ditolak. Lihat migration create_fee_payments_table.
 */
class FeePayment extends Model
{
    public const MENUNGGU = 'menunggu_verifikasi';
    public const DITERIMA = 'diterima';
    public const DITOLAK = 'ditolak';

    protected $primaryKey = 'payment_id';

    protected $fillable = [
        'merchant_id', 'periode', 'amount', 'proof_path',
        'status', 'verified_by', 'verified_at', 'note',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'verified_at' => 'datetime',
        ];
    }

    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class, 'merchant_id', 'merchant_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by', 'user_id');
    }

    /** Biaya layanan yang dilunasi (atau diajukan untuk dilunasi) oleh pembayaran ini. */
    public function serviceFees(): HasMany
    {
        return $this->hasMany(ServiceFee::class, 'payment_id', 'payment_id');
    }
}
