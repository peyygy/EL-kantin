<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('payment_number')->unique();
            $table->foreignId('order_id')->unique()->constrained('orders')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->decimal('amount', 12, 2);
            $table->enum('payment_method', [
                'digital_balance',  // Debit dari saldo digital
                'qris',            // Payment gateway simulasi
                'cash'             // Bayar nanti/kontribusi
            ])->default('digital_balance');
            $table->enum('status', [
                'pending',    // Menunggu pembayaran
                'processing', // Sedang diproses
                'completed',  // Berhasil
                'failed',     // Gagal
                'expired'     // Kadaluarsa
            ])->default('pending');
            $table->string('reference_code')->nullable(); // Kode referensi dari payment gateway
            $table->text('payment_details')->nullable(); // JSON untuk menyimpan detail pembayaran
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
