<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // NISN is only valid for siswa accounts.
        DB::table('users')
            ->join('roles', 'roles.id', '=', 'users.role_id')
            ->where('roles.name', '!=', 'siswa')
            ->update(['users.nisn' => null]);

        // Super admin accounts are global and must not be bound to a canteen.
        DB::table('users')
            ->join('roles', 'roles.id', '=', 'users.role_id')
            ->where('roles.name', '=', 'super_admin')
            ->update(['users.canteen_id' => null]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Irreversible data normalization.
    }
};
