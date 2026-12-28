<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('devices', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('type', 30); // AC | Exhaust | Kipas Angin
            $t->decimal('length_m', 8, 3)->nullable();
            $t->decimal('width_m', 8, 3)->nullable();
            $t->decimal('radius_m', 8, 3)->nullable();
            $t->decimal('area_m2', 10, 4)->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};
