<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('bengkels')) {
            Schema::create('bengkels', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->text('alamat')->nullable();
                $table->string('telepon')->nullable();
                $table->string('link_maps')->nullable();
                $table->string('foto')->nullable();
                $table->string('jam_buka')->nullable();
                $table->integer('kuota_harian')->default(10);
                $table->boolean('is_open')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('bengkels');
    }
};