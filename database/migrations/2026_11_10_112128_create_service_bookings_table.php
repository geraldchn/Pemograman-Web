<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Minimal booking record. The Booking module can extend this table later.
        Schema::create('service_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('laptop_id')->constrained()->cascadeOnDelete();
            $table->string('workshop_name');
            $table->string('service_name');
            $table->enum('service_method', ['walk-in', 'on-site', 'delivery'])->default('walk-in');
            $table->text('issue');
            $table->dateTime('scheduled_at')->nullable();
            $table->decimal('total_cost', 12, 2)->default(0);
            $table->enum('status', ['received', 'diagnosing', 'repairing', 'completed', 'cancelled'])
                ->default('received');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_bookings');
    }
};
