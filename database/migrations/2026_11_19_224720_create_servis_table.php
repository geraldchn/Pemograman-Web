<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('servis')) {
            Schema::create('servis', function (Blueprint $table) {
                $table->id();
                $table->string('kode_servis')->unique();
                $table->string('nama_pelanggan');
                $table->string('jenis_layanan');
                $table->text('keluhan')->nullable();
                $table->enum('status', ['menunggu', 'diproses', 'selesai'])->default('menunggu');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('servis');
    }
};