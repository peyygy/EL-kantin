<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('canteens', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('owner_name')->nullable();
            $table->decimal('operational_balance', 12, 2)->default(0);
            $table->time('opening_time')->default('06:00:00');
            $table->time('closing_time')->default('16:00:00');
            $table->time('break_time_start')->default('10:00:00');
            $table->time('break_time_end')->default('10:30:00');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('canteens');
    }
};
