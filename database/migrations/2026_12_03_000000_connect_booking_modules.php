<?php

use App\Models\ServiceBooking;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Untuk database yang sempat memakai skema bengkels versi lama (belum lengkap).
        if (! Schema::hasColumn('bengkels', 'user_id')) {
            Schema::table('bengkels', fn (Blueprint $t) => $t->foreignId('user_id')->nullable()->after('id')->constrained()->cascadeOnDelete());
        }
        if (! Schema::hasColumn('bengkels', 'jam_tutup')) {
            Schema::table('bengkels', fn (Blueprint $t) => $t->time('jam_tutup')->nullable()->after('jam_buka'));
        }

        if (! Schema::hasColumn('service_bookings', 'bengkel_id')) {
            Schema::table('service_bookings', fn (Blueprint $t) => $t->foreignId('bengkel_id')->nullable()->after('laptop_id')->constrained('bengkels')->nullOnDelete());
        }

        // Lengkapi data booking lama.
        DB::statement('UPDATE service_bookings SET user_id = (SELECT user_id FROM laptops WHERE laptops.id = service_bookings.laptop_id) WHERE user_id IS NULL');
        DB::table('service_bookings')->where('workshop_name', '')->update(['workshop_name' => 'Belum ditentukan']);
        DB::table('service_bookings')->where('service_name', '')->update(['service_name' => 'Servis laptop']);

        ServiceBooking::all()->each->syncStatus();
    }

    public function down(): void
    {
        if (Schema::hasColumn('service_bookings', 'bengkel_id')) {
            Schema::table('service_bookings', fn (Blueprint $t) => $t->dropConstrainedForeignId('bengkel_id'));
        }
    }
};
