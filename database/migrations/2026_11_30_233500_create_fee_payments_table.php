<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * fee_payments: setoran biaya layanan (komisi) dari mitra beserta bukti transfernya (Subbab 3.6, US-11).
 *
 * Penagihan bersifat BULANAN: satu transfer mitra dapat melunasi banyak baris service_fees.
 * Karena itu bukti disimpan di tabel ini (satu baris per bukti yang diunggah), dan service_fees
 * menunjuk pembayaran yang melunasinya lewat payment_id.
 *
 * Alur status: menunggu_verifikasi -> diterima / ditolak.
 *  - diterima: admin mengubah service_fees terkait menjadi 'diselesaikan' dan mengisi settled_at = verified_at.
 *  - ditolak : baris ini tetap disimpan sebagai riwayat (beserta alasannya di note); payment_id pada
 *              service_fees terkait dikosongkan lagi agar mitra dapat mengunggah bukti baru.
 *
 * Berkas bukti (proof_path) disimpan di disk privat Laravel (storage/app/private), bukan public,
 * karena memuat data keuangan pribadi. Berkas ini TIDAK ikut backup mysqldump.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fee_payments', function (Blueprint $table) {
            $table->id('payment_id');
            $table->foreignId('merchant_id')->constrained('merchants', 'merchant_id')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('periode', 7);                       // bulan tagihan, format YYYY-MM (sama dengan v_rekap_komisi_mitra)
            $table->decimal('amount', 12, 2);                   // nominal yang ditransfer mitra
            $table->string('proof_path', 255);                  // path relatif di disk privat
            $table->string('status', 25)->default('menunggu_verifikasi');
            $table->foreignId('verified_by')->nullable()->constrained('users', 'user_id')->restrictOnDelete()->cascadeOnUpdate();
            $table->dateTime('verified_at')->nullable();
            $table->string('note', 255)->nullable();            // wajib diisi jika ditolak
            $table->timestamps();                               // created_at = waktu bukti diunggah

            // Tujuan FK komposit dari service_fees (pembayaran harus milik mitra yang sama).
            $table->unique(['payment_id', 'merchant_id'], 'uq_fee_payments_payment_merchant');
            $table->index(['merchant_id', 'status'], 'idx_fee_payments_merchant_status');
            $table->index('periode', 'idx_fee_payments_periode');
        });

        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE fee_payments ADD CONSTRAINT chk_fee_payments_periode CHECK (periode REGEXP '^[0-9]{4}-(0[1-9]|1[0-2])$')");
            DB::statement('ALTER TABLE fee_payments ADD CONSTRAINT chk_fee_payments_amount CHECK (amount > 0)');
            DB::statement("ALTER TABLE fee_payments ADD CONSTRAINT chk_fee_payments_status CHECK (status IN ('menunggu_verifikasi','diterima','ditolak'))");
            DB::statement("ALTER TABLE fee_payments ADD CONSTRAINT chk_fee_payments_verified CHECK ((status = 'menunggu_verifikasi' AND verified_by IS NULL AND verified_at IS NULL) OR (status IN ('diterima','ditolak') AND verified_by IS NOT NULL AND verified_at IS NOT NULL))");
            DB::statement("ALTER TABLE fee_payments ADD CONSTRAINT chk_fee_payments_note CHECK (status <> 'ditolak' OR note IS NOT NULL)");
        }

        Schema::table('service_fees', function (Blueprint $table) {
            $table->unsignedBigInteger('payment_id')->nullable()->after('order_id');
            $table->index(['payment_id', 'merchant_id'], 'idx_service_fees_payment');

            // Biaya hanya boleh ditautkan ke pembayaran milik mitra yang sama.
            $table->foreign(['payment_id', 'merchant_id'], 'fk_service_fees_payment_merchant')
                ->references(['payment_id', 'merchant_id'])->on('fee_payments')
                ->restrictOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::table('service_fees', function (Blueprint $table) {
            $table->dropForeign('fk_service_fees_payment_merchant');
            $table->dropIndex('idx_service_fees_payment');
            $table->dropColumn('payment_id');
        });

        Schema::dropIfExists('fee_payments');
    }
};
