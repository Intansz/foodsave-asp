<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * activity_logs: catatan aktivitas pengguna untuk pemantauan admin (US-10).
 *
 * FK ke users memakai RESTRICT: akun yang punya riwayat aktivitas dinonaktifkan
 * (users.status = 'nonaktif'), bukan dihapus, supaya jejak audit tidak hilang.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id('log_id');
            $table->foreignId('user_id')->constrained('users', 'user_id')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('activity_type', 50);     // contoh: login, create_order, update_order_status
            $table->string('description', 255)->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at'], 'idx_activity_logs_user_time');
            $table->index('activity_type', 'idx_activity_logs_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
