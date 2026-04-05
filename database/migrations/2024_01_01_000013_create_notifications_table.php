<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('type', [
                'order_confirmed',
                'order_preparing',
                'order_ready',
                'order_completed',
                'order_cancelled',
                'payment_success',
                'payment_failed',
                'balance_topup',
                'balance_low',
                'menu_available',
                'system_announcement'
            ]);
            $table->string('title');
            $table->text('message');
            $table->string('related_model')->nullable(); // Order, Payment, Menu
            $table->unsignedBigInteger('related_id')->nullable();
            $table->json('data')->nullable(); // Additional data as JSON
            $table->boolean('read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'read']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
