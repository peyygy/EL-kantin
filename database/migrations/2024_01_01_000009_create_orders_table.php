<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique(); // ORD-20240101-0001
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('canteen_id')->constrained('canteens')->onDelete('cascade');
            $table->decimal('subtotal', 12, 2);
            $table->decimal('tax', 12, 2)->default(0);
            $table->decimal('total_price', 12, 2);
            $table->enum('status', [
                'pending',      // Menunggu konfirmasi admin
                'confirmed',    // Admin terima
                'preparing',    // Sedang dipersiapkan
                'ready',        // Siap diambil
                'completed',    // Sudah diambil
                'cancelled',    // Dibatalkan
                'expired'       // Waktu pengambilan terlewat
            ])->default('pending');
            $table->timestamp('scheduled_pickup_time'); // Waktu pengambilan yang dipilih siswa
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('preparing_at')->nullable();
            $table->timestamp('ready_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['user_id', 'canteen_id', 'status']);
            $table->index('scheduled_pickup_time');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
