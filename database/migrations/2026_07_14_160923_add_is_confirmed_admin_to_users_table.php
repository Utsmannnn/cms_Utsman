<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_confirmed_admin')->default(0)->after('role')
                  ->comment('Persetujuan admin induk untuk akun bertipe admin');
        });

        // Set any existing admin accounts to be confirmed automatically
        DB::table('users')->where('role', 'admin')->update(['is_confirmed_admin' => 1]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_confirmed_admin');
        });
    }
};
