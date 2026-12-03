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
        if (! Schema::hasTable('services')) {
            Schema::create('services', function (Blueprint $table) {
                $table->id();
                $table->string('nama_layanan'); // Contoh: Ganti SSD, Servis Berkala, dll
                $table->string('kategori');     // Contoh: Hardware, Software
                $table->text('deskripsi')->nullable();
                $table->decimal('harga', 10, 2); // Harga layanan
                $table->integer('estimasi_waktu'); // Estimasi dalam jam/hari
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};