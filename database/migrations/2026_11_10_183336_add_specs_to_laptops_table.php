<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = [
            'purchase_year' => fn (Blueprint $t) => $t->unsignedSmallInteger('purchase_year')->nullable(),
            'processor' => fn (Blueprint $t) => $t->string('processor', 100)->nullable(),
            'ram_gb' => fn (Blueprint $t) => $t->unsignedSmallInteger('ram_gb')->nullable(),
            'storage' => fn (Blueprint $t) => $t->string('storage', 100)->nullable(),
            'gpu' => fn (Blueprint $t) => $t->string('gpu', 100)->nullable(),
            'screen_size' => fn (Blueprint $t) => $t->decimal('screen_size', 3, 1)->nullable(),
            'os' => fn (Blueprint $t) => $t->string('os', 60)->nullable(),
            'notes' => fn (Blueprint $t) => $t->text('notes')->nullable(),
            'photo' => fn (Blueprint $t) => $t->string('photo')->nullable(),
        ];

        // Dilewati per kolom, karena sebagian database sudah memilikinya.
        foreach ($columns as $name => $add) {
            if (! Schema::hasColumn('laptops', $name)) {
                Schema::table('laptops', fn (Blueprint $table) => $add($table));
            }
        }
    }

    public function down(): void
    {
        Schema::table('laptops', function (Blueprint $table) {
            $table->dropColumn(['purchase_year', 'processor', 'ram_gb', 'storage', 'gpu', 'screen_size', 'os', 'notes', 'photo']);
        });
    }
};
