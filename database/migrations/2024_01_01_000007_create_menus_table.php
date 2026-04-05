<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('canteen_id')->constrained('canteens')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->decimal('price', 10, 2);
            $table->integer('stock_available')->default(0);
            $table->integer('stock_warning_level')->default(5);
            $table->enum('status', ['active', 'inactive', 'out_of_stock'])->default('active');
            $table->timestamp('available_from')->nullable();
            $table->timestamp('available_until')->nullable();
            $table->integer('preparation_time')->default(10); // dalam menit
            $table->timestamps();
            $table->softDeletes();
            $table->index(['canteen_id', 'category_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
