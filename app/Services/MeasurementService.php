<?php

namespace App\Services;

use App\Enums\ComplianceStatus;
use App\Enums\WorkflowStatus;
use App\Events\NonCompliantMeasurementRecorded;
use App\Models\CorrectiveAction;
use App\Models\Measurement;
use App\Models\Room;
use App\Models\User;
use App\Models\WardStandard;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

class MeasurementService
{
    public function __construct(
        private AirflowCalculator $air,
        private ComplianceChecker $checker,
    ) {}

    public function create(Room $room, array $data, User $user): Measurement
    {
        return DB::transaction(function () use ($room, $data, $user) {
            $at = Carbon::parse($data['measured_at']);
            $std = $this->standardFor($room, $at);

            $m = Measurement::create($this->compute($room, $std, $data) + [
                'room_id' => $room->id,
                'ward_standard_id' => $std->id,
                'user_id' => $user->id,
                'measured_at' => $at,
                'workflow_status' => WorkflowStatus::Submitted,
                'notes' => $data['notes'] ?? null,
            ]);
            $this->syncRelations($m, $data);

            if ($m->compliance_status === ComplianceStatus::TMS) {
                event(new NonCompliantMeasurementRecorded($m));
            }

            return $m;
        });
    }

    /** Hanya untuk data yang belum diverifikasi (dijaga juga oleh model). Ruangan tidak boleh diganti. */
    public function update(Measurement $m, array $data): Measurement
    {
        return DB::transaction(function () use ($m, $data) {
            $room = $m->room()->with('ward')->first();
            $at = Carbon::parse($data['measured_at']);
            $std = $this->standardFor($room, $at);

            if (($data['airflow_unit'] ?? null) === 'legacy') {
                $data['legacy_measurement'] = $m;
            }

            $m->update($this->compute($room, $std, $data) + [
                'measured_at' => $at,
                'ward_standard_id' => $std->id,
                'workflow_status' => WorkflowStatus::Submitted,
                'review_note' => null,
                'notes' => $data['notes'] ?? null,
            ]);
            $this->syncRelations($m, $data);

            return $m->refresh();
        });
    }

    public function verify(Measurement $m, User $by): void
    {
        DB::transaction(function () use ($m, $by) {
            $m->update([
                'workflow_status' => WorkflowStatus::Verified,
                'verified_by' => $by->id,
                'verified_at' => now(),
            ]);
            // Tindak lanjut dibuat saat data sah (terverifikasi) dan hasilnya TMS.
            if ($m->compliance_status === ComplianceStatus::TMS) {
                CorrectiveAction::firstOrCreate(['measurement_id' => $m->id], [
                    'description' => 'Parameter di luar baku mutu: '.implode(', ', array_keys($m->violations ?? [])),
                    'due_date' => now()->addDays(config('monitoring.corrective_due_days', 7)),
                    'status' => 'open',
                ]);
            }
        });
    }

    public function reject(Measurement $m, User $by, string $note): void
    {
        $m->update(['workflow_status' => WorkflowStatus::Rejected, 'review_note' => $note]);
    }

    private function standardFor(Room $room, CarbonInterface $at): WardStandard
    {
        return WardStandard::activeFor($room->ward_id, $at)
            ?? throw new \DomainException(
                'Belum ada baku mutu yang berlaku untuk bangsal ini pada tanggal tersebut.'
            );
    }

    /** Menghasilkan seluruh atribut turunan: lux rata-rata, airflow, ACH, status per parameter. */
    private function compute(Room $room, WardStandard $std, array $data): array
    {
        $lux = collect($data['lux_points'] ?? [])->filter(fn ($v) => $v !== null && $v !== '');
        $luxValue = $lux->isNotEmpty() ? round($lux->avg(), 2) : ($data['lux_value'] ?? null);

        $unit = $data['airflow_unit'] ?? null;
        $legacy = $data['legacy_measurement'] ?? null;
        $airflow = match ($unit) {
            'points' => $this->air->fromPoints(array_map(fn ($point) => [
                'velocity_ms' => $this->averageVelocity($point),
                'area_m2' => $this->air->areaForPoint($point),
            ], $data['airflow_points'])),
            'legacy' => $legacy->airflow_m3h !== null ? (float) $legacy->airflow_m3h : null,
            default => null,
        };
        $volume = $unit === 'legacy' ? $legacy->room_volume_m3 : (float) $room->volume;
        $ach = $unit === 'legacy'
            ? $legacy->ach_value
            : ($airflow !== null ? $this->air->ach($airflow, $volume) : null);

        $result = $this->checker->evaluate([
            'lux' => $luxValue,
            'temp' => $data['temp_value'] ?? null,
            'humidity' => $data['humidity_value'] ?? null,
            'noise' => $data['noise_value'] ?? null,
            'ach' => $ach,
            'pressure' => $data['pressure_diff_pa'] ?? null,
        ], $std);

        $attrs = [
            'room_volume_m3' => $volume,
            'lux_value' => $luxValue,
            'temp_value' => $data['temp_value'] ?? null,
            'humidity_value' => $data['humidity_value'] ?? null,
            'noise_value' => $data['noise_value'] ?? null,
            'pressure_diff_pa' => $data['pressure_diff_pa'] ?? null,
            'airflow_unit' => $unit === 'legacy' ? $legacy->airflow_unit : $unit,
            'airflow_input' => $unit === 'legacy' ? $legacy->airflow_input : null,
            'airflow_m3h' => $airflow !== null ? round($airflow, 2) : null,
            'ach_value' => $ach,
            'compliance_status' => $result['overall'],
            'violations' => $result['violations'],
        ];
        foreach ($result['statuses'] as $param => $status) {
            $attrs["{$param}_status"] = $status;
        }

        return $attrs;
    }

    private function averageVelocity(array $point): float
    {
        $velocities = $point['velocities'] ?? [$point['velocity_ms']];

        return array_sum($velocities) / count($velocities);
    }

    private function syncRelations(Measurement $m, array $data): void
    {
        $labels = $m->points()->where('parameter', 'airflow')->pluck('label', 'id');

        if (($data['airflow_unit'] ?? null) === 'legacy') {
            $m->points()->where('parameter', 'lux')->delete();
        } else {
            $m->points()->delete();
        }
        foreach ($data['lux_points'] ?? [] as $i => $v) {
            if ($v === null || $v === '') {
                continue;
            }
            $m->points()->create(['parameter' => 'lux', 'label' => 'T'.($i + 1), 'value' => $v]);
        }
        if (($data['airflow_unit'] ?? null) === 'points') {
            foreach ($data['airflow_points'] ?? [] as $p) {
                $m->points()->create([
                    'parameter' => 'airflow', 'label' => $p['label'] ?? $labels->get($p['id'] ?? null),
                    'value' => round($this->averageVelocity($p), 2), 'area_m2' => $this->air->areaForPoint($p),
                    'velocities' => array_values($p['velocities'] ?? [$p['velocity_ms']]),
                    'device_type' => $p['device_type'],
                    'length_m' => $p['length_m'] ?? null,
                    'width_m' => $p['width_m'] ?? null,
                    'radius_m' => $p['radius_m'] ?? null,
                ]);
            }
        }
        if (array_key_exists('instrument_ids', $data)) {
            $m->instruments()->sync($data['instrument_ids']);
        }
    }
}
