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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique(); // Menggunakan username untuk login ala kota roleplay
            $table->string('password');
            
            // Memisahkan hak akses pengguna sesuai kebutuhan kita
            $table->enum('role', ['publik', 'tenaga_medis', 'apoteker', 'petinggi'])->default('publik');
            
            // Menyimpan pangkat medis (Trainee, Coass, Dokter Spesialis, dsb). Jika publik, kolom ini kosong (null)
            $table->string('pangkat')->nullable(); 
            
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
