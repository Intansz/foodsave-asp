<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Menambah status pesanan 'siap_diambil' agar alur pesanan mengikuti Figma dan BPMN Subbab 3.2.2:
 *
 *   dipesan (Menunggu Konfirmasi) -> disiapkan (Dikonfirmasi) -> siap_diambil (Siap Diambil) -> selesai
 *   (dibatalkan dapat terjadi sebelum selesai)
 *
 * Nilai lama tidak diganti namanya; hanya CHECK chk_orders_status yang diperluas. Kolom order_status
 * sudah VARCHAR(30), jadi tidak ada perubahan tipe kolom.
 *
 * DROP CONSTRAINT didukung MariaDB 10.2+ (XAMPP) dan MySQL 8.0.19+ (staging).
 * Di SQLite CHECK memang tidak pernah dibuat (lihat migration create_orders_table), jadi dilewati.
 */
return new class extends Migration
{
    private const STATUS_LAMA = "'dipesan','disiapkan','selesai','dibatalkan'";
    private const STATUS_BARU = "'dipesan','disiapkan','siap_diambil','selesai','dibatalkan'";

    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        DB::statement('ALTER TABLE orders DROP CONSTRAINT chk_orders_status');
        DB::statement('ALTER TABLE orders ADD CONSTRAINT chk_orders_status CHECK (order_status IN ('.self::STATUS_BARU.'))');
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        // Pesanan yang sudah 'siap_diambil' dikembalikan ke 'disiapkan' supaya CHECK lama bisa dipasang lagi.
        DB::table('orders')->where('order_status', 'siap_diambil')->update(['order_status' => 'disiapkan']);

        DB::statement('ALTER TABLE orders DROP CONSTRAINT chk_orders_status');
        DB::statement('ALTER TABLE orders ADD CONSTRAINT chk_orders_status CHECK (order_status IN ('.self::STATUS_LAMA.'))');
    }
};
