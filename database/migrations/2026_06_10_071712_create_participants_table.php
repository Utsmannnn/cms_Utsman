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
        Schema::create('participants', function (Blueprint $table) {
            $table->id();
            $table->string('member_id'); // Menampung NIM (menghubungkan ke members.nim)
            
            // Relasi ke tabel events
            $table->foreignId('event_id')->constrained('events')->onDelete('cascade');
            
            $table->string('ktm_path')->nullable(); // Unggahan KTM pendaftar
            $table->string('status')->default('Menunggu Verifikasi'); // Status verifikasi berkas/pendaftaran
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('participants');
    }
};
