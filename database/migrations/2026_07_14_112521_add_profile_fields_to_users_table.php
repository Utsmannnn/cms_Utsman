<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('avatar')->nullable()->after('role');      // Foto profil
            $table->string('phone')->nullable()->after('avatar');     // No. HP / WhatsApp
            $table->text('bio')->nullable()->after('phone');          // Bio singkat
            $table->string('institution')->nullable()->after('bio');  // Asal universitas/institusi
            $table->string('nim_nip')->nullable()->after('institution'); // NIM / NIP
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['avatar', 'phone', 'bio', 'institution', 'nim_nip']);
        });
    }
};
