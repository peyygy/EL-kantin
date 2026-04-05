<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')->constrained('menus')->onDelete('cascade');
            $table->integer('quantity_before');
            $table->integer('quantity_after');
            $table->integer('quantity_changed');
            $table->enum('action', [
                'order_placed',     // Stock berkurang karena ada order
                'stock_added',      // Admin tambah stok
                'stock_adjustment', // Adjustment manual
                'order_cancelled'   // Stock bertambah karena order dibatalkan
            ]);
            $table->string('reference_type')->nullable(); // order, manual_adjustment
            $table->unsignedBigInteger('reference_id')->nullable(); // order_id atau user_id
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['menu_id', 'action']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_history');
    }
};
