<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Baca saja: satu baris = rekap komisi satu mitra pada satu periode (YYYY-MM).
 * Sumber: VIEW v_rekap_komisi_mitra. Contoh pemakaian:
 *   CommissionReport::where('periode', '2026-11')->orderByDesc('total_komisi')->get();      // admin (US-11)
 *   CommissionReport::where('merchant_id', $merchant->merchant_id)->get();                   // mitra (US-08)
 */
class CommissionReport extends Model
{
    protected $table = 'v_rekap_komisi_mitra';

    protected $primaryKey = null;

    public $incrementing = false;

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'jumlah_pesanan_selesai' => 'integer',
            'total_penjualan' => 'decimal:2',
            'total_komisi' => 'decimal:2',
            'komisi_lunas' => 'decimal:2',
            'komisi_belum_lunas' => 'decimal:2',
            'hak_bersih_mitra' => 'decimal:2',
            'pesanan_tanpa_biaya' => 'integer',
        ];
    }

    // Model ini memetakan VIEW (hasil hitungan), jadi tidak boleh disimpan atau dihapus.
    // Update massal lewat query builder juga ditolak MySQL karena view memakai GROUP BY.
    public function save(array $options = []): bool
    {
        throw new \LogicException('CommissionReport bersifat baca-saja (VIEW v_rekap_komisi_mitra).');
    }

    public function delete(): ?bool
    {
        throw new \LogicException('CommissionReport bersifat baca-saja (VIEW v_rekap_komisi_mitra).');
    }

    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class, 'merchant_id', 'merchant_id');
    }
}
