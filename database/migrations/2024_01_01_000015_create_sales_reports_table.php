<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('canteen_id')->constrained('canteens')->onDelete('cascade');
            $table->date('report_date');
            $table->integer('total_orders');
            $table->integer('total_items_sold');
            $table->decimal('total_revenue', 12, 2);
            $table->decimal('total_digital_balance_used', 12, 2)->default(0);
            $table->decimal('total_cash_collected', 12, 2)->default(0);
            $table->decimal('total_qris_used', 12, 2)->default(0);
            $table->json('category_breakdown')->nullable(); // {category_id: {count, revenue}}
            $table->json('menu_breakdown')->nullable(); // {menu_id: {count, revenue}}
            $table->integer('peak_hour_orders')->nullable();
            $table->integer('cancelled_orders')->default(0);
            $table->timestamps();
            $table->unique(['canteen_id', 'report_date']);
            $table->index('report_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales_reports');
    }
};
