<?php

namespace App\Services;

use App\Enums\WorkflowStatus;
use App\Models\{CorrectiveAction, Instrument, Measurement, Room, Ward};
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class DashboardService
{
    public function kpis(CarbonInterface $month): array
    {
        $range = [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()];
        $notRejected = WorkflowStatus::Rejected->value;

        $base = Measurement::whereBetween('measured_at', $range)
            ->where('workflow_status', '!=', $notRejected);

        $ms = (clone $base)->where('compliance_status', 'MS')->count();
        $tms = (clone $base)->where('compliance_status', 'TMS')->count();
        $evaluated = $ms + $tms; // data INCOMPLETE tidak ikut dihitung persentase

        return [
            'total_wards'          => Ward::where('is_active', true)->count(),
            'total_rooms'          => Room::where('is_active', true)->count(),
            'compliance_pct'       => $evaluated ? round($ms / $evaluated * 100, 1) : null,
            'tms_count'            => $tms,
            'incomplete'           => (clone $base)->where('compliance_status', 'INCOMPLETE')->count(),
            'open_actions'         => CorrectiveAction::whereIn('status', ['open', 'in_progress'])->count(),
            'overdue_actions'      => CorrectiveAction::whereIn('status', ['open', 'in_progress'])
                ->whereDate('due_date', '<', now())->count(),
            'unmeasured_rooms'     => Room::where('is_active', true)
                ->whereDoesntHave('measurements', fn ($q) => $q
                    ->whereBetween('measured_at', $range)
                    ->where('workflow_status', '!=', $notRejected))
                ->count(),
            'calibration_due_soon' => Instrument::where('is_active', true)
                ->whereDate('calibration_due', '<=', now()->addDays(config('monitoring.calibration_warning_days', 30)))->count(),
        ];
    }

    public function averagesPerWard(CarbonInterface $month): Collection
    {
        return Measurement::query()
            ->join('rooms', 'rooms.id', '=', 'measurements.room_id')
            ->join('wards', 'wards.id', '=', 'rooms.ward_id')
            ->whereBetween('measurements.measured_at', [
                $month->copy()->startOfMonth(),
                $month->copy()->endOfMonth(),
            ])
            ->where('measurements.workflow_status', '!=', 'rejected')
            ->groupBy('wards.id', 'wards.name')
            ->selectRaw('wards.name, AVG(lux_value) AS lux, AVG(temp_value) AS temp,
                AVG(humidity_value) AS humidity, AVG(noise_value) AS noise,
                AVG(ach_value) AS ach')
            ->get();
    }
}
