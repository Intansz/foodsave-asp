<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * notifications: pemberitahuan terkait pesanan untuk konsumen dan mitra (US-05).
 *
 * Catatan: nama tabel mengikuti ERD Bab IV. Tabel ini BUKAN tabel bawaan fitur
 * "database notifications" Laravel (struktur berbeda), jadi jangan menjalankan
 * `php artisan notifications:table` dan jangan memakai relasi $user->notifications
 * dari trait Notifiable. Gunakan model App\Models\OrderNotification.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id('notification_id');
            $table->foreignId('user_id')->constrained('users', 'user_id')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('order_id')->constrained('orders', 'order_id')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('title', 100);
            $table->string('message', 255);
            $table->boolean('is_read')->default(false);
            $table->timestamps();

            $table->index(['user_id', 'is_read'], 'idx_notifications_user_read');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
