<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('service_bookings', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            }
            if (!Schema::hasColumn('service_bookings', 'workshop_name')) {
                $table->string('workshop_name')->default('')->after('laptop_id');
            }
            if (!Schema::hasColumn('service_bookings', 'service_name')) {
                $table->string('service_name')->default('')->after('workshop_name');
            }
            if (!Schema::hasColumn('service_bookings', 'service_method')) {
                $table->enum('service_method', ['walk-in', 'on-site', 'delivery'])->default('walk-in')->after('service_name');
            }
            if (!Schema::hasColumn('service_bookings', 'total_cost')) {
                $table->decimal('total_cost', 12, 2)->default(0)->after('scheduled_at');
            }
            if (!Schema::hasColumn('service_bookings', 'status')) {
                $table->enum('status', ['received', 'diagnosing', 'repairing', 'completed', 'cancelled'])
                    ->default('received')
                    ->after('total_cost');
            }
        });
    }

    public function down(): void
    {
        Schema::table('service_bookings', function (Blueprint $table) {
            if (Schema::hasColumn('service_bookings', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }

            $columns = array_filter(
                ['workshop_name', 'service_name', 'service_method', 'total_cost', 'status', 'bengkel_nama', 'layanan_nama', 'metode_servis', 'total_biaya'],
                fn($col) => Schema::hasColumn('service_bookings', $col)
            );

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
