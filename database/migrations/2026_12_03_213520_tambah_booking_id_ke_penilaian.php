<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('penilaian', function (Blueprint $table) {
            $table->unsignedBigInteger('service_booking_id')->nullable()->after('id');
        });
    }

    public function down()
    {
        Schema::table('penilaian', function (Blueprint $table) {
            $table->dropColumn('service_booking_id');
        });
    }
};