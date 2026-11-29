<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * service_fees: biaya layanan (komisi) FoodSave atas pesanan yang selesai (US-11, Bab 2.3.2 dan 2.3.4).
 *
 * base_amount dan commission_rate disimpan sebagai snapshot saat biaya dibuat,
 * supaya perubahan tarif komisi di kemudian hari tidak mengubah tagihan lama.
 *
 * merchant_id adalah redundansi terkendali (bisa ditelusuri lewat orders). Konsistensinya
 * dijaga oleh FK komposit (order_id, merchant_id) -> orders (order_id, merchant_id),
 * sehingga biaya layanan tidak mungkin tercatat atas nama mitra yang bukan pemilik pesanan.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Kunci tujuan untuk FK komposit di bawah.
        Schema::table('orders', function (Blueprint $table) {
            $table->unique(['order_id', 'merchant_id'], 'uq_orders_order_merchant');
        });

        Schema::create('service_fees', function (Blueprint $table) {
            $table->id('fee_id');
            $table->foreignId('merchant_id')->constrained('merchants', 'merchant_id')->restrictOnDelete()->cascadeOnUpdate();
            $table->unsignedBigInteger('order_id')->unique('uq_service_fees_order_id');
            $table->decimal('base_amount', 12, 2);                      // subtotal produk pesanan selesai
            $table->decimal('commission_rate', 5, 2)->default(5.00);    // persen, usulan 5% (Bab 2.3.2)
            $table->decimal('fee_amount', 12, 2);                       // base_amount x commission_rate / 100
            $table->string('fee_status', 20)->default('belum_diselesaikan');
            $table->dateTime('settled_at')->nullable();
            $table->timestamps();

            $table->foreign(['order_id', 'merchant_id'], 'fk_service_fees_order_merchant')
                ->references(['order_id', 'merchant_id'])->on('orders')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->index(['merchant_id', 'fee_status'], 'idx_service_fees_merchant_status');
        });

        if (DB::getDriverName() !== 'sqlite') {
            DB::statement('ALTER TABLE service_fees ADD CONSTRAINT chk_service_fees_base CHECK (base_amount >= 0)');
            DB::statement('ALTER TABLE service_fees ADD CONSTRAINT chk_service_fees_rate CHECK (commission_rate >= 0 AND commission_rate <= 100)');
            DB::statement('ALTER TABLE service_fees ADD CONSTRAINT chk_service_fees_amount CHECK (fee_amount = ROUND(base_amount * commission_rate / 100, 2))');
            DB::statement("ALTER TABLE service_fees ADD CONSTRAINT chk_service_fees_status CHECK (fee_status IN ('belum_diselesaikan','diselesaikan'))");
            DB::statement("ALTER TABLE service_fees ADD CONSTRAINT chk_service_fees_settled CHECK ((fee_status = 'diselesaikan' AND settled_at IS NOT NULL) OR (fee_status = 'belum_diselesaikan' AND settled_at IS NULL))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('service_fees');

        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique('uq_orders_order_merchant');
        });
    }
};
