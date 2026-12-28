<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('measurement_points', function (Blueprint $table) {
            $table->string('device_type', 10)->nullable();
            $table->decimal('length_m', 8, 4)->nullable();
            $table->decimal('width_m', 8, 4)->nullable();
            $table->decimal('radius_m', 8, 4)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('measurement_points', function (Blueprint $table) {
            $table->dropColumn(['device_type', 'length_m', 'width_m', 'radius_m']);
        });
    }
};
