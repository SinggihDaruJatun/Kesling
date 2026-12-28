<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            // admin | verifikator | petugas | manajemen
            $t->string('role', 20)->default('petugas')->index();
            $t->boolean('is_active')->default(true);
        });

        Schema::create('wards', function (Blueprint $t) {
            $t->id();
            $t->string('code', 20)->unique();
            $t->string('name');
            $t->text('description')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->softDeletes();
        });

        // Baku mutu diberi versi. Mengubah standar = membuat baris baru.
        Schema::create('ward_standards', function (Blueprint $t) {
            $t->id();
            $t->foreignId('ward_id')->constrained()->cascadeOnDelete();
            $t->decimal('min_lux', 8, 2)->nullable();
            $t->decimal('max_lux', 8, 2)->nullable();
            $t->decimal('min_temp', 5, 2)->nullable();
            $t->decimal('max_temp', 5, 2)->nullable();
            $t->decimal('min_humidity', 5, 2)->nullable();
            $t->decimal('max_humidity', 5, 2)->nullable();
            $t->decimal('max_noise', 5, 2)->nullable();
            $t->decimal('min_ach', 6, 2)->nullable();
            $t->decimal('max_ach', 6, 2)->nullable();
            // null pada keduanya = tekanan tidak diwajibkan untuk bangsal ini
            $t->decimal('min_pressure_pa', 6, 2)->nullable();
            $t->decimal('max_pressure_pa', 6, 2)->nullable();
            $t->string('reference')->nullable(); // mis. "Permenkes 2/2023, Lampiran ..."
            $t->date('effective_from');
            $t->date('effective_to')->nullable();
            $t->foreignId('created_by')->constrained('users');
            $t->timestamps();
            $t->index(['ward_id', 'effective_from']);
        });

        Schema::create('rooms', function (Blueprint $t) {
            $t->id();
            $t->foreignId('ward_id')->constrained();
            $t->string('room_code', 30)->unique();
            $t->string('name');
            $t->string('building', 50)->nullable();
            $t->string('floor', 20)->nullable();
            $t->decimal('length', 6, 2);
            $t->decimal('width', 6, 2);
            $t->decimal('height', 6, 2);
            // dihitung oleh MySQL/SQLite, tidak mungkin tidak sinkron dengan P x L x T
            $t->decimal('volume', 12, 2)->storedAs('length * width * height');
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('instruments', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            // lux_meter | thermohygrometer | sound_level_meter | anemometer
            // | airflow_hood | differential_pressure
            $t->string('type', 30);
            $t->string('brand')->nullable();
            $t->string('serial_number')->unique();
            $t->string('certificate_no')->nullable();
            $t->date('calibration_date');
            $t->date('calibration_due');
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instruments');
        Schema::dropIfExists('rooms');
        Schema::dropIfExists('ward_standards');
        Schema::dropIfExists('wards');
        Schema::table('users', function (Blueprint $t) {
            $t->dropColumn(['role', 'is_active']);
        });
    }
};
