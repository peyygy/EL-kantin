<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->constrained('roles')->onDelete('set null');
            $table->foreignId('canteen_id')->nullable()->constrained('canteens')->onDelete('set null');
            $table->string('nisn')->nullable()->unique(); // Nomor Induk Siswa Nasional
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            $table->timestamp('last_login')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeignIdFor('roles', 'role_id');
            $table->dropForeignIdFor('canteens', 'canteen_id');
            $table->dropColumn(['role_id', 'canteen_id', 'nisn', 'phone', 'address', 'status', 'last_login']);
        });
    }
};
