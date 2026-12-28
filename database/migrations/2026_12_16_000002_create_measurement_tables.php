<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('measurements', function (Blueprint $t) {
            $t->id();
            $t->foreignId('room_id')->constrained();
            $t->foreignId('ward_standard_id')->constrained(); // standar yang dipakai saat itu
            $t->foreignId('user_id')->constrained(); // petugas pengukur
            $t->dateTime('measured_at');
            $t->decimal('room_volume_m3', 12, 2); // snapshot volume

            $t->decimal('lux_value', 8, 2)->nullable(); // rata-rata titik ukur
            $t->decimal('temp_value', 5, 2)->nullable();
            $t->decimal('humidity_value', 5, 2)->nullable();
            $t->decimal('noise_value', 5, 2)->nullable();
            $t->decimal('pressure_diff_pa', 6, 2)->nullable();
            $t->string('airflow_unit', 10)->nullable(); // m3h | cfm | points
            $t->decimal('airflow_input', 10, 2)->nullable(); // nilai mentah dari alat
            $t->decimal('airflow_m3h', 10, 2)->nullable(); // hasil konversi
            $t->decimal('ach_value', 6, 2)->nullable();

            // PASS | FAIL | NOT_MEASURED | NOT_REQUIRED
            foreach (['lux', 'temp', 'humidity', 'noise', 'ach', 'pressure'] as $p) {
                $t->string("{$p}_status", 15)->default('NOT_MEASURED');
            }

            $t->string('compliance_status', 12); // MS | TMS | INCOMPLETE
            $t->json('violations')->nullable(); // {"noise": {"value":52,"max":45}}
            $t->string('workflow_status', 12)->default('submitted'); // submitted|verified|rejected
            $t->foreignId('verified_by')->nullable()->constrained('users');
            $t->dateTime('verified_at')->nullable();
            $t->string('review_note', 500)->nullable();
            $t->text('notes')->nullable();
            $t->timestamps();
            $t->softDeletes();

            $t->index(['room_id', 'measured_at']);
            $t->index(['compliance_status', 'measured_at']);
            $t->index('workflow_status');
        });

        // Titik ukur: lux per titik, atau kecepatan x luas per diffuser/grill
        Schema::create('measurement_points', function (Blueprint $t) {
            $t->id();
            $t->foreignId('measurement_id')->constrained()->cascadeOnDelete();
            $t->string('parameter', 10); // lux | airflow
            $t->string('label', 50)->nullable();
            $t->decimal('value', 10, 2); // lux, atau kecepatan (m/s)
            $t->decimal('area_m2', 8, 4)->nullable(); // hanya untuk airflow
        });

        Schema::create('measurement_instrument', function (Blueprint $t) {
            $t->foreignId('measurement_id')->constrained()->cascadeOnDelete();
            $t->foreignId('instrument_id')->constrained();
            $t->primary(['measurement_id', 'instrument_id']);
        });

        Schema::create('corrective_actions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('measurement_id')->unique()->constrained();
            $t->text('description');
            $t->foreignId('pic_user_id')->nullable()->constrained('users');
            $t->date('due_date');
            $t->string('status', 12)->default('open'); // open|in_progress|done
            $t->dateTime('completed_at')->nullable();
            $t->foreignId('remeasurement_id')->nullable()->constrained('measurements');
            $t->timestamps();
            $t->index(['status', 'due_date']);
        });

        Schema::create('measurement_schedules', function (Blueprint $t) {
            $t->id();
            $t->foreignId('room_id')->unique()->constrained();
            $t->unsignedTinyInteger('frequency_months')->default(1);
            $t->date('next_due_date');
            $t->foreignId('assigned_user_id')->nullable()->constrained('users');
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('attachments', function (Blueprint $t) {
            $t->id();
            $t->morphs('attachable'); // measurement atau corrective_action
            $t->string('path');
            $t->string('caption')->nullable();
            $t->foreignId('uploaded_by')->constrained('users');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attachments');
        Schema::dropIfExists('measurement_schedules');
        Schema::dropIfExists('corrective_actions');
        Schema::dropIfExists('measurement_instrument');
        Schema::dropIfExists('measurement_points');
        Schema::dropIfExists('measurements');
    }
};
