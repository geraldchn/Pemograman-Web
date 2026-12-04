<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('services') && ! Schema::hasColumn('services', 'bengkel_id')) {
            Schema::table('services', function (Blueprint $table) {
                $table->foreignId('bengkel_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('bengkels')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('services') && Schema::hasColumn('services', 'bengkel_id')) {
            Schema::table('services', function (Blueprint $table) {
                $table->dropConstrainedForeignId('bengkel_id');
            });
        }
    }
};