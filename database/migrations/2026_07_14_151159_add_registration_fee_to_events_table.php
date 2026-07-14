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
        Schema::table('events', function (Blueprint $table) {
            $table->bigInteger('registration_fee')->default(0)->after('contact')
                  ->comment('Biaya pendaftaran dalam Rupiah, 0 berarti gratis');
            $table->string('whatsapp_admin')->nullable()->after('registration_fee')
                  ->comment('Nomor WA admin untuk konfirmasi pembayaran');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['registration_fee', 'whatsapp_admin']);
        });
    }
};
